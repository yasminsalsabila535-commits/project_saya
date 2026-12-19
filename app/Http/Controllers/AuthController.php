<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\ActivityLogger;
use App\Services\CaptchaService;
use App\Services\SuperAdminOtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }

        $captchaQuestion = CaptchaService::generateQuestion();
        return view('auth.login', compact('captchaQuestion'));
    }

    public function login(Request $request, SuperAdminOtpService $otpService)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
            'captcha' => 'required',
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
            'captcha.required' => 'Jawaban CAPTCHA wajib diisi.',
        ]);

        if (! CaptchaService::verify($request->input('captcha'))) {
            ActivityLogger::log('login_failed', 'Gagal login karena jawaban CAPTCHA salah untuk email ' . strtolower(trim($request->email)), null, $request);

            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Jawaban CAPTCHA tidak sesuai. Silakan coba lagi.');
        }

        $email = strtolower(trim($request->email));
        $user = User::where('email', $email)->first();

        if ($user && $user->isLocked()) {
            $seconds = $user->remainingLockSeconds();
            ActivityLogger::log('login_blocked_lockout', "Percobaan login saat akun terkunci untuk {$email}.", $user, $request, 'User', $user->id);

            return back()
                ->withInput($request->only('email'))
                ->with('lockout_seconds', $seconds)
                ->with('error', 'Akun dikunci sementara karena 3 kali salah memasukkan kata sandi. Silakan tunggu 5 menit.');
        }

        $throttleKey = 'login-attempt:' . $email . '|' . $request->ip();
        if (RateLimiter::tooManyAttempts($throttleKey, 3)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            ActivityLogger::log('login_rate_limited', "Rate limit login terpicu untuk {$email}.", $user, $request, 'User', $user?->id);

            return back()
                ->withInput($request->only('email'))
                ->with('lockout_seconds', $seconds)
                ->with('error', 'Terlalu banyak percobaan login gagal (3x). Silakan tunggu 5 menit sebelum mencoba lagi.');
        }

        if ($user && ! $user->is_active) {
            ActivityLogger::log('login_blocked_inactive', "Percobaan login pada akun nonaktif/terblokir: {$email}.", $user, $request, 'User', $user->id);

            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Akun Anda sedang dinonaktifkan atau diblokir. Hubungi Super Admin.');
        }

        if (Auth::attempt(['email' => $email, 'password' => $request->password], $request->boolean('remember'))) {
            $request->session()->regenerate();
            RateLimiter::clear($throttleKey);

            $loggedInUser = Auth::user();
            $loggedInUser->update([
                'failed_login_attempts' => 0,
                'locked_until' => null,
            ]);

            DB::table('user_sessions')->updateOrInsert(
                ['user_id' => $loggedInUser->id, 'session_id' => $request->session()->getId()],
                [
                    'ip_address'       => $request->ip(),
                    'user_agent'       => $request->userAgent(),
                    'last_activity_at' => now(),
                    'is_revoked'       => false,
                    'updated_at'       => now(),
                    'created_at'       => now(),
                ]
            );

            if ($loggedInUser->role === 'super_admin') {
                $request->session()->put('super_admin_otp_verified', false);
                $otpService->generateAndSend($loggedInUser);
                ActivityLogger::log('otp_sent', "Kode OTP dikirim ke email Super Admin {$loggedInUser->email}.", $loggedInUser, $request, 'User', $loggedInUser->id);

                return redirect()->route('superadmin.otp.form')
                    ->with('success', 'Kode OTP 6 digit telah dikirim ke email Anda (' . $loggedInUser->email . ').');
            }

            ActivityLogger::log('login_success', "Pengguna {$loggedInUser->email} berhasil login.", $loggedInUser, $request, 'User', $loggedInUser->id);

            return $this->redirectBasedOnRole($loggedInUser)
                ->with('success', 'Selamat datang kembali, ' . $loggedInUser->name . '!');
        }

        RateLimiter::hit($throttleKey, 300);
        ActivityLogger::log('login_failed', "Percobaan login gagal untuk email {$email}.", $user, $request, 'User', $user?->id);

        if ($user) {
            if ($user->locked_until && Carbon::now()->gte($user->locked_until)) {
                $user->failed_login_attempts = 0;
                $user->locked_until = null;
            }

            $attempts = $user->failed_login_attempts + 1;

            if ($attempts >= 3) {
                $user->update([
                    'failed_login_attempts' => $attempts,
                    'locked_until' => Carbon::now()->addMinutes(5),
                ]);

                return back()
                    ->withInput($request->only('email'))
                    ->with('lockout_seconds', 300)
                    ->with('error', 'Anda telah 3 kali salah memasukkan kata sandi. Akun dikunci selama 5 menit (300 detik).');
            }

            $user->update([
                'failed_login_attempts' => $attempts,
            ]);
            $sisa = 3 - $attempts;

            return back()
                ->withInput($request->only('email'))
                ->with('error', "Email atau kata sandi salah. Sisa percobaan Anda: {$sisa} kali lagi sebelum jeda 5 menit.");
        }

        $remainingAttempts = 3 - RateLimiter::attempts($throttleKey);
        if ($remainingAttempts <= 0) {
            return back()
                ->withInput($request->only('email'))
                ->with('lockout_seconds', 300)
                ->with('error', 'Percobaan login gagal 3 kali. Silakan tunggu jeda 5 menit.');
        }

        return back()
            ->withInput($request->only('email'))
            ->with('error', "Email atau kata sandi salah. Sisa percobaan: {$remainingAttempts} kali lagi sebelum jeda 5 menit.");
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }

        $captchaQuestion = CaptchaService::generateQuestion();
        return view('auth.register', compact('captchaQuestion'));
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:25',
            'password' => 'required|string|min:8|confirmed',
            'agree_terms' => 'accepted',
            'captcha' => 'required|string|max:20',
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.unique' => 'Email ini sudah terdaftar.',
            'phone.required' => 'Nomor WhatsApp/HP wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'agree_terms.accepted' => 'Anda wajib menyetujui Syarat & Ketentuan (Terms & Conditions) sebelum mendaftar.',
            'captcha.required' => 'Jawaban CAPTCHA wajib diisi.',
            'captcha.string' => 'Format jawaban CAPTCHA tidak valid.',
            'captcha.max' => 'Jawaban CAPTCHA terlalu panjang.',
        ]);

        if (! CaptchaService::verify($request->input('captcha'))) {
            ActivityLogger::log('register_captcha_failed', 'Gagal registrasi karena jawaban CAPTCHA salah untuk email ' . strtolower(trim($request->email)), null, $request);

            return back()
                ->withInput($request->except('password', 'password_confirmation', 'captcha'))
                ->with('error', 'Jawaban CAPTCHA tidak sesuai. Silakan coba lagi.');
        }

        $user = User::create([
            'name' => $request->name,
            'email' => strtolower(trim($request->email)),
            'phone' => $request->phone,
            'role' => 'pelapor',
            'is_active' => true,
            'agreed_terms_at' => now(),
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        DB::table('user_sessions')->updateOrInsert(
            ['user_id' => $user->id, 'session_id' => $request->session()->getId()],
            [
                'ip_address'       => $request->ip(),
                'user_agent'       => $request->userAgent(),
                'last_activity_at' => now(),
                'is_revoked'       => false,
                'updated_at'       => now(),
                'created_at'       => now(),
            ]
        );

        ActivityLogger::log('register_success', "Akun pelapor baru terdaftar: {$user->email}.", $user, $request, 'User', $user->id);

        return redirect()->route('pelapor.dashboard')
            ->with('success', 'Pendaftaran berhasil! Sekarang Anda dapat membuat laporan penipuan.');
    }

    public function logout(Request $request)
    {
        $user = $request->user();
        $sessionId = $request->session()->getId();

        if ($user) {
            DB::table('user_sessions')
                ->where('user_id', $user->id)
                ->where('session_id', $sessionId)
                ->update(['is_revoked' => true, 'updated_at' => now()]);

            ActivityLogger::log('logout', "Pengguna {$user->email} keluar dari sistem.", $user, $request, 'User', $user->id);
        }

        $request->session()->forget('super_admin_otp_verified');
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah berhasil keluar.');
    }

    protected function redirectBasedOnRole(User $user)
    {
        if ($user->role === 'super_admin' || (method_exists($user, 'isAdmin') && $user->isAdmin())) {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('pelapor.dashboard');
    }
}
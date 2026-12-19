<?php

namespace App\Http\Controllers;

use App\Services\ActivityLogger;
use App\Services\SuperAdminOtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;

class SuperAdminOtpController extends Controller
{
    public function showForm(Request $request)
    {
        $user = $request->user();
        if (! $user || $user->role !== 'super_admin') {
            return redirect()->route('login');
        }

        if ($request->session()->get('super_admin_otp_verified', false)) {
            return redirect()->route('admin.dashboard');
        }

        return view('auth.superadmin_otp', compact('user'));
    }

    public function verify(Request $request, SuperAdminOtpService $otpService)
    {
        $user = $request->user();
        if (! $user || $user->role !== 'super_admin') {
            return redirect()->route('login');
        }

        $request->validate([
            'otp_code' => 'required|digits:6',
        ], [
            'otp_code.required' => 'Kode OTP 6 digit wajib diisi.',
            'otp_code.digits' => 'Kode OTP harus terdiri dari 6 angka.',
        ]);

        $throttleKey = 'superadmin-otp:' . $user->id . '|' . $request->ip();
        if (RateLimiter::tooManyAttempts($throttleKey, 6)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            ActivityLogger::log('otp_rate_limited', "Terlalu banyak percobaan OTP Super Admin untuk {$user->email}.", $user, $request);

            return back()->with('error', "Terlalu banyak percobaan OTP. Silakan tunggu {$seconds} detik.");
        }

        RateLimiter::hit($throttleKey, 120);

        if (! $otpService->verify($user, $request->otp_code)) {
            ActivityLogger::log('otp_failed', "Percobaan kode OTP Super Admin gagal untuk {$user->email}.", $user, $request, 'User', $user->id);

            return back()->with('error', 'Kode OTP tidak valid, sudah kedaluwarsa, atau melebihi batas percobaan.');
        }

        RateLimiter::clear($throttleKey);
        $request->session()->put('super_admin_otp_verified', true);
        $request->session()->regenerate();

        \Illuminate\Support\Facades\DB::table('user_sessions')->updateOrInsert(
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

        ActivityLogger::log('otp_verified', "Verifikasi OTP Super Admin berhasil untuk {$user->email}.", $user, $request, 'User', $user->id);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Verifikasi OTP berhasil. Selamat datang, ' . $user->name . '!');
    }

    public function resend(Request $request, SuperAdminOtpService $otpService)
    {
        $user = $request->user();
        if (! $user || $user->role !== 'super_admin') {
            return redirect()->route('login');
        }

        $resendKey = 'superadmin-otp-resend:' . $user->id;
        if (RateLimiter::tooManyAttempts($resendKey, 3)) {
            $seconds = RateLimiter::availableIn($resendKey);
            return back()->with('error', "Batas kirim ulang OTP tercapai. Coba lagi dalam {$seconds} detik.");
        }

        RateLimiter::hit($resendKey, 180);
        $otpService->generateAndSend($user);
        ActivityLogger::log('otp_resent', "Kode OTP baru dikirim ulang ke email Super Admin {$user->email}.", $user, $request, 'User', $user->id);

        return back()->with('success', 'Kode OTP baru telah dikirim ke email Anda (' . $user->email . ').');
    }
}
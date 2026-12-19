<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class EnsureActiveSessionAndOtp
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return $next($request);
        }

        $user = $request->user();

        if (isset($user->is_active) && ! $user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => 'Akun Anda sedang diblokir atau dinonaktifkan.',
            ]);
        }

        $sessionId = $request->session()->getId();
        $revoked = DB::table('user_sessions')
            ->where('user_id', $user->id)
            ->where('session_id', $sessionId)
            ->where('is_revoked', true)
            ->exists();

        if ($revoked) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => 'Sesi login Anda telah diakhiri oleh Super Admin.',
            ]);
        }

        DB::table('user_sessions')->updateOrInsert(
            ['user_id' => $user->id, 'session_id' => $sessionId],
            [
                'ip_address'        => $request->ip(),
                'user_agent'        => $request->userAgent(),
                'last_activity_at'  => now(),
                'is_revoked'        => false,
                'updated_at'        => now(),
                'created_at'        => now(),
            ]
        );

        if ($user->role === 'super_admin' && ! $request->session()->get('super_admin_otp_verified', false)) {
            if (! $request->routeIs('superadmin.otp.*') && ! $request->routeIs('logout')) {
                return redirect()->route('superadmin.otp.form');
            }
        }

        return $next($request);
    }
}
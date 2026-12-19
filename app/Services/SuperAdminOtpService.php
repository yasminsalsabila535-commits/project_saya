<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class SuperAdminOtpService
{
    public function generateAndSend(User $user): string
    {
        $code = (string) random_int(100000, 999999);

        $user->forceFill([
            'otp_code_hash'  => Hash::make($code),
            'otp_expires_at' => now()->addMinutes(10),
            'otp_attempts'   => 0,
        ])->save();

        Mail::raw(
            "Kode OTP login Super Admin WaspadaID Anda adalah: {$code}\nBerlaku selama 10 menit. Jangan bagikan kode ini kepada siapa pun.",
            function ($message) use ($user) {
                $message->to($user->email)
                    ->subject('Kode OTP Verifikasi Login Super Admin - WaspadaID');
            }
        );

        return $code;
    }

    public function verify(User $user, string $inputCode): bool
    {
        if (! $user->otp_code_hash || ! $user->otp_expires_at || now()->greaterThan($user->otp_expires_at)) {
            return false;
        }

        if ($user->otp_attempts >= 5) {
            return false;
        }

        $user->increment('otp_attempts');

        if (! Hash::check($inputCode, $user->otp_code_hash)) {
            return false;
        }

        $user->forceFill([
            'otp_code_hash'  => null,
            'otp_expires_at' => null,
            'otp_attempts'   => 0,
        ])->save();

        return true;
    }
}
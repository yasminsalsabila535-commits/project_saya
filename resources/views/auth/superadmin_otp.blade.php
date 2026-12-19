@extends('layouts.app')

@section('title', 'Verifikasi OTP Super Admin - WaspadaID')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-2">Verifikasi OTP Super Admin</h4>
                    <p class="text-muted small mb-3">
                        Masukkan kode OTP 6 digit yang telah dikirim ke email <strong>{{ $user->email }}</strong>.
                    </p>

                    @if(session('success'))
                        <div class="alert alert-success small">{{ session('success') }}</div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger small">{{ session('error') }}</div>
                    @endif

                    <form method="POST" action="{{ route('superadmin.otp.verify') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="otp_code" class="form-label">Kode OTP (6 Digit)</label>
                            <input type="text" name="otp_code" id="otp_code" maxlength="6" pattern="[0-9]{6}"
                                   class="form-control @error('otp_code') is-invalid @enderror" required autofocus>
                            @error('otp_code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Verifikasi OTP</button>
                    </form>

                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <form method="POST" action="{{ route('superadmin.otp.resend') }}">
                            @csrf
                            <button type="submit" class="btn btn-link btn-sm p-0">Kirim Ulang OTP</button>
                        </form>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-link btn-sm text-danger p-0">Keluar</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@extends('layouts.app')

@section('title', 'Daftar Akun Pelapor - WaspadaID')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="card card-modern p-4 p-md-5">
                <div class="text-center mb-4">
                    <h3 class="fw-bold">Registrasi Akun Pelapor</h3>
                    <p class="text-muted small">Buat akun untuk melaporkan tindakan penipuan dan memantau status verifikasi.</p>
                </div>

                @if(session('error'))
                    <div class="alert alert-danger rounded-3 small">{{ session('error') }}</div>
                @endif

                <form action="{{ route('register.post') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Lengkap (Sesuai Identitas)</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Alamat Email</label>
                            <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required>
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nomor WhatsApp / HP</label>
                            <input type="text" name="phone" value="{{ old('phone') }}" class="form-control @error('phone') is-invalid @enderror" placeholder="0812xxxx" required>
                            @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Kata Sandi (Min. 8 Karakter)</label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Konfirmasi Kata Sandi</label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>
                    </div>

                    <x-captcha-card :question="$captchaQuestion ?? ''" />
                    </div>

                    <div class="mb-4 p-3 bg-light rounded-3 border">
                        <div class="form-check">
                            <input class="form-check-input @error('agree_terms') is-invalid @enderror" type="checkbox" name="agree_terms" id="agreeTerms" value="1" required>
                            <label class="form-check-label small" for="agreeTerms">
                                Saya telah membaca dan menyetujui <a href="{{ route('public.terms') }}" target="_blank" class="fw-bold">Terms & Conditions (Syarat & Ketentuan)</a> serta menyatakan bahwa setiap laporan yang saya kirim adalah benar dan dapat dipertanggungjawabkan.
                            </label>
                            @error('agree_terms') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary-gradient btn-lg w-100 rounded-3 fw-semibold">
                        <i class="bi bi-person-plus-fill me-2"></i> Daftar Sekarang
                    </button>
                </form>

                <div class="text-center mt-4 small">
                    Sudah memiliki akun? <a href="{{ route('login') }}" class="fw-bold text-decoration-none">Masuk di sini</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
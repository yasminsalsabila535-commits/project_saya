@extends('layouts.app')

@section('title', 'Masuk ke Akun - WaspadaID')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card card-modern p-4 p-md-5">
                <div class="text-center mb-4">
                    <div class="bg-primary text-white rounded-4 d-inline-flex p-3 mb-2">
                        <i class="bi bi-shield-lock-fill fs-3"></i>
                    </div>
                    <h3 class="fw-bold">Masuk ke WaspadaID</h3>
                    <p class="text-muted small">Akses Area Pelapor, Admin, atau Super Admin</p>
                </div>

                @if(session('error'))
                    <div class="alert alert-danger rounded-3 small">{{ session('error') }}</div>
                @endif

                @if(session('success'))
                    <div class="alert alert-success rounded-3 small">{{ session('success') }}</div>
                @endif

                @if(session('lockout_seconds'))
                    <div class="alert alert-warning border-warning rounded-3 text-center" id="lockoutBox">
                        <i class="bi bi-alarm-fill fs-4 text-danger d-block mb-1"></i>
                        <strong>Akses Login Terkunci Sementara!</strong>
                        <p class="small mb-1">Salah memasukkan kata sandi 3 kali. Silakan tunggu:</p>
                        <div class="fs-4 fw-bold text-danger font-monospace" id="countdownTimer">05:00</div>
                    </div>
                @endif

                <form action="{{ route('login.post') }}" method="POST" id="loginForm">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Alamat Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control form-control-lg @error('email') is-invalid @enderror" placeholder="nama@email.com" required autofocus>
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kata Sandi</label>
                        <div class="input-group input-group-lg">
                            <input type="password" name="password" id="passwordInput" class="form-control @error('password') is-invalid @enderror" placeholder="••••••••" required>
                            <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        @error('password') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </div>

                    <x-captcha-card :question="$captchaQuestion ?? ''" />
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember">
                            <label class="form-check-label small" for="remember">Ingat saya</label>
                        </div>
                        <small class="text-muted">Maks. 3x percobaan salah</small>
                    </div>

                    <button type="submit" id="btnSubmitLogin" class="btn btn-primary-gradient btn-lg w-100 rounded-3 fw-semibold">
                        <i class="bi bi-box-arrow-in-right me-2"></i> Masuk Sekarang
                    </button>
                </form>

                <div class="text-center mt-4 small">
                    Belum punya akun pelapor? <a href="{{ route('register') }}" class="fw-bold text-decoration-none">Daftar di sini</a>
                </div>

                
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('togglePassword').addEventListener('click', function () {
        const input = document.getElementById('passwordInput');
        const icon = this.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('bi-eye-slash', 'bi-eye');
        }
    });

    @if(session('lockout_seconds'))
    let seconds = {{ (int) session('lockout_seconds') }};
    const timerEl = document.getElementById('countdownTimer');
    const btnSubmit = document.getElementById('btnSubmitLogin');
    btnSubmit.disabled = true;

    const interval = setInterval(() => {
        if (seconds <= 0) {
            clearInterval(interval);
            timerEl.textContent = "00:00 (Silakan coba lagi)";
            btnSubmit.disabled = false;
            return;
        }
        const mins = String(Math.floor(seconds / 60)).padStart(2, '0');
        const secs = String(seconds % 60).padStart(2, '0');
        timerEl.textContent = `${mins}:${secs}`;
        seconds--;
    }, 1000);
    @endif
</script>
@endpush
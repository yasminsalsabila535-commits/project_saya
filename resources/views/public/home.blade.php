@extends('layouts.app')

@section('content')
<!-- Hero & Quick Check -->
<section class="hero-gradient py-5">
    <div class="container py-4">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="badge bg-info text-dark fw-semibold px-3 py-2 rounded-pill mb-3">
                    <i class="bi bi-shield-check me-1"></i> Portal Verifikasi & Pelaporan Penipuan Digital
                </span>
                <h1 class="display-5 fw-bold mb-3">Cek Rekening & Nomor Sebelum Anda Bertransaksi</h1>
                <p class="lead text-light opacity-75 mb-4">
                    Lindungi diri Anda dari penipuan belanja online, investasi bodong, dan phishing. Periksa riwayat rekening bank, e-wallet, atau nomor WhatsApp secara instan.
                </p>

                <!-- Search Form -->
                <form action="{{ route('public.check') }}" method="GET" class="bg-white p-2 rounded-4 shadow-lg">
                    <div class="input-group input-group-lg">
                        <span class="input-group-text bg-transparent border-0 text-primary">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" name="q" class="form-control border-0 shadow-none" placeholder="Masukkan No. Rekening / No. HP / E-Wallet..." required>
                        <button type="submit" class="btn btn-primary-gradient px-4 rounded-3 fw-semibold">
                            Periksa Sekarang
                        </button>
                    </div>
                </form>

                <div class="mt-3 d-flex flex-wrap gap-3 small text-light">
                    <span><i class="bi bi-check-circle-fill text-info me-1"></i> Data Terverifikasi Admin</span>
                    <span><i class="bi bi-check-circle-fill text-info me-1"></i> Bukti Transfer Valid</span>
                    <span><i class="bi bi-check-circle-fill text-info me-1"></i> Gratis untuk Publik</span>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card card-modern bg-white text-dark p-4">
                    <h5 class="fw-bold mb-3"><i class="bi bi-bar-chart-line-fill text-primary me-2"></i>Statistik Sistem Real-Time</h5>
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="p-3 rounded-3 bg-light">
                                <div class="text-muted small">Total Laporan Masuk</div>
                                <div class="fs-3 fw-bold text-primary">{{ number_format($stats['total_reports']) }}</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 rounded-3 bg-danger bg-opacity-10">
                                <div class="text-danger small">Terbukti Penipuan</div>
                                <div class="fs-3 fw-bold text-danger">{{ number_format($stats['verified_blacklist']) }}</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 rounded-3 bg-warning bg-opacity-10">
                                <div class="text-warning-emphasis small">Dalam Verifikasi</div>
                                <div class="fs-3 fw-bold text-warning-emphasis">{{ number_format($stats['pending_reports']) }}</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 rounded-3 bg-success bg-opacity-10">
                                <div class="text-success small">Total Kerugian Dilaporkan</div>
                                <div class="fs-6 fw-bold text-success mt-2">Rp {{ number_format($stats['total_loss'], 0, ',', '.') }}</div>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <a href="{{ Auth::check() ? route('pelapor.reports.create') : route('register') }}" class="btn btn-danger w-100 py-2 fw-semibold rounded-3">
                        <i class="bi bi-megaphone-fill me-2"></i> Laporkan Penipuan Sekarang
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Daftar Blacklist Terbaru -->
<section class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Daftar Penipuan Terverifikasi Terbaru</h3>
            <p class="text-muted mb-0">Nomor rekening dan kontak yang telah terbukti melakukan penipuan.</p>
        </div>
        <a href="{{ route('public.scams') }}" class="btn btn-outline-primary rounded-pill px-4">Lihat Semua <i class="bi bi-arrow-right"></i></a>
    </div>

    <div class="row g-4">
        @forelse($recentBlacklist as $item)
            <div class="col-md-6 col-lg-4">
                <div class="card card-modern h-100 p-3">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="badge badge-soft-danger px-3 py-2 rounded-pill">
                            <i class="bi bi-exclamation-octagon-fill me-1"></i> BLACKLIST
                        </span>
                        <small class="text-muted">{{ $item->verified_at ? $item->verified_at->diffForHumans() : '' }}</small>
                    </div>
                    <h5 class="fw-bold mb-1">{{ $item->reported_name }}</h5>
                    <div class="bg-light p-2 rounded-3 my-2 border">
                        <small class="text-muted d-block">{{ strtoupper($item->account_type) }} - {{ $item->provider_name }}</small>
                        <span class="fw-bold fs-5 text-danger font-monospace">{{ $item->account_number }}</span>
                    </div>
                    <p class="small text-muted mb-2">
                        <i class="bi bi-tag-fill text-primary me-1"></i> {{ $item->category->name ?? 'Penipuan' }}
                    </p>
                    <p class="small text-secondary flex-grow-1">{{ Str::limit($item->chronology, 100) }}</p>
                    <div class="border-top pt-2 d-flex justify-content-between align-items-center small">
                        <span class="text-muted">Kerugian:</span>
                        <span class="fw-bold text-dark">Rp {{ number_format($item->loss_amount, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-4 text-muted">Belum ada data terverifikasi.</div>
        @endforelse
    </div>
</section>

<!-- Edukasi & Tips -->
<section class="bg-white py-5 border-top">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold mb-1">Edukasi & Tips Keamanan Digital</h3>
                <p class="text-muted mb-0">Kenali berbagai modus penipuan terbaru agar terhindar dari kerugian.</p>
            </div>
            <a href="{{ route('public.education') }}" class="btn btn-outline-dark rounded-pill px-4">Semua Artikel</a>
        </div>

        <div class="row g-4">
            @foreach($educations as $edu)
                <div class="col-md-4">
                    <div class="card card-modern border h-100 p-4">
                        <span class="badge badge-soft-info align-self-start mb-2 px-3 py-1">{{ $edu->badge }}</span>
                        <h5 class="fw-bold">{{ $edu->title }}</h5>
                        <p class="text-muted small flex-grow-1">{{ $edu->summary }}</p>
                        <a href="{{ route('public.education.detail', $edu->slug) }}" class="text-primary fw-semibold text-decoration-none">
                            Baca Selengkapnya <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection

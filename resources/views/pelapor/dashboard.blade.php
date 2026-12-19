@extends('layouts.app')

@section('title', 'Area Pelapor - Pantau Status Laporan')

@section('content')
<div class="container py-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h2 class="fw-bold mb-1">Area Pelapor & Pantau Status</h2>
            <p class="text-muted mb-0">Kelola laporan penipuan yang Anda kirimkan dan pantau hasil verifikasi Admin.</p>
        </div>
        <a href="{{ route('pelapor.reports.create') }}" class="btn btn-danger btn-lg rounded-pill px-4 shadow-sm">
            <i class="bi bi-plus-circle-fill me-2"></i> Buat Laporan Penipuan
        </a>
    </div>

    <!-- Summary Cards -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card card-modern p-3 border-start border-primary border-4">
                <div class="text-muted small">Total Laporan Saya</div>
                <div class="fs-3 fw-bold">{{ $summary['total'] }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card card-modern p-3 border-start border-warning border-4">
                <div class="text-muted small">Menunggu Verifikasi</div>
                <div class="fs-3 fw-bold text-warning-emphasis">{{ $summary['pending'] }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card card-modern p-3 border-start border-success border-4">
                <div class="text-muted small">Terverifikasi (Blacklist)</div>
                <div class="fs-3 fw-bold text-success">{{ $summary['verified'] }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card card-modern p-3 border-start border-danger border-4">
                <div class="text-muted small">Ditolak</div>
                <div class="fs-3 fw-bold text-danger">{{ $summary['rejected'] }}</div>
            </div>
        </div>
    </div>

    <!-- Tabel Riwayat Laporan -->
    <div class="card card-modern overflow-hidden">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0"><i class="bi bi-list-check me-2 text-primary"></i>Riwayat Laporan Anda</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kode Tiket</th>
                        <th>Terlapor & Rekening</th>
                        <th>Kategori</th>
                        <th>Kerugian</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reports as $r)
                        <tr>
                            <td><span class="badge bg-dark">{{ $r->ticket_code }}</span></td>
                            <td>
                                <div class="fw-bold">{{ $r->reported_name }}</div>
                                <small class="text-muted">{{ $r->provider_name }} - <span class="font-monospace">{{ $r->account_number }}</span></small>
                            </td>
                            <td>{{ $r->category->name ?? '-' }}</td>
                            <td>Rp {{ number_format($r->loss_amount, 0, ',', '.') }}</td>
                            <td>
                                @if($r->status === 'pending')
                                    <span class="badge badge-soft-warning px-3 py-2">Menunggu Verifikasi</span>
                                @elseif($r->status === 'verified')
                                    <span class="badge badge-soft-success px-3 py-2">Terverifikasi / Blacklist</span>
                                @else
                                    <span class="badge badge-soft-danger px-3 py-2">Ditolak</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('pelapor.reports.show', $r) }}" class="btn btn-sm btn-outline-primary" title="Detail & Status">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>
                                    @if($r->status === 'pending')
                                        <a href="{{ route('pelapor.reports.edit', $r) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('pelapor.reports.destroy', $r) }}" method="POST" onsubmit="return confirm('Batalkan dan hapus laporan ini?')">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                Anda belum membuat laporan penipuan. Klik tombol <strong>Buat Laporan Penipuan</strong> di atas untuk memulai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">
            {{ $reports->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection

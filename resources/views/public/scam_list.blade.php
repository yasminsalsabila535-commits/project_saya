@extends('layouts.app')

@section('title', 'Daftar Penipuan Terverifikasi - WaspadaID')

@section('content')
<div class="container py-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h2 class="fw-bold mb-1">Daftar Penipuan Terverifikasi (Blacklist Publik)</h2>
            <p class="text-muted mb-0">Database rekening dan nomor pelaku penipuan yang telah lolos verifikasi bukti.</p>
        </div>
        <a href="{{ Auth::check() ? route('pelapor.reports.create') : route('login') }}" class="btn btn-danger rounded-pill px-4">
            <i class="bi bi-plus-circle me-1"></i> Buat Laporan Baru
        </a>
    </div>

    <!-- Filter -->
    <div class="card card-modern p-3 mb-4">
        <form action="{{ route('public.scams') }}" method="GET" class="row g-2">
            <div class="col-md-5">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari nomor rekening, nama terlapor, atau bank...">
            </div>
            <div class="col-md-4">
                <select name="category_id" class="form-select">
                    <option value="">-- Semua Kategori Modus --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-funnel me-1"></i> Filter</button>
                <a href="{{ route('public.scams') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="card card-modern overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Kode Tiket</th>
                        <th>Terlapor</th>
                        <th>Bank / E-Wallet / No. HP</th>
                        <th>Kategori Modus</th>
                        <th>Kerugian</th>
                        <th>Tgl Verifikasi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reports as $r)
                        <tr>
                            <td><span class="badge bg-secondary">{{ $r->ticket_code }}</span></td>
                            <td class="fw-semibold">{{ $r->reported_name }}</td>
                            <td>
                                <span class="badge bg-danger me-1">{{ $r->provider_name }}</span>
                                <span class="fw-bold font-monospace text-danger">{{ $r->account_number }}</span>
                            </td>
                            <td>{{ $r->category->name ?? '-' }}</td>
                            <td class="fw-semibold">Rp {{ number_format($r->loss_amount, 0, ',', '.') }}</td>
                            <td class="small text-muted">{{ $r->verified_at ? $r->verified_at->format('d M Y') : '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Data tidak ditemukan.</td>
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

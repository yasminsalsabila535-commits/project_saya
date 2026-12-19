@extends('layouts.admin')

@section('page_title', 'Verifikasi Laporan Masuk')

@section('content')
<div class="card card-admin p-3 mb-4">
    <form action="{{ route('admin.reports.index') }}" method="GET" class="row g-2">
        <div class="col-md-5">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari Kode Tiket / No. Rekening / Nama Terlapor...">
        </div>
        <div class="col-md-4">
            <select name="status" class="form-select">
                <option value="">-- Semua Status --</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Menunggu Verifikasi (Pending)</option>
                <option value="verified" {{ request('status') == 'verified' ? 'selected' : '' }}>Terverifikasi (Blacklist)</option>
                <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Ditolak</option>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary w-100">Filter</button>
            <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>
</div>

<div class="card card-admin overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Tiket</th>
                    <th>Pelapor</th>
                    <th>Terlapor & Rekening</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reports as $r)
                    <tr>
                        <td><span class="badge bg-dark">{{ $r->ticket_code }}</span></td>
                        <td>
                            <div class="fw-semibold">{{ $r->user->name ?? '-' }}</div>
                            <small class="text-muted">{{ $r->user->email ?? '' }}</small>
                        </td>
                        <td>
                            <div class="fw-bold">{{ $r->reported_name }}</div>
                            <small class="text-danger font-monospace">{{ $r->provider_name }}: {{ $r->account_number }}</small>
                        </td>
                        <td>{{ $r->category->name ?? '-' }}</td>
                        <td>
                            @if($r->status === 'pending')
                                <span class="badge bg-warning text-dark">Pending</span>
                            @elseif($r->status === 'verified')
                                <span class="badge bg-success">Verified</span>
                            @else
                                <span class="badge bg-danger">Rejected</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.reports.show', $r) }}" class="btn btn-sm btn-primary">
                                    <i class="bi bi-check2-square"></i> Verifikasi
                                </a>
                                <form action="{{ route('admin.reports.destroy', $r) }}" method="POST" onsubmit="return confirm('Hapus laporan ini secara permanen?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center py-4 text-muted">Tidak ada data laporan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-3">{{ $reports->links('pagination::bootstrap-5') }}</div>
</div>
@endsection

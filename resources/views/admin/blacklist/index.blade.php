@extends('layouts.admin')

@section('page_title', 'Database Blacklist & Ekspor Data')

@section('content')
<div class="card card-admin p-3 mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
        <form action="{{ route('admin.blacklist.index') }}" method="GET" class="d-flex flex-wrap gap-2 flex-grow-1">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" style="max-width: 280px;" placeholder="Cari nomor / nama...">
            <select name="category_id" class="form-select" style="max-width: 250px;">
                <option value="">-- Semua Kategori --</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-primary">Filter</button>
        </form>

        <a href="{{ route('admin.blacklist.export', request()->query()) }}" class="btn btn-success fw-semibold">
            <i class="bi bi-file-earmark-spreadsheet-fill me-1"></i> Ekspor Data CSV / Excel
        </a>
    </div>
</div>

<div class="card card-admin overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Tiket</th>
                    <th>Terlapor</th>
                    <th>Rekening / Nomor HP</th>
                    <th>Kategori</th>
                    <th>Kerugian</th>
                    <th>Verifikator</th>
                </tr>
            </thead>
            <tbody>
                @forelse($blacklists as $b)
                    <tr>
                        <td><span class="badge bg-danger">{{ $b->ticket_code }}</span></td>
                        <td class="fw-bold">{{ $b->reported_name }}</td>
                        <td class="font-monospace text-danger fw-bold">{{ $b->provider_name }} - {{ $b->account_number }}</td>
                        <td>{{ $b->category->name ?? '-' }}</td>
                        <td>Rp {{ number_format($b->loss_amount, 0, ',', '.') }}</td>
                        <td class="small">{{ $b->verifier->name ?? 'Admin' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada data blacklist.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-3">{{ $blacklists->links('pagination::bootstrap-5') }}</div>
</div>
@endsection

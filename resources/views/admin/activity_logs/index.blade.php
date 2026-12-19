@extends('layouts.admin')

@section('page_title', 'Activity Log & Audit Keamanan (Super Admin)')

@section('content')
<div class="card card-admin p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h5 class="fw-bold mb-0">Riwayat Aktivitas & Keamanan Sistem</h5>
        <form method="GET" action="{{ route('admin.activity-logs.index') }}" class="d-flex gap-2">
            <input type="text" name="action" value="{{ request('action') }}" class="form-control form-control-sm" placeholder="Filter aksi (mis. login, otp, block)">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Cari email / deskripsi / IP">
            <button type="submit" class="btn btn-sm btn-primary">Filter</button>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-sm table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Waktu</th>
                    <th>Pengguna & Role</th>
                    <th>Aksi</th>
                    <th>Deskripsi</th>
                    <th>IP & Perangkat</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                    <tr>
                        <td class="text-nowrap small">{{ $log->created_at }}</td>
                        <td class="small">
                            <div class="fw-semibold">{{ $log->user_email ?? 'Guest / Tidak Login' }}</div>
                            <span class="badge bg-secondary">{{ $log->role ?? '-' }}</span>
                        </td>
                        <td><code class="small">{{ $log->action }}</code></td>
                        <td class="small">{{ $log->description }}</td>
                        <td class="small text-muted">
                            <div>IP: {{ $log->ip_address ?? '-' }}</div>
                            <div class="text-truncate" style="max-width: 220px;" title="{{ $log->user_agent }}">{{ $log->user_agent ?? '-' }}</div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Belum ada catatan aktivitas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $logs->withQueryString()->links() }}
    </div>
</div>
@endsection
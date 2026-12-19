@extends('layouts.admin')

@section('page_title', 'Dashboard Analitik & Statistik')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card card-admin p-3 border-start border-primary border-4">
            <div class="text-muted small">Total Laporan</div>
            <div class="fs-3 fw-bold">{{ $stats['total_reports'] }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-admin p-3 border-start border-warning border-4">
            <div class="text-muted small">Perlu Verifikasi (Pending)</div>
            <div class="fs-3 fw-bold text-warning-emphasis">{{ $stats['pending_reports'] }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-admin p-3 border-start border-danger border-4">
            <div class="text-muted small">Blacklist Aktif</div>
            <div class="fs-3 fw-bold text-danger">{{ $stats['verified_reports'] }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-admin p-3 border-start border-success border-4">
            <div class="text-muted small">Total Pengguna Terdaftar</div>
            <div class="fs-3 fw-bold text-success">{{ $stats['total_users'] }}</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card card-admin p-4 h-100">
            <h5 class="fw-bold mb-3">Distribusi Laporan per Kategori</h5>
            <canvas id="categoryChart" height="220"></canvas>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card card-admin p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Antrean Verifikasi Terbaru</h5>
                <a href="{{ route('admin.reports.index', ['status' => 'pending']) }}" class="btn btn-sm btn-outline-primary">Semua Antrean</a>
            </div>
            <div class="table-responsive">
                <table class="table table-sm table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Tiket</th>
                            <th>Terlapor</th>
                            <th>Rekening/HP</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($latestPending as $lp)
                            <tr>
                                <td><span class="badge bg-secondary">{{ $lp->ticket_code }}</span></td>
                                <td>{{ $lp->reported_name }}</td>
                                <td class="font-monospace">{{ $lp->provider_name }} - {{ $lp->account_number }}</td>
                                <td>
                                    <a href="{{ route('admin.reports.show', $lp) }}" class="btn btn-sm btn-primary">Periksa</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-4">Tidak ada antrean verifikasi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js" integrity="sha384-vsrfeLOOY6KuIYKDlmVH5UiBmgIdB1oEf7p01YgWHuqmOHfZr374+odEv96n9tNC" crossorigin="anonymous"></script>
    const ctx = document.getElementById('categoryChart');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($categoryChart->pluck('name')) !!},
            datasets: [{
                label: 'Jumlah Laporan',
                data: {!! json_encode($categoryChart->pluck('reports_count')) !!},
                backgroundColor: ['#2563eb', '#dc2626', '#d97706', '#0d9488', '#7c3aed'],
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } }
        }
    });
</script>
@endpush

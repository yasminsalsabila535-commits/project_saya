@extends('layouts.app')

@section('title', 'Detail & Pantau Status Laporan - WaspadaID')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card card-modern p-4 p-md-5">
                <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
                    <div>
                        <span class="badge bg-dark mb-1">{{ $report->ticket_code }}</span>
                        <h3 class="fw-bold mb-0">Detail Laporan Penipuan</h3>
                    </div>
                    <div>
                        @if($report->status === 'pending')
                            <span class="badge badge-soft-warning fs-6 px-3 py-2">Menunggu Verifikasi</span>
                        @elseif($report->status === 'verified')
                            <span class="badge badge-soft-success fs-6 px-3 py-2">Terverifikasi (Blacklist)</span>
                        @else
                            <span class="badge badge-soft-danger fs-6 px-3 py-2">Ditolak</span>
                        @endif
                    </div>
                </div>

                @if($report->admin_note)
                    <div class="alert {{ $report->status === 'verified' ? 'alert-success' : 'alert-danger' }} rounded-3">
                        <strong><i class="bi bi-chat-left-text-fill me-1"></i> Catatan Verifikator Admin:</strong>
                        <p class="mb-0 mt-1">{{ $report->admin_note }}</p>
                    </div>
                @endif

                <table class="table table-bordered">
                    <tr><th width="35%">Nama Terlapor</th><td>{{ $report->reported_name }}</td></tr>
                    <tr><th>Kategori Modus</th><td>{{ $report->category->name ?? '-' }}</td></tr>
                    <tr><th>Rekening / Nomor</th><td><strong>{{ $report->provider_name }}</strong> - <span class="font-monospace text-danger fw-bold">{{ $report->account_number }}</span></td></tr>
                    <tr><th>Total Kerugian</th><td>Rp {{ number_format($report->loss_amount, 0, ',', '.') }}</td></tr>
                    <tr><th>Tanggal Kejadian</th><td>{{ $report->incident_date->format('d F Y') }}</td></tr>
                    <tr><th>Kronologi</th><td style="white-space: pre-line;">{{ $report->chronology }}</td></tr>
                    <tr>
                        <th>Bukti Lampiran</th>
                        <td>
                            @if($report->evidence_file)
                                <a href="{{ asset('storage/' . $report->evidence_file) }}" target="_blank" class="btn btn-sm btn-primary">
                                    <i class="bi bi-file-earmark-arrow-down me-1"></i> Lihat File Bukti
                                </a>
                            @else
                                <span class="text-muted small">Data sampel (tanpa lampiran file)</span>
                            @endif
                        </td>
                    </tr>
                </table>

                <a href="{{ route('pelapor.dashboard') }}" class="btn btn-outline-secondary mt-3">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard Pelapor
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

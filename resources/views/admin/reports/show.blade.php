@extends('layouts.admin')

@section('page_title', 'Detail & Keputusan Verifikasi Laporan')

@section('content')
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card card-admin p-4">
            <h5 class="fw-bold mb-3">Informasi Laporan ({{ $report->ticket_code }})</h5>
            <table class="table table-bordered">
                <tr><th width="35%">Pelapor</th><td>{{ $report->user->name }} ({{ $report->user->email }} / {{ $report->user->phone }})</td></tr>
                <tr><th>Nama Terlapor</th><td class="fw-bold">{{ $report->reported_name }}</td></tr>
                <tr><th>Jenis & Provider</th><td>{{ strtoupper($report->account_type) }} - {{ $report->provider_name }}</td></tr>
                <tr><th>Nomor Rekening / HP</th><td class="fs-5 fw-bold text-danger font-monospace">{{ $report->account_number }}</td></tr>
                <tr><th>Kategori Modus</th><td>{{ $report->category->name ?? '-' }}</td></tr>
                <tr><th>Total Kerugian</th><td class="fw-bold">Rp {{ number_format($report->loss_amount, 0, ',', '.') }}</td></tr>
                <tr><th>Tanggal Kejadian</th><td>{{ $report->incident_date->format('d F Y') }}</td></tr>
                <tr><th>Kronologi</th><td style="white-space: pre-line;">{{ $report->chronology }}</td></tr>
                <tr>
                    <th>File Bukti</th>
                    <td>
                        @if($report->evidence_file)
                            <a href="{{ asset('storage/' . $report->evidence_file) }}" target="_blank" class="btn btn-sm btn-info text-white fw-semibold">
                                <i class="bi bi-file-earmark-image me-1"></i> Buka Bukti Lampiran
                            </a>
                        @else
                            <span class="text-muted">Tidak ada lampiran file</span>
                        @endif
                    </td>
                </tr>
            </table>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card card-admin p-4">
            <h5 class="fw-bold mb-3"><i class="bi bi-shield-check text-primary me-2"></i>Panel Keputusan Admin</h5>
            <form action="{{ route('admin.reports.verify', $report) }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold">Status Verifikasi</label>
                    <select name="status" class="form-select form-select-lg" required>
                        <option value="verified" {{ $report->status == 'verified' ? 'selected' : '' }}>Setujui & Masukkan ke Blacklist Publik</option>
                        <option value="rejected" {{ $report->status == 'rejected' ? 'selected' : '' }}>Tolak Laporan (Bukti Tidak Valid)</option>
                        <option value="pending" {{ $report->status == 'pending' ? 'selected' : '' }}>Tahan (Pending)</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Catatan Verifikator (Wajib)</label>
                    <textarea name="admin_note" rows="4" class="form-control" placeholder="Tuliskan alasan persetujuan atau penolakan..." required>{{ old('admin_note', $report->admin_note) }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                    <i class="bi bi-save me-1"></i> Simpan Keputusan Verifikasi
                </button>
            </form>
            <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-secondary w-100 mt-2">Kembali</a>
        </div>
    </div>
</div>
@endsection

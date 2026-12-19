@extends('layouts.app')

@section('title', 'Edit Laporan - WaspadaID')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card card-modern p-4 p-md-5">
                <h3 class="fw-bold mb-3">Edit Laporan ({{ $report->ticket_code }})</h3>
                <form action="{{ route('pelapor.reports.update', $report) }}" method="POST" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Kategori Modus</label>
                            <select name="category_id" class="form-select" required>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ $report->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Tanggal Kejadian</label>
                            <input type="date" name="incident_date" value="{{ $report->incident_date->format('Y-m-d') }}" class="form-control" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Terlapor</label>
                        <input type="text" name="reported_name" value="{{ $report->reported_name }}" class="form-control" required>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Jenis Akun</label>
                            <select name="account_type" class="form-select" required>
                                <option value="bank" {{ $report->account_type == 'bank' ? 'selected' : '' }}>Rekening Bank</option>
                                <option value="ewallet" {{ $report->account_type == 'ewallet' ? 'selected' : '' }}>E-Wallet</option>
                                <option value="phone" {{ $report->account_type == 'phone' ? 'selected' : '' }}>Nomor Telepon</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Bank / Provider</label>
                            <input type="text" name="provider_name" value="{{ $report->provider_name }}" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Nomor Rekening / HP</label>
                            <input type="text" name="account_number" value="{{ $report->account_number }}" class="form-control" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Total Kerugian (Rp)</label>
                        <input type="number" name="loss_amount" value="{{ $report->loss_amount }}" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kronologi</label>
                        <textarea name="chronology" rows="5" class="form-control" required>{{ $report->chronology }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Ganti Bukti (Opsional)</label>
                        <input type="file" name="evidence_file" accept=".jpg,.jpeg,.png,.pdf" class="form-control">
                    </div>

                    <button type="submit" class="btn btn-primary px-4">Simpan Perubahan</button>
                    <a href="{{ route('pelapor.dashboard') }}" class="btn btn-outline-secondary px-4">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

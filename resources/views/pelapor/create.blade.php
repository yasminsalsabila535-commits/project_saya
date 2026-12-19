@extends('layouts.app')

@section('title', 'Form Laporan Penipuan - WaspadaID')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card card-modern p-4 p-md-5">
                <h3 class="fw-bold mb-1"><i class="bi bi-megaphone-fill text-danger me-2"></i>Form Laporan Penipuan & Unggah Bukti</h3>
                <p class="text-muted mb-4">Lengkapi kronologi dan unggah bukti transaksi agar tim verifikator dapat memproses laporan Anda.</p>

                <form action="{{ route('pelapor.reports.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Kategori Modus Penipuan *</label>
                            <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Tanggal Kejadian *</label>
                            <input type="date" name="incident_date" value="{{ old('incident_date', date('Y-m-d')) }}" max="{{ date('Y-m-d') }}" class="form-control @error('incident_date') is-invalid @enderror" required>
                            @error('incident_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Terlapor / Nama Toko / Akun Pelaku *</label>
                        <input type="text" name="reported_name" value="{{ old('reported_name') }}" class="form-control @error('reported_name') is-invalid @enderror" placeholder="Contoh: Toko Elektronik Jaya / Andi" required>
                        @error('reported_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Jenis Akun Terlapor *</label>
                            <select name="account_type" class="form-select" required>
                                <option value="bank" {{ old('account_type') == 'bank' ? 'selected' : '' }}>Rekening Bank</option>
                                <option value="ewallet" {{ old('account_type') == 'ewallet' ? 'selected' : '' }}>E-Wallet (DANA/OVO/GoPay)</option>
                                <option value="phone" {{ old('account_type') == 'phone' ? 'selected' : '' }}>Nomor Telepon / WhatsApp</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Nama Bank / Provider *</label>
                            <input type="text" name="provider_name" value="{{ old('provider_name') }}" class="form-control @error('provider_name') is-invalid @enderror" placeholder="BCA / BRI / DANA / WA" required>
                            @error('provider_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Nomor Rekening / HP *</label>
                            <input type="text" name="account_number" value="{{ old('account_number') }}" class="form-control @error('account_number') is-invalid @enderror" placeholder="884019xxxx" required>
                            @error('account_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Total Kerugian Materiil (Rp) *</label>
                        <input type="number" name="loss_amount" value="{{ old('loss_amount', 0) }}" min="0" class="form-control @error('loss_amount') is-invalid @enderror" required>
                        <small class="text-muted">Isi 0 jika percobaan penipuan (seperti pengiriman file APK) belum menimbulkan kerugian finansial.</small>
                        @error('loss_amount') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kronologi Lengkap Kejadian *</label>
                        <textarea name="chronology" rows="5" class="form-control @error('chronology') is-invalid @enderror" placeholder="Jelaskan urutan kejadian secara detail..." required>{{ old('chronology') }}</textarea>
                        @error('chronology') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Unggah Bukti (Struk Transfer / Screenshot Chat) *</label>
                        <input type="file" name="evidence_file" accept=".jpg,.jpeg,.png,.pdf" class="form-control @error('evidence_file') is-invalid @enderror" required>
                        <small class="text-muted">Format: JPG, PNG, atau PDF. Ukuran maksimal 4MB.</small>
                        @error('evidence_file') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-check mb-4 p-3 bg-light rounded-3 border">
                        <input class="form-check-input @error('confirm_truth') is-invalid @enderror" type="checkbox" name="confirm_truth" id="confirmTruth" value="1" required>
                        <label class="form-check-label small" for="confirmTruth">
                            Saya menyatakan bahwa informasi dan bukti yang dilampirkan adalah benar sesuai fakta dan tunduk pada <a href="{{ route('public.terms') }}" target="_blank">Terms & Conditions</a>.
                        </label>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-danger btn-lg px-4 rounded-3 fw-semibold">
                            <i class="bi bi-send-fill me-2"></i> Kirim Laporan
                        </button>
                        <a href="{{ route('pelapor.dashboard') }}" class="btn btn-outline-secondary btn-lg px-4 rounded-3">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

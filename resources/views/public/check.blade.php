@extends('layouts.app')

@section('title', 'Cek Rekening & Nomor Telepon - WaspadaID')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card card-modern p-4 p-md-5 text-center mb-4">
                <div class="mx-auto bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 64px; height: 64px;">
                    <i class="bi bi-search fs-3"></i>
                </div>
                <h2 class="fw-bold">Cek Rekening Bank / E-Wallet / Nomor HP</h2>
                <p class="text-muted">Masukkan nomor rekening, nomor DANA/OVO/GoPay, atau nomor WhatsApp untuk memeriksa apakah pernah dilaporkan melakukan penipuan.</p>

                <form action="{{ route('public.check') }}" method="GET" class="mt-3">
                    <div class="input-group input-group-lg shadow-sm">
                        <input type="text" name="q" value="{{ $query }}" class="form-control" placeholder="Contoh: 8840192837 atau 085711223344" required>
                        <button class="btn btn-primary px-4 fw-semibold" type="submit">
                            <i class="bi bi-shield-check me-1"></i> Cek Sekarang
                        </button>
                    </div>
                </form>
            </div>

            @if($query !== '')
                @if($results->count() > 0)
                    <div class="alert alert-danger border-0 shadow-sm rounded-4 p-4">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <i class="bi bi-exclamation-octagon-fill fs-1 text-danger"></i>
                            <div>
                                <h4 class="fw-bold mb-0 text-danger">PERINGATAN! TERINDIKASI PENIPUAN</h4>
                                <p class="mb-0">Ditemukan <strong>{{ $results->count() }} laporan terverifikasi</strong> untuk kata kunci <code>{{ $query }}</code>.</p>
                            </div>
                        </div>
                        <hr>
                        @foreach($results as $res)
                            <div class="bg-white text-dark p-3 rounded-3 mb-3 shadow-sm">
                                <div class="d-flex justify-content-between">
                                    <span class="fw-bold text-danger">{{ $res->provider_name }} - {{ $res->account_number }}</span>
                                    <span class="badge bg-danger">Tiket: {{ $res->ticket_code }}</span>
                                </div>
                                <div class="small text-muted mb-2">Nama Terlapor: <strong>{{ $res->reported_name }}</strong> | Kategori: {{ $res->category->name ?? '-' }}</div>
                                <p class="mb-1 small">{{ $res->chronology }}</p>
                                <div class="small text-secondary">Total Kerugian: <strong>Rp {{ number_format($res->loss_amount, 0, ',', '.') }}</strong></div>
                            </div>
                        @endforeach
                    </div>
                @elseif($pendingCount > 0)
                    <div class="alert alert-warning border-0 shadow-sm rounded-4 p-4">
                        <h5 class="fw-bold"><i class="bi bi-hourglass-split me-2"></i>Dalam Proses Investigasi</h5>
                        <p class="mb-0">Nomor/Rekening <strong>{{ $query }}</strong> memiliki <strong>{{ $pendingCount }} laporan masuk</strong> yang sedang diperiksa buktinya oleh tim Admin. Harap tetap berhati-hati sebelum bertransaksi.</p>
                    </div>
                @else
                    <div class="alert alert-success border-0 shadow-sm rounded-4 p-4">
                        <div class="d-flex align-items-center gap-3">
                            <i class="bi bi-check-circle-fill fs-1 text-success"></i>
                            <div>
                                <h5 class="fw-bold mb-1">Belum Ada Laporan Penipuan Terverifikasi</h5>
                                <p class="mb-0 small">Nomor/Rekening <strong>{{ $query }}</strong> belum tercatat dalam daftar hitam kami. Tetap waspada dan gunakan metode pembayaran yang aman.</p>
                            </div>
                        </div>
                    </div>
                @endif
            @endif
        </div>
    </div>
</div>
@endsection

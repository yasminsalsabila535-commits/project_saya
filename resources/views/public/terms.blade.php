@extends('layouts.app')

@section('title', 'Terms & Conditions (Syarat & Ketentuan) - WaspadaID')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card card-modern p-4 p-md-5">
                <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom">
                    <div class="bg-primary text-white rounded-3 p-3">
                        <i class="bi bi-file-earmark-text-fill fs-3"></i>
                    </div>
                    <div>
                        <h2 class="fw-bold mb-1">Terms & Conditions (Syarat & Ketentuan Penggunaan)</h2>
                        <p class="text-muted mb-0">Terakhir diperbarui: {{ date('d F Y') }}</p>
                    </div>
                </div>

                <h5 class="fw-bold text-primary">1. Penerimaan Syarat & Ketentuan</h5>
                <p>Dengan mendaftarkan akun, mengakses, atau mengirimkan laporan di platform <strong>WaspadaID</strong>, pengguna menyatakan telah membaca, memahami, dan menyetujui seluruh ketentuan yang tercantum dalam dokumen ini sesuai dengan ketentuan Undang-Undang Informasi dan Transaksi Elektronik (UU ITE) yang berlaku di Indonesia.</p>

                <h5 class="fw-bold text-primary mt-4">2. Kewajiban & Tanggung Jawab Pelapor</h5>
                <ul>
                    <li>Pelapor wajib memberikan data identitas diri yang sah dan dapat dipertanggungjawabkan.</li>
                    <li>Setiap laporan penipuan wajib disertai <strong>bukti otentik</strong> (bukti transfer bank/e-wallet, riwayat percakapan, atau dokumen pendukung lain yang tidak direkayasa).</li>
                    <li>Pelapor dilarang keras menggunakan platform ini untuk pencemaran nama baik, fitnah, persaingan usaha tidak sehat, atau melaporkan seseorang tanpa dasar kejadian penipuan yang nyata.</li>
                    <li>Segala konsekuensi hukum yang timbul akibat laporan palsu sepenuhnya menjadi tanggung jawab pribadi pelapor.</li>
                </ul>

                <h5 class="fw-bold text-primary mt-4">3. Proses Verifikasi & Publikasi Blacklist</h5>
                <ul>
                    <li>Setiap laporan yang masuk berstatus <em>Menunggu Verifikasi (Pending)</em> dan tidak langsung ditampilkan pada daftar hitam publik.</li>
                    <li>Tim Admin dan Super Admin berhak menyetujui, meminta perbaikan, atau menolak laporan berdasarkan kelengkapan bukti yang diunggah.</li>
                    <li>Nomor rekening bank, dompet digital, atau nomor telepon yang terbukti melakukan penipuan akan dipublikasikan secara terbatas untuk kepentingan pencegahan dan edukasi masyarakat luas.</li>
                </ul>

                <h5 class="fw-bold text-primary mt-4">4. Keamanan Akun & Kebijakan Jeda Login (Brute-Force Protection)</h5>
                <p>Untuk melindungi keamanan akun pengguna dan integritas data, sistem menerapkan kebijakan pembatasan percobaan masuk: <strong>apabila pengguna salah memasukkan kata sandi sebanyak 3 (tiga) kali berturut-turut, sistem akan mengunci akses login sementara selama 5 (lima) menit</strong>.</p>

                <h5 class="fw-bold text-primary mt-4">5. Perlindungan Data Pribadi</h5>
                <p>Identitas pelapor (nama lengkap, email, dan nomor telepon) dirahasiakan dari publik dan hanya digunakan oleh Admin/Super Admin untuk keperluan verifikasi validitas laporan.</p>

                <div class="alert alert-info mt-4 mb-0 rounded-3">
                    <i class="bi bi-info-circle-fill me-2"></i> Jika Anda memiliki pertanyaan atau keberatan terkait pencantuman data rekening, silakan hubungi tim verifikator melalui saluran resmi kami.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

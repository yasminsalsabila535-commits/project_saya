<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Education;
use App\Models\Report;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $superAdmin = User::create([
            'name' => 'Super Administrator',
            'email' => 'superadmin@waspada.id',
            'phone' => '081100001111',
            'role' => 'super_admin',
            'is_active' => true,
            'agreed_terms_at' => now(),
            'password' => Hash::make('password123'),
        ]);

        $admin = User::create([
            'name' => 'Admin Verifikator',
            'email' => 'admin@waspada.id',
            'phone' => '081200002222',
            'role' => 'admin',
            'is_active' => true,
            'agreed_terms_at' => now(),
            'password' => Hash::make('password123'),
        ]);

        $pelapor = User::create([
            'name' => 'Budi Santoso',
            'email' => 'pelapor@waspada.id',
            'phone' => '081345678901',
            'role' => 'pelapor',
            'is_active' => true,
            'agreed_terms_at' => now(),
            'password' => Hash::make('password123'),
        ]);

        $cat1 = Category::create([
            'name' => 'Penipuan Online Shop / Marketplace',
            'slug' => 'penipuan-online-shop',
            'icon' => 'bi-bag-x',
            'description' => 'Transaksi jual beli fiktif di media sosial atau marketplace dengan barang tidak dikirim.'
        ]);

        $cat2 = Category::create([
            'name' => 'Investasi Bodong & Trading Fiktif',
            'slug' => 'investasi-bodong',
            'icon' => 'bi-graph-down-arrow',
            'description' => 'Penawaran keuntungan tidak wajar melalui grup Telegram/WhatsApp.'
        ]);

        $cat3 = Category::create([
            'name' => 'Phishing & Link APK Berbahaya',
            'slug' => 'phishing-apk',
            'icon' => 'bi-phone-vibrate',
            'description' => 'Pengiriman file APK undangan nikah, resi paket, atau tagihan bank palsu.'
        ]);

        Category::create([
            'name' => 'Penipuan Pinjaman Online Ilegal',
            'slug' => 'pinjol-ilegal',
            'icon' => 'bi-cash-coin',
            'description' => 'Penawaran pinjaman cepat cair yang meminta biaya administrasi di awal.'
        ]);

        Report::create([
            'ticket_code' => 'RPT-20261101-001',
            'user_id' => $pelapor->id,
            'category_id' => $cat1->id,
            'reported_name' => 'Andi Pratama (Toko Gadget Murah)',
            'account_type' => 'bank',
            'provider_name' => 'BCA',
            'account_number' => '8840192837',
            'loss_amount' => 3500000,
            'incident_date' => '2026-11-10',
            'chronology' => 'Pelaku menawarkan iPhone bekas harga miring di Instagram. Setelah transfer Rp 3.500.000 ke rekening BCA 8840192837, nomor WhatsApp pelapor langsung diblokir.',
            'status' => 'verified',
            'admin_note' => 'Bukti transfer dan tangkapan layar percakapan valid. Nomor rekening masuk daftar hitam publik.',
            'verified_by' => $admin->id,
            'verified_at' => now(),
        ]);

        Report::create([
            'ticket_code' => 'RPT-20261105-002',
            'user_id' => $pelapor->id,
            'category_id' => $cat2->id,
            'reported_name' => 'CS Profit Harian Nusantara',
            'account_type' => 'ewallet',
            'provider_name' => 'DANA',
            'account_number' => '085711223344',
            'loss_amount' => 1250000,
            'incident_date' => '2026-11-15',
            'chronology' => 'Dijanjikan profit 30% dalam 3 jam. Setelah deposit awal Rp 1.250.000, pelaku meminta biaya pajak pencairan lagi.',
            'status' => 'verified',
            'admin_note' => 'Terbukti modus investasi fiktif. Akun DANA telah ditambahkan ke database blacklist.',
            'verified_by' => $admin->id,
            'verified_at' => now(),
        ]);

        Report::create([
            'ticket_code' => 'RPT-20261120-003',
            'user_id' => $pelapor->id,
            'category_id' => $cat3->id,
            'reported_name' => 'Kurir Paket Express Palsu',
            'account_type' => 'phone',
            'provider_name' => 'WhatsApp / Telkomsel',
            'account_number' => '081299887766',
            'loss_amount' => 0,
            'incident_date' => '2026-11-22',
            'chronology' => 'Mengirimkan file Lihat_Foto_Paket.apk melalui WhatsApp untuk menguras saldo mobile banking.',
            'status' => 'pending',
        ]);

        Education::create([
            'title' => 'Waspada File APK Berkedok Undangan Nikah & Resi Kurir',
            'slug' => 'waspada-file-apk-berbahaya',
            'badge' => 'Peringatan Tinggi',
            'summary' => 'Jangan pernah menginstal file berekstensi .apk yang dikirim melalui WhatsApp dari nomor tidak dikenal.',
            'content' => "Modus penipuan berbasis malware Android (.apk) terus meningkat. Pelaku menyamar sebagai kurir ekspedisi, petugas bank, atau kerabat yang mengirim undangan pernikahan.

Langkah Pencegahan:
1. Periksa ekstensi file sebelum mengunduh. File foto asli berakhiran .jpg atau .png, bukan .apk.
2. Nonaktifkan izin Install Unknown Apps di pengaturan ponsel Anda.
3. Jika terlanjur menginstal, segera matikan koneksi internet, ganti PIN m-Banking dari perangkat lain, dan reset pabrik ponsel Anda.",
            'author_id' => $superAdmin->id,
        ]);

        Education::create([
            'title' => 'Cara Cek Kredibilitas Rekening Sebelum Transfer Belanja Online',
            'slug' => 'cara-cek-rekening-sebelum-transfer',
            'badge' => 'Panduan Praktis',
            'summary' => 'Selalu verifikasi nomor rekening tujuan dan gunakan rekening bersama resmi saat bertransaksi dengan penjual baru.',
            'content' => "Sebelum mentransfer dana ke penjual di media sosial:
1. Masukkan nomor rekening atau nomor telepon penjual di kolom Cek Rekening WaspadaID.
2. Perhatikan kesesuaian nama pemilik rekening dengan identitas toko.
3. Hindari penjual yang mendesak transfer cepat dengan alasan stok terbatas atau promo kilat.",
            'author_id' => $admin->id,
        ]);
    }
}

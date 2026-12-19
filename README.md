# Sistem Pelaporan Penipuan (WaspadaID) - Laravel + MySQL + Bootstrap 5 + Laragon

Proyek lengkap **Sistem Pelaporan Penipuan** sesuai arsitektur Peta Situs:
1. **Area Publik**:
   - Beranda & Statistik Real-time (Total Laporan, Rekening Terblokir/Blacklist, Kerugian Terlapor)
   - Cek Rekening / Nomor HP / E-Wallet (Pencarian cepat dengan indikator status Aman / Dalam Investigasi / Terbukti Penipuan)
   - Daftar Penipuan Terverifikasi (Filter kategori & pencarian)
   - Edukasi & Tips Anti-Penipuan (CRUD dikelola Admin/Super Admin)
2. **Area Pelapor (Role: `pelapor`)**:
   - Registrasi & Login dengan **Proteksi Brute-Force** (Salah sandi 3x -> Terkunci / Jeda 5 Menit dengan hitung mundur)
   - Halaman **Terms & Conditions (Syarat & Ketentuan)** lengkap dan wajib disetujui saat mendaftar
   - Form Laporan Penipuan + **Unggah Bukti** (Transfer, Chat, Kronologi - multi/single file aman)
   - Pantau Status Laporan (Menunggu Verifikasi, Diproses, Terverifikasi/Blacklist, Ditolak + Catatan Admin)
   - Edit/Hapus laporan yang masih berstatus `pending`
3. **Area Admin (`admin`) & Super Admin (`super_admin`)**:
   - Dashboard Analitik & Grafik Laporan per Kategori
   - Verifikasi Laporan (Terima -> Otomatis masuk Blacklist Publik, atau Tolak dengan alasan)
   - Kelola Kategori Penipuan (CRUD Lengkap)
   - Kelola Edukasi & Tips (CRUD Lengkap)
   - Blacklist & Ekspor Data (Ekspor CSV / Excel-compatible & Cetak Laporan)
   - **Khusus Super Admin**: Kelola Pengguna & Admin (Tambah Admin baru, Ubah Role, Aktifkan/Nonaktifkan Akun, Reset Kunci Login 5 Menit)

---

## Cara Instalasi di Laragon (Windows)

1. Ekstrak folder ini ke `C:\laragon\www\sistem-pelaporan-penipuan`
2. Buka Laragon -> klik **Start All** (Apache/Nginx & MySQL).
3. Klik tombol **Terminal** di Laragon, lalu masuk ke folder proyek:
   ```bash
   cd C:\laragon\www\sistem-pelaporan-penipuan
   ```
4. Jika folder `vendor` belum ada (karena paket zip ringan tanpa vendor), jalankan:
   ```bash
   composer install
   ```
   *(Atau jika membuat project fresh Laravel di Laragon: `composer create-project laravel/laravel temp`, lalu timpa folder `app`, `database`, `resources`, `routes` dari zip ini ke project tersebut).*
5. Salin `.env.example` menjadi `.env`:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
6. Buat database di HeidiSQL / phpMyAdmin dengan nama `db_pelaporan_penipuan` (atau impor langsung file `database/db_pelaporan_penipuan.sql` yang sudah disediakan!).
7. Jika menggunakan migrasi Laravel:
   ```bash
   php artisan migrate --seed
   php artisan storage:link
   ```
8. Buka di browser: `http://sistem-pelaporan-penipuan.test` atau jalankan `php artisan serve` dan buka `http://127.0.0.1:8000`.

---

## Akun Demo Siap Pakai (Password semua akun: `password123`)

| Role | Nama | Email | Hak Akses |
| :--- | :--- | :--- | :--- |
| **Super Admin** | Super Administrator | `superadmin@waspada.id` | Semua fitur Admin + Kelola User & Admin + Reset Lockout |
| **Admin** | Petugas Verifikator | `admin@waspada.id` | Verifikasi Laporan, Kelola Kategori, Edukasi, Blacklist & Ekspor |
| **Pelapor** | Budi Santoso | `pelapor@waspada.id` | Buat Laporan, Unggah Bukti, Pantau Status Laporan |

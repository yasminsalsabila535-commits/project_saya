-- Database: db_pelaporan_penipuan
CREATE DATABASE IF NOT EXISTS `db_pelaporan_penipuan` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `db_pelaporan_penipuan`;

SET FOREIGN_KEY_CHECKS=0;

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `role` enum('pelapor','admin','super_admin') NOT NULL DEFAULT 'pelapor',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `agreed_terms_at` timestamp NULL DEFAULT NULL,
  `failed_login_attempts` int(11) NOT NULL DEFAULT 0,
  `locked_until` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Password untuk semua akun demo di bawah ini adalah: password123
INSERT INTO `users` (`id`, `name`, `email`, `phone`, `role`, `is_active`, `agreed_terms_at`, `failed_login_attempts`, `locked_until`, `password`, `created_at`, `updated_at`) VALUES
(1, 'Super Administrator', 'superadmin@waspada.id', '081100001111', 'super_admin', 1, NOW(), 0, NULL, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NOW(), NOW()),
(2, 'Admin Verifikator', 'admin@waspada.id', '081200002222', 'admin', 1, NOW(), 0, NULL, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NOW(), NOW()),
(3, 'Budi Santoso', 'pelapor@waspada.id', '081345678901', 'pelapor', 1, NOW(), 0, NULL, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NOW(), NOW());

DROP TABLE IF EXISTS `categories`;
CREATE TABLE `categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `icon` varchar(100) DEFAULT 'bi-shield-exclamation',
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `categories` (`id`, `name`, `slug`, `icon`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Penipuan Online Shop / Marketplace', 'penipuan-online-shop', 'bi-bag-x', 'Transaksi jual beli fiktif di media sosial atau marketplace dengan barang tidak dikirim.', NOW(), NOW()),
(2, 'Investasi Bodong & Trading Fiktif', 'investasi-bodong', 'bi-graph-down-arrow', 'Penawaran keuntungan tidak wajar melalui grup Telegram/WhatsApp.', NOW(), NOW()),
(3, 'Phishing & Link APK Berbahaya', 'phishing-apk', 'bi-phone-vibrate', 'Pengiriman file APK undangan nikah, resi paket, atau tagihan bank palsu.', NOW(), NOW()),
(4, 'Penipuan Pinjaman Online Ilegal', 'pinjol-ilegal', 'bi-cash-coin', 'Penawaran pinjaman cepat cair yang meminta biaya administrasi di awal.', NOW(), NOW()),
(5, 'Penipuan Segitiga / Rekening Bersama Palsu', 'rekber-palsu', 'bi-people', 'Pelaku menyamar sebagai pembeli dan penjual sekaligus atau memalsukan admin rekber.', NOW(), NOW());

DROP TABLE IF EXISTS `reports`;
CREATE TABLE `reports` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `ticket_code` varchar(30) NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `category_id` bigint(20) unsigned NOT NULL,
  `reported_name` varchar(255) NOT NULL,
  `account_type` enum('bank','ewallet','phone') NOT NULL DEFAULT 'bank',
  `provider_name` varchar(100) NOT NULL,
  `account_number` varchar(100) NOT NULL,
  `loss_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `incident_date` date NOT NULL,
  `chronology` text NOT NULL,
  `evidence_file` varchar(255) DEFAULT NULL,
  `status` enum('pending','verified','rejected') NOT NULL DEFAULT 'pending',
  `admin_note` text DEFAULT NULL,
  `verified_by` bigint(20) unsigned DEFAULT NULL,
  `verified_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `reports_ticket_code_unique` (`ticket_code`),
  KEY `reports_account_number_index` (`account_number`),
  CONSTRAINT `reports_user_id_fk` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `reports_category_id_fk` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `reports` (`id`, `ticket_code`, `user_id`, `category_id`, `reported_name`, `account_type`, `provider_name`, `account_number`, `loss_amount`, `incident_date`, `chronology`, `evidence_file`, `status`, `admin_note`, `verified_by`, `verified_at`, `created_at`, `updated_at`) VALUES
(1, 'RPT-20261101-001', 3, 1, 'Andi Pratama (Toko Gadget Murah)', 'bank', 'BCA', '8840192837', 3500000.00, '2026-11-10', 'Pelaku menawarkan iPhone bekas harga miring di Instagram. Setelah transfer Rp 3.500.000 ke rekening BCA 8840192837, nomor WhatsApp pelapor langsung diblokir.', NULL, 'verified', 'Bukti transfer dan tangkapan layar percakapan valid. Nomor rekening masuk daftar hitam publik.', 2, NOW(), NOW(), NOW()),
(2, 'RPT-20261105-002', 3, 2, 'CS Profit Harian Nusantara', 'ewallet', 'DANA', '085711223344', 1250000.00, '2026-11-15', 'Dijanjikan profit 30% dalam 3 jam. Setelah deposit awal Rp 1.250.000, pelaku meminta biaya pajak pencairan lagi.', NULL, 'verified', 'Terbukti modus investasi fiktif. Akun DANA telah ditambahkan ke database blacklist.', 2, NOW(), NOW(), NOW()),
(3, 'RPT-20261120-003', 3, 3, 'Kurir Paket Express Palsu', 'phone', 'WhatsApp / Telkomsel', '081299887766', 0.00, '2026-11-22', 'Mengirimkan file Lihat_Foto_Paket.apk melalui WhatsApp untuk menguras saldo mobile banking.', NULL, 'pending', NULL, NULL, NULL, NOW(), NOW());

DROP TABLE IF EXISTS `educations`;
CREATE TABLE `educations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `badge` varchar(50) DEFAULT 'Tips Keamanan',
  `summary` text NOT NULL,
  `content` longtext NOT NULL,
  `author_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `educations_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `educations` (`id`, `title`, `slug`, `badge`, `summary`, `content`, `author_id`, `created_at`, `updated_at`) VALUES
(1, 'Waspada File APK Berkedok Undangan Nikah & Resi Kurir', 'waspada-file-apk-berbahaya', 'Peringatan Tinggi', 'Jangan pernah menginstal file berekstensi .apk yang dikirim melalui WhatsApp dari nomor tidak dikenal.', 'Modus penipuan berbasis malware Android (.apk) terus meningkat. Pelaku menyamar sebagai kurir ekspedisi, petugas bank, atau kerabat yang mengirim undangan pernikahan.

Langkah Pencegahan:
1. Periksa ekstensi file sebelum mengunduh. File foto asli berakhiran .jpg atau .png, bukan .apk.
2. Nonaktifkan izin "Install Unknown Apps" di pengaturan ponsel Anda.
3. Jika terlanjur menginstal, segera matikan koneksi internet (Mode Pesawat), ganti seluruh PIN/Password m-Banking dari perangkat lain, dan reset pabrik ponsel Anda.', 1, NOW(), NOW()),
(2, 'Cara Cek Kredibilitas Rekening Sebelum Transfer Belanja Online', 'cara-cek-rekening-sebelum-transfer', 'Panduan Praktis', 'Selalu verifikasi nomor rekening tujuan dan gunakan rekening bersama resmi saat bertransaksi dengan penjual baru.', 'Sebelum mentransfer dana ke penjual di media sosial:
1. Masukkan nomor rekening atau nomor telepon penjual di kolom Cek Rekening WaspadaID.
2. Perhatikan kesesuaian nama pemilik rekening dengan identitas toko.
3. Hindari penjual yang mendesak transfer cepat dengan alasan stok terbatas atau promo kilat.', 2, NOW(), NOW()),
(3, 'Ciri-Ciri Investasi Bodong Titip Dana di Telegram', 'ciri-investasi-bodong-telegram', 'Edukasi Finansial', 'Kenali pola penipuan skema ponzi yang menjanjikan keuntungan pasti dalam hitungan jam.', 'Tidak ada instrumen investasi legal yang mampu memberikan keuntungan tetap 20%-50% dalam hitungan jam tanpa risiko. Jika Anda dimasukkan ke grup Telegram berisi testimoni pencairan dana palsu, segera keluar dan laporkan nomor rekening penampung ke sistem ini.', 1, NOW(), NOW());

SET FOREIGN_KEY_CHECKS=1;
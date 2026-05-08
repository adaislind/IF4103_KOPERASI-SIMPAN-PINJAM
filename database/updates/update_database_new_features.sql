-- ============================================
-- UPDATE DATABASE UNTUK FITUR BARU
-- Aplikasi Koperasi Simpan Pinjam (KSP)
-- ============================================

-- 1. Buat tabel activity_logs untuk audit trail
CREATE TABLE IF NOT EXISTS `activity_logs` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_type` varchar(20) NOT NULL,
  `user_id` varchar(50) NOT NULL,
  `action` varchar(255) NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `details` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_user_type_user_id` (`user_type`, `user_id`),
  KEY `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Tambah kolom baru di tabel anggota
ALTER TABLE `anggota` 
ADD COLUMN `noHP` varchar(20) DEFAULT NULL AFTER `agama`,
ADD COLUMN `email` varchar(100) DEFAULT NULL AFTER `noHP`,
ADD COLUMN `fotoKTP` varchar(255) DEFAULT NULL AFTER `email`,
ADD COLUMN `status` enum('pending','active','suspended','closed') DEFAULT 'active' AFTER `fotoKTP`;

-- 3. Tambah kolom baru di tabel akun
ALTER TABLE `akun`
ADD COLUMN `status` enum('active','suspended','closed') DEFAULT 'active' AFTER `password`,
ADD COLUMN `lastLoginAt` datetime DEFAULT NULL AFTER `status`;

-- 4. Perbaiki panjang password di tabel pengurus
ALTER TABLE `pengurus`
MODIFY COLUMN `password` varchar(255) DEFAULT NULL;

-- 5. Tambah indexes untuk performa
CREATE INDEX IF NOT EXISTS `idx_transaksi_idAnggota` ON `transaksi`(`idAnggota`);
CREATE INDEX IF NOT EXISTS `idx_transaksi_idTujuan` ON `transaksi`(`idTujuan`);
CREATE INDEX IF NOT EXISTS `idx_akun_username` ON `akun`(`username`);
CREATE INDEX IF NOT EXISTS `idx_pengurus_username` ON `pengurus`(`username`);
CREATE INDEX IF NOT EXISTS `idx_anggota_status` ON `anggota`(`status`);

-- 6. Update password pengurus ke bcrypt hash (password default: admin123)
-- Hash ini adalah bcrypt dari 'admin123'
UPDATE `pengurus` SET `password` = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi' WHERE `username` = 'admin';

-- 7. Buat tabel loan_schedules untuk jadwal angsuran
CREATE TABLE IF NOT EXISTS `loan_schedules` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `noTransaksi` varchar(20) NOT NULL,
  `installment_number` int(11) NOT NULL,
  `due_date` date NOT NULL,
  `principal_amount` decimal(15,2) NOT NULL DEFAULT 0,
  `interest_amount` decimal(15,2) NOT NULL DEFAULT 0,
  `total_amount` decimal(15,2) NOT NULL DEFAULT 0,
  `paid_amount` decimal(15,2) NOT NULL DEFAULT 0,
  `status` enum('pending','paid','overdue') DEFAULT 'pending',
  `paid_at` datetime DEFAULT NULL,
  `late_fee` decimal(15,2) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_noTransaksi` (`noTransaksi`),
  KEY `idx_due_date` (`due_date`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 8. Buat tabel notifications untuk notifikasi
CREATE TABLE IF NOT EXISTS `notifications` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_type` varchar(20) NOT NULL,
  `user_id` varchar(50) NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `type` varchar(50) DEFAULT 'info',
  `is_read` tinyint(1) DEFAULT 0,
  `read_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_user` (`user_type`, `user_id`),
  KEY `idx_is_read` (`is_read`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 9. Buat tabel loan_products untuk produk pinjaman
CREATE TABLE IF NOT EXISTS `loan_products` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `interest_rate` decimal(5,2) NOT NULL DEFAULT 0,
  `min_amount` decimal(15,2) NOT NULL DEFAULT 0,
  `max_amount` decimal(15,2) NOT NULL DEFAULT 0,
  `min_tenor` int(11) NOT NULL DEFAULT 1,
  `max_tenor` int(11) NOT NULL DEFAULT 12,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default loan products
INSERT INTO `loan_products` (`name`, `description`, `interest_rate`, `min_amount`, `max_amount`, `min_tenor`, `max_tenor`, `is_active`) VALUES
('Pinjaman Konsumtif', 'Pinjaman untuk kebutuhan konsumtif dengan tenor pendek', 2.00, 100000, 5000000, 1, 6, 1),
('Pinjaman Produktif', 'Pinjaman untuk modal usaha dengan bunga lebih rendah', 1.50, 500000, 50000000, 3, 24, 1),
('Pinjaman Darurat', 'Pinjaman cepat untuk kebutuhan darurat', 2.50, 100000, 2000000, 1, 3, 1);

-- 10. Buat tabel savings_products untuk produk simpanan
CREATE TABLE IF NOT EXISTS `savings_products` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `type` enum('wajib','sukarela','berjangka') NOT NULL,
  `min_balance` decimal(15,2) NOT NULL DEFAULT 0,
  `interest_rate` decimal(5,2) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default savings products
INSERT INTO `savings_products` (`name`, `description`, `type`, `min_balance`, `interest_rate`, `is_active`) VALUES
('Simpanan Wajib', 'Simpanan wajib bulanan untuk anggota', 'wajib', 50000, 0, 1),
('Simpanan Sukarela', 'Simpanan sukarela tanpa batasan', 'sukarela', 10000, 0.5, 1),
('Simpanan Berjangka', 'Deposito berjangka dengan bunga menarik', 'berjangka', 1000000, 3.0, 1);

-- 11. Buat tabel configurations untuk pengaturan aplikasi
CREATE TABLE IF NOT EXISTS `configurations` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `key_name` varchar(100) NOT NULL UNIQUE,
  `value` text DEFAULT NULL,
  `type` varchar(20) DEFAULT 'string',
  `description` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default configurations
INSERT INTO `configurations` (`key_name`, `value`, `type`, `description`) VALUES
('minimum_saldo', '50000', 'decimal', 'Saldo minimum mengendap'),
('daily_transaction_limit', '5000000', 'decimal', 'Limit transaksi harian'),
('loan_approval_threshold', '10000000', 'decimal', 'Pinjaman di atas nominal ini butuh approval'),
('late_fee_percentage', '2', 'decimal', 'Denda keterlambatan (%)'),
('session_timeout', '15', 'integer', 'Timeout sesi dalam menit');

-- 12. Buat tabel guarantors untuk penjamin pinjaman
CREATE TABLE IF NOT EXISTS `guarantors` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `loan_transaction_no` varchar(20) NOT NULL,
  `member_nik` varchar(16) NOT NULL,
  `guarantee_amount` decimal(15,2) NOT NULL DEFAULT 0,
  `status` enum('active','released') DEFAULT 'active',
  `released_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_loan_transaction` (`loan_transaction_no`),
  KEY `idx_member_nik` (`member_nik`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 13. Buat tabel collaterals untuk agunan pinjaman
CREATE TABLE IF NOT EXISTS `collaterals` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `loan_transaction_no` varchar(20) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `estimated_value` decimal(15,2) NOT NULL DEFAULT 0,
  `document_path` varchar(255) DEFAULT NULL,
  `status` enum('pending','approved','rejected','released') DEFAULT 'pending',
  `released_at` datetime DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_loan_transaction` (`loan_transaction_no`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- SELESAI - Database siap untuk fitur baru
-- ============================================

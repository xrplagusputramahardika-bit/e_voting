-- =========================================================
-- UPGRADE DATABASE E-VOTING SEKOLAH v2.0
-- Kompatibel dengan MariaDB 10.4+ (XAMPP)
-- Aman dijalankan pada database `evoting_db` yang sudah ada
-- =========================================================

USE `evoting_db`;

-- 1. Upgrade tabel `admins`
ALTER TABLE `admins`
  ADD COLUMN IF NOT EXISTS `nama_lengkap` varchar(100) NOT NULL DEFAULT 'Administrator' AFTER `username`,
  ADD COLUMN IF NOT EXISTS `role` enum('superadmin','panitia') NOT NULL DEFAULT 'superadmin' AFTER `nama_lengkap`,
  ADD COLUMN IF NOT EXISTS `last_login` datetime DEFAULT NULL AFTER `role`,
  ADD COLUMN IF NOT EXISTS `created_at` datetime NOT NULL DEFAULT current_timestamp() AFTER `last_login`;

-- 2. Upgrade tabel `settings`
ALTER TABLE `settings`
  ADD COLUMN IF NOT EXISTS `nama_pemilihan` varchar(150) NOT NULL DEFAULT 'Pemilihan Ketua & Wakil Ketua OSIS' AFTER `id`,
  ADD COLUMN IF NOT EXISTS `subjudul` varchar(200) NOT NULL DEFAULT 'Sistem Pemilihan Umum Sekolah Berbasis Web & RFID' AFTER `nama_pemilihan`,
  ADD COLUMN IF NOT EXISTS `tahun_ajaran` varchar(20) NOT NULL DEFAULT '2026/2027' AFTER `subjudul`,
  ADD COLUMN IF NOT EXISTS `waktu_mulai` datetime DEFAULT NULL AFTER `status_pemilihan`,
  ADD COLUMN IF NOT EXISTS `waktu_selesai` datetime DEFAULT NULL AFTER `waktu_mulai`,
  ADD COLUMN IF NOT EXISTS `tampilkan_live_count` tinyint(1) NOT NULL DEFAULT 0 AFTER `waktu_selesai`,
  ADD COLUMN IF NOT EXISTS `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp() AFTER `tampilkan_live_count`;

-- 3. Upgrade tabel `candidates`
ALTER TABLE `candidates`
  ADD COLUMN IF NOT EXISTS `wakil_nama` varchar(100) DEFAULT NULL AFTER `kelas`,
  ADD COLUMN IF NOT EXISTS `wakil_kelas` varchar(30) DEFAULT NULL AFTER `wakil_nama`,
  ADD COLUMN IF NOT EXISTS `slogan` varchar(200) DEFAULT NULL AFTER `foto`,
  ADD COLUMN IF NOT EXISTS `program_unggulan` text DEFAULT NULL AFTER `misi`,
  ADD COLUMN IF NOT EXISTS `warna_tema` varchar(20) NOT NULL DEFAULT '#2563eb' AFTER `program_unggulan`,
  ADD COLUMN IF NOT EXISTS `created_at` datetime NOT NULL DEFAULT current_timestamp() AFTER `warna_tema`;

-- 4. Upgrade tabel `voters`
ALTER TABLE `voters`
  ADD COLUMN IF NOT EXISTS `nis` varchar(30) DEFAULT NULL AFTER `id`,
  ADD COLUMN IF NOT EXISTS `jenis_kelamin` enum('L','P') DEFAULT NULL AFTER `kelas`,
  ADD COLUMN IF NOT EXISTS `waktu_memilih` datetime DEFAULT NULL AFTER `status_memilih`,
  ADD COLUMN IF NOT EXISTS `metode_login` enum('token','rfid') DEFAULT NULL AFTER `waktu_memilih`,
  ADD COLUMN IF NOT EXISTS `created_at` datetime NOT NULL DEFAULT current_timestamp() AFTER `metode_login`;

-- 5. Upgrade tabel `votes`
ALTER TABLE `votes`
  ADD COLUMN IF NOT EXISTS `metode` enum('token','rfid') NOT NULL DEFAULT 'token' AFTER `candidate_id`,
  ADD COLUMN IF NOT EXISTS `ip_address` varchar(45) DEFAULT NULL AFTER `metode`;

-- 6. Tabel baru `activity_logs` untuk audit trail real-time
CREATE TABLE IF NOT EXISTS `activity_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `actor_type` enum('admin','voter','system') NOT NULL DEFAULT 'system',
  `actor_name` varchar(100) NOT NULL,
  `action` varchar(100) NOT NULL,
  `details` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

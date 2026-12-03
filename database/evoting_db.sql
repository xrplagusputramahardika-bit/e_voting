-- phpMyAdmin SQL Dump
-- E-Voting Sekolah v2.0 (Modern Schema)
-- Database: `evoting_db`

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

CREATE DATABASE IF NOT EXISTS `evoting_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `evoting_db`;

-- --------------------------------------------------------
-- Struktur tabel `admins`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `admins` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL DEFAULT 'Administrator',
  `role` enum('superadmin','panitia') NOT NULL DEFAULT 'superadmin',
  `last_login` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT IGNORE INTO `admins` (`id`, `username`, `nama_lengkap`, `role`, `password`) VALUES
(1, 'admin', 'Ketua Panitia OSIS', 'superadmin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- --------------------------------------------------------
-- Struktur tabel `candidates`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `candidates` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nomor_urut` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `kelas` varchar(30) NOT NULL,
  `wakil_nama` varchar(100) DEFAULT NULL,
  `wakil_kelas` varchar(30) DEFAULT NULL,
  `foto` varchar(255) NOT NULL,
  `slogan` varchar(200) DEFAULT NULL,
  `visi` text NOT NULL,
  `misi` text NOT NULL,
  `program_unggulan` text DEFAULT NULL,
  `warna_tema` varchar(20) NOT NULL DEFAULT '#2563eb',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `nomor_urut` (`nomor_urut`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Struktur tabel `settings`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_pemilihan` varchar(150) NOT NULL DEFAULT 'Pemilihan Ketua & Wakil Ketua OSIS',
  `subjudul` varchar(200) NOT NULL DEFAULT 'Sistem Pemilihan Umum Sekolah Berbasis Web & RFID',
  `tahun_ajaran` varchar(20) NOT NULL DEFAULT '2026/2027',
  `status_pemilihan` enum('dibuka','ditutup') NOT NULL DEFAULT 'ditutup',
  `waktu_mulai` datetime DEFAULT NULL,
  `waktu_selesai` datetime DEFAULT NULL,
  `tampilkan_live_count` tinyint(1) NOT NULL DEFAULT 0,
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT IGNORE INTO `settings` (`id`, `nama_pemilihan`, `subjudul`, `tahun_ajaran`, `status_pemilihan`) VALUES
(1, 'Pemilihan Ketua & Wakil Ketua OSIS', 'Sistem Pemilihan Umum Sekolah Berbasis Web & RFID', '2026/2027', 'dibuka');

-- --------------------------------------------------------
-- Struktur tabel `voters`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `voters` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nis` varchar(30) DEFAULT NULL,
  `nama` varchar(100) NOT NULL,
  `kelas` varchar(30) NOT NULL,
  `jenis_kelamin` enum('L','P') DEFAULT NULL,
  `token` varchar(50) NOT NULL,
  `rfid_uid` varchar(100) DEFAULT NULL,
  `status_memilih` tinyint(1) NOT NULL DEFAULT 0,
  `waktu_memilih` datetime DEFAULT NULL,
  `metode_login` enum('token','rfid') DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `token` (`token`),
  UNIQUE KEY `rfid_uid` (`rfid_uid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT IGNORE INTO `voters` (`id`, `nis`, `nama`, `kelas`, `jenis_kelamin`, `token`, `rfid_uid`, `status_memilih`) VALUES
(1, '2024001', 'Ahmad', 'XII RPL 1', 'L', 'EV001A', 'A1B2C3D4', 0),
(2, '2024002', 'Budi', 'XII RPL 1', 'L', 'EV002B', 'B2C3D4E5', 0),
(3, '2024003', 'Citra', 'XII RPL 1', 'P', 'EV003C', 'C3D4E5F6', 0);

-- --------------------------------------------------------
-- Struktur tabel `votes`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `votes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `voter_id` int(11) NOT NULL,
  `candidate_id` int(11) NOT NULL,
  `metode` enum('token','rfid') NOT NULL DEFAULT 'token',
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `voter_id` (`voter_id`),
  KEY `fk_candidate` (`candidate_id`),
  CONSTRAINT `fk_candidate` FOREIGN KEY (`candidate_id`) REFERENCES `candidates` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_voter` FOREIGN KEY (`voter_id`) REFERENCES `voters` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Struktur tabel `activity_logs`
-- --------------------------------------------------------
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

COMMIT;

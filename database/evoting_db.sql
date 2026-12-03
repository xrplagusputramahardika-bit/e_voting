-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 03 Des 2026 pada 05.14
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `evoting_db`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` int(11) NOT NULL,
  `actor_type` enum('admin','voter','system') NOT NULL DEFAULT 'system',
  `actor_name` varchar(100) NOT NULL,
  `action` varchar(100) NOT NULL,
  `details` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `actor_type`, `actor_name`, `action`, `details`, `created_at`) VALUES
(1, 'admin', 'admin', 'Ubah Status Pemilihan', 'DITUTUP', '2026-12-03 08:35:21'),
(2, 'admin', 'admin', 'Tambah Pemilih', 'Agus Putra Mahardika (XII RPL 1)', '2026-12-03 08:42:01'),
(3, 'admin', 'admin', 'Registrasi RFID', 'Agus Putra Mahardika -> 0009331464', '2026-12-03 08:42:14'),
(4, 'admin', 'admin', 'Ubah Status Pemilihan', 'DIBUKA', '2026-12-03 08:42:43'),
(5, 'admin', 'admin', 'Login Admin', 'Masuk ke panel administrator', '2026-12-03 08:43:26'),
(6, 'admin', 'admin', 'Login Admin', 'Masuk ke panel administrator', '2026-12-03 08:48:11'),
(7, 'admin', 'admin', 'Tambah Kandidat', 'No. Urut 1 - Susanto', '2026-12-03 08:52:14'),
(8, 'admin', 'admin', 'Update Pengaturan', 'Pemilihan Ketua & Wakil Ketua OSIS', '2026-12-03 08:52:41'),
(9, 'admin', 'admin', 'Tambah Kandidat', 'No. Urut 2 - Aksa', '2026-12-03 08:55:49'),
(10, 'voter', 'Agus Putra Mahardika', 'Suara Masuk', 'Pemilih menggunakan hak pilih via TOKEN', '2026-12-03 08:56:21'),
(11, 'voter', 'Budi', 'Suara Masuk', 'Pemilih menggunakan hak pilih via TOKEN', '2026-12-03 08:58:47'),
(12, 'voter', 'Citra', 'Suara Masuk', 'Pemilih menggunakan hak pilih via TOKEN', '2026-12-03 08:59:13'),
(13, 'admin', 'admin', 'Login Admin', 'Masuk ke panel administrator', '2026-12-03 09:10:29'),
(14, 'admin', 'admin', 'Edit Kandidat', 'No. Urut 1 - Susanto', '2026-12-03 09:10:56'),
(15, 'admin', 'admin', 'Login Admin', 'Masuk ke panel administrator', '2026-12-03 09:13:48'),
(16, 'admin', 'admin', 'Reset Suara', 'Semua suara & status pemilih direset ke 0', '2026-12-03 09:22:19'),
(17, 'admin', 'admin', 'Update Pengaturan', 'Pemilihan Ketua & Wakil Ketua OSIS', '2026-12-03 09:22:38'),
(18, 'admin', 'admin', 'Hapus Kandidat', 'Susanto', '2026-12-03 09:22:45'),
(19, 'admin', 'admin', 'Hapus Kandidat', 'Aksa', '2026-12-03 09:22:48'),
(20, 'admin', 'admin', 'Tambah Kandidat', 'No. Urut 1 - Mirza Abdullah', '2026-12-03 09:26:04'),
(21, 'admin', 'admin', 'Tambah Kandidat', 'No. Urut 2 - Novi Nur Malla', '2026-12-03 09:33:38'),
(22, 'admin', 'admin', 'Edit Kandidat', 'No. Urut 3 - Novi Nur Malla', '2026-12-03 09:40:02'),
(23, 'admin', 'admin', 'Tambah Kandidat', 'No. Urut 2 - Mohammad Alvaro R.', '2026-12-03 09:40:40'),
(24, 'admin', 'admin', 'Tambah Pemilih', 'Ahmad Nur Adzan Adiyaksa Ali (XII TBSM 1)', '2026-12-03 10:14:07'),
(25, 'voter', 'Ahmad Nur Adzan Adiyaksa Ali', 'Suara Masuk', 'Pemilih menggunakan hak pilih via TOKEN', '2026-12-03 10:17:13'),
(26, 'voter', 'Agus Putra Mahardika', 'Suara Masuk', 'Pemilih menggunakan hak pilih via TOKEN', '2026-12-03 10:17:29'),
(27, 'admin', 'admin', 'Login Admin', 'Masuk ke panel administrator', '2026-12-03 10:17:47'),
(28, 'voter', 'Citra', 'Suara Masuk', 'Pemilih menggunakan hak pilih via TOKEN', '2026-12-03 10:18:29'),
(29, 'voter', 'Budi', 'Suara Masuk', 'Pemilih menggunakan hak pilih via TOKEN', '2026-12-03 10:18:44'),
(30, 'voter', 'Ahmad', 'Suara Masuk', 'Pemilih menggunakan hak pilih via TOKEN', '2026-12-03 10:18:56'),
(31, 'admin', 'admin', 'Reset Suara', 'Semua suara & status pemilih direset ke 0', '2026-12-03 10:19:55'),
(32, 'admin', 'admin', 'Edit Kandidat', 'No. Urut 2 - Mohammad Alvaro R.', '2026-12-03 10:21:04'),
(33, 'admin', 'admin', 'Edit Kandidat', 'No. Urut 1 - Mirza Abdullah', '2026-12-03 10:28:01'),
(34, 'admin', 'admin', 'Edit Kandidat', 'No. Urut 1 - Mirza Abdullah', '2026-12-03 10:29:23'),
(35, 'voter', 'Agus Putra Mahardika', 'Suara Masuk', 'Pemilih menggunakan hak pilih via TOKEN', '2026-12-03 11:04:11'),
(36, 'admin', 'admin', 'Login Admin', 'Masuk ke panel administrator', '2026-12-03 11:04:35'),
(37, 'admin', 'admin', 'Edit Kandidat', 'No. Urut 2 - Mohammad Alvaro R.', '2026-12-03 11:05:08'),
(38, 'admin', 'admin', 'Edit Kandidat', 'No. Urut 3 - Novi Nur Malla', '2026-12-03 11:05:17'),
(39, 'admin', 'admin', 'Ubah Status Pemilihan', 'DITUTUP', '2026-12-03 11:05:41'),
(40, 'admin', 'admin', 'Login Admin', 'Masuk ke panel administrator', '2026-12-03 11:06:10');

-- --------------------------------------------------------

--
-- Struktur dari tabel `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL DEFAULT 'Administrator',
  `role` enum('superadmin','panitia') NOT NULL DEFAULT 'superadmin',
  `last_login` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `admins`
--

INSERT INTO `admins` (`id`, `username`, `nama_lengkap`, `role`, `last_login`, `created_at`, `password`) VALUES
(1, 'admin', 'Administrator', 'superadmin', '2026-12-03 11:06:10', '2026-12-03 08:34:11', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- --------------------------------------------------------

--
-- Struktur dari tabel `candidates`
--

CREATE TABLE `candidates` (
  `id` int(11) NOT NULL,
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
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `candidates`
--

INSERT INTO `candidates` (`id`, `nomor_urut`, `nama`, `kelas`, `wakil_nama`, `wakil_kelas`, `foto`, `slogan`, `visi`, `misi`, `program_unggulan`, `warna_tema`, `created_at`) VALUES
(3, 1, 'Mirza Abdullah', 'XII RPL 1', 'Dimas Lintangf Pratama', 'X TKJ 3', '1796268563_611.jpg', 'pilih nommor 1', 'Menjadikan Siswa-siswi Smk Negeri 16 Samarinda Yang Aktif, Kreatif, Bertanggung Jawab, Serta Menciptakan Lingkungan Yang Nyaman Dan Aman Bagi Seluruh Siswa Dan Siswi.', 'Menjalankan Kegiatan Yang Mendorong Kreatif, Skill Dan Keilmuan Siswa Siswi Smk Negeri 16 Samarinda\r\n\r\nMengadakan Even Yg Bertujuan Untuk Menjadi Wadah Ide Siswa/siswi Smk Negeri 16 Samarinda\r\n\r\nMenciptakan Lingkungan Yang Ramah Dan Terbuka, Di Mana Setiap Siswa Merasa Dihargai Dan Didengar.', 'SMK 16 Creative & Skill Hub (Pelatihan Minat & Bakat)\r\n\r\nTujuan: Mendukung misi pertama dalam meningkatkan skill dan keilmuan.\r\n\r\nBentuk Kegiatan: Mengadakan workshop rutin atau kelas berbagi (sharing session) antar-siswa maupun mengundang alumni/praktisi (seperti desain grafis, public speaking, kewirausahaan, atau keterampilan digital sesuai jurusan).\r\n\r\nPanggung Ekspresi & Festival Inovasi Siswa (PEXIS)\r\n\r\nTujuan: Mendukung misi kedua sebagai wadah ide dan kreativitas siswa.\r\n\r\nBentuk Kegiatan: Menggelar pentas seni, pameran karya jurusan, atau lomba inovasi antarkelas setiap akhir semester untuk menyalurkan bakat terpendam dan ide segar dari siswa-siswi.\r\n\r\nSuara Siswa (Kotak Aspirasi Digital & Forum Terbuka)\r\n\r\nTujuan: Mendukung misi ketiga untuk menciptakan lingkungan yang ramah, terbuka, dan saling menghargai.\r\n\r\nBentuk Kegiatan: Menyediakan kanal pengaduan atau saran berbasis QR Code/formulir online yang terjamin kerahasiaannya, serta mengadakan forum diskusi santai berkala antara pengurus OSIS, perwakilan kelas, dan pihak sekolah.\r\n\r\nSahabat Sekolah (Gerakan Anti-Perundungan & Peduli Lingkungan)\r\n\r\nTujuan: Mewujudkan visi lingkungan sekolah yang aman dan nyaman.\r\n\r\nBentuk Kegiatan: Membentuk tim duta siswa yang mengampanyekan stop bullying (anti-perundungan), menjaga kebersihan area sekolah secara kolaboratif, dan menciptakan budaya saling menyapa yang positif.', '#0f58f5', '2026-12-03 09:26:04'),
(4, 3, 'Novi Nur Malla', 'XII TBSM 1', 'Naufal Rafil', 'X TKJ 3', 'e7ac2828fe3d740d6df322383db57bd7.jpg', 'Wadah Aspirasi, Ruang Inovasi, Sekolah Aman dan Peduli.', 'Terwujudnya osis yang semakin berkualitas dan berkarakter, sehingga dapat menjadi inspirasi dan acuan bagi siswa/i dalam menyalurkan potensi. Selain itu menanamkan nilai keimanan, etika, dan akhlak mulia dengan berlandaskan Pancasila.', 'Mengutamakan nilai religius dalam segala aspek berdasarkan ketuhanan yang maha esa.\r\n\r\nMenjadikan organisasi osis sebagai wadah inspirasi dan aspirasi warga SMA Negeri 1 Tengaran.\r\n\r\nMeneruskan dan mengembangkan program kerja OSIS, dan melaksanakan kegiatan yang sesuai program sekolah.\r\n\r\nMeningkatkan kreativitas dan potensi siswa/i melalui setiap kegiatan yang diadakan di sekolah.', 'SMANTA Religi & Berkarakter\r\n\r\nTujuan: Mendukung misi pertama untuk menanamkan nilai religius, etika, dan akhlak mulia berlandaskan Pancasila.\r\n\r\nBentuk Kegiatan: Mengadakan kajian keagamaan rutin, peringatan hari besar keagamaan yang inklusif, serta gerakan pembiasaan budaya senyum, salam, sapa (3S) dan kedisiplinan di lingkungan sekolah.\r\n\r\nRuang Aspirasi Warga SMANTA (RAS)\r\n\r\nTujuan: Mendukung misi kedua sebagai wadah inspirasi dan aspirasi bagi seluruh siswa maupun warga sekolah.\r\n\r\nBentuk Kegiatan: Menyediakan kotak aspirasi fisik dan digital (tautan/QR Code) serta mengadakan forum dialog terbuka berkala untuk menampung ide, saran, dan masukan demi kemajuan sekolah.\r\n\r\nAkselerasi & Sinergi Proker (ASP)\r\n\r\nTujuan: Mendukung misi ketiga untuk meneruskan dan mengembangkan program kerja OSIS secara berkelanjutan.\r\n\r\nBentuk Kegiatan: Mengevaluasi program kerja periode sebelumnya, menyempurnakan konsep acara tahunan sekolah agar lebih relevan, dan memperkuat kolaborasi antara OSIS, MPK, serta ekstrakurikuler.\r\n\r\nSMANTA Creative & Talent Fest\r\n\r\nTujuan: Mendukung misi keempat untuk meningkatkan kreativitas dan menyalurkan potensi siswa-siswi.\r\n\r\nBentuk Kegiatan: Menggelar ajang unjuk bakat, lomba kreativitas antarkelas, pameran karya seni/akademik, serta pelatihan keterampilan (workshop) sesuai minat siswa.\r\n\r\nGerakan Duta Teladan OSIS\r\n\r\nTujuan: Mendukung misi kelima untuk menjadikan pengurus OSIS sebagai teladan yang baik bagi seluruh warga SMA Negeri 1 Tengaran.\r\n\r\nBentuk Kegiatan: Menerapkan standar kedisiplinan internal pengurus OSIS dan menginisiasi gerakan peduli kebersihan serta ketertiban lingkungan sekolah secara langsung sebagai contoh nyata bagi siswa lain.', '#ff0000', '2026-12-03 09:33:38'),
(6, 2, 'Mohammad Alvaro R.', 'XII TAB 1', 'Putri hawa Shantika', 'X TSM 3', 'bb87d83933c93e0492d6f7aa8ac2a3e4.jpg', 'Perubahan adalah Harapan, Nomor 2 Jadi Pilihan!', 'Mewujudkan lingkungan sekolah yang inklusif, berinovasi, dan berdaya saing tinggi untuk menciptakan generasi muda yang berkualitas, berintegritas, dan berkontribusi positif bagi masyarakat, serta mewujudkan siswa-siswi yang berlandaskan nilai-nilai Pancasila.', 'Mengadvokasikan kebutuhan dan aspirasi siswa kepada pihak sekolah dan stakeholder terkait untuk menciptakan kesejahteraan dan kualitas pendidikan.\r\nMengadakan pelatihan untuk meningkatkan nilai-nilai Pancasila.\r\nMemantapkan kepedulian, kemandirian untuk mencegah dan membersihkan pencemaran lingkungan.', 'Penguatan Karakter & Kerohanian SiswaTujuan: Mendukung misi penanaman nilai-nilai Pancasila dan pembentukan karakter berintegritas.   Bentuk Kegiatan: Mengadakan kegiatan keagamaan rutin, pelatihan kepemimpinan dasar berlandaskan nilai Pancasila, serta pembiasaan sikap disiplin dan toleransi antar-siswa.Ekspansi Klub Minat & Bakat (Eksplorasi Potensi)Tujuan: Mewujudkan lingkungan sekolah yang berinovasi dan berdaya saing tinggi.Bentuk Kegiatan: Mendata minat siswa untuk membentuk komunitas atau klub baru yang belum tersedia di sekolah (seperti klub sains, literasi digital, seni kreatif, atau olahraga baru) sebagai wadah pengembangan prestasi.Gerakan Sekolah Aman & Peduli Sosial (Anti-Bullying)Tujuan: Menciptakan lingkungan sekolah yang inklusif dan ramah bagi seluruh siswa.Bentuk Kegiatan: Mengadakan kampanye anti-perundungan (anti-bullying) secara berkala, membentuk satgas duta ramah siswa, serta menggalang aksi solidaritas sosial untuk warga sekolah maupun masyarakat sekitar.Aksi Hijau & Kemandirian Lingkungan (Eco-School)Tujuan: Mendukung misi ketiga dalam mencegah dan membersihkan pencemaran lingkungan.   Bentuk Kegiatan: Mengadakan gerakan piket kreatif, pemilahan sampah mandiri di setiap kelas, penghijauan area sekolah, serta kampanye pengurangan penggunaan plastik sekali pakai.Forum Aspirasi Siswa & Sekolah (FASS)Tujuan: Mendukung misi pertama untuk mengadvokasikan kebutuhan dan aspirasi siswa kepada pihak sekolah.   Bentuk Kegiatan: Menyediakan kanal penyampaian aspirasi siswa dan mengadakan pertemuan rutin antara perwakilan kelas, pengurus OSIS, dan pihak sekolah guna meningkatkan kualitas fasilitas serta kegiatan belajar.', '#06f92f', '2026-12-03 09:40:40');

-- --------------------------------------------------------

--
-- Struktur dari tabel `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `nama_pemilihan` varchar(150) NOT NULL DEFAULT 'Pemilihan Ketua & Wakil Ketua OSIS',
  `subjudul` varchar(200) NOT NULL DEFAULT 'Sistem Pemilihan Umum Sekolah Berbasis Web & RFID',
  `tahun_ajaran` varchar(20) NOT NULL DEFAULT '2026/2027',
  `status_pemilihan` enum('dibuka','ditutup') NOT NULL DEFAULT 'ditutup',
  `waktu_mulai` datetime DEFAULT NULL,
  `waktu_selesai` datetime DEFAULT NULL,
  `tampilkan_live_count` tinyint(1) NOT NULL DEFAULT 0,
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `settings`
--

INSERT INTO `settings` (`id`, `nama_pemilihan`, `subjudul`, `tahun_ajaran`, `status_pemilihan`, `waktu_mulai`, `waktu_selesai`, `tampilkan_live_count`, `updated_at`) VALUES
(1, 'Pemilihan Ketua & Wakil Ketua OSIS', 'Sistem Pemilihan Umum Sekolah Berbasis Web & RFID', '2026/2027', 'ditutup', '2026-12-03 09:22:00', '2026-12-04 09:22:00', 1, '2026-12-03 11:05:41');

-- --------------------------------------------------------

--
-- Struktur dari tabel `voters`
--

CREATE TABLE `voters` (
  `id` int(11) NOT NULL,
  `nis` varchar(30) DEFAULT NULL,
  `nama` varchar(100) NOT NULL,
  `kelas` varchar(30) NOT NULL,
  `jenis_kelamin` enum('L','P') DEFAULT NULL,
  `token` varchar(50) NOT NULL,
  `rfid_uid` varchar(100) DEFAULT NULL,
  `status_memilih` tinyint(1) NOT NULL DEFAULT 0,
  `waktu_memilih` datetime DEFAULT NULL,
  `metode_login` enum('token','rfid') DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `voters`
--

INSERT INTO `voters` (`id`, `nis`, `nama`, `kelas`, `jenis_kelamin`, `token`, `rfid_uid`, `status_memilih`, `waktu_memilih`, `metode_login`, `created_at`) VALUES
(1, NULL, 'Ahmad', 'XII RPL 1', NULL, 'EV001A', 'A1B2C3D4', 0, NULL, NULL, '2026-12-03 08:34:11'),
(2, NULL, 'Budi', 'XII RPL 1', NULL, 'EV002B', 'B2C3D4E5', 0, NULL, NULL, '2026-12-03 08:34:11'),
(3, NULL, 'Citra', 'XII RPL 1', NULL, 'EV003C', 'C3D4E5F6', 0, NULL, NULL, '2026-12-03 08:34:11'),
(4, NULL, 'Agus Putra Mahardika', 'XII RPL 1', 'L', '0009331464', '0009331464', 1, '2026-12-03 11:04:11', 'token', '2026-12-03 08:42:01'),
(5, NULL, 'Ahmad Nur Adzan Adiyaksa Ali', 'XII TBSM 1', NULL, '0009276016', '0009276016', 0, NULL, NULL, '2026-12-03 10:14:07');

-- --------------------------------------------------------

--
-- Struktur dari tabel `votes`
--

CREATE TABLE `votes` (
  `id` int(11) NOT NULL,
  `voter_id` int(11) NOT NULL,
  `candidate_id` int(11) NOT NULL,
  `metode` enum('token','rfid') NOT NULL DEFAULT 'token',
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `votes`
--

INSERT INTO `votes` (`id`, `voter_id`, `candidate_id`, `metode`, `ip_address`, `created_at`) VALUES
(9, 4, 4, 'token', '::1', '2026-12-03 11:04:11');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Indeks untuk tabel `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indeks untuk tabel `candidates`
--
ALTER TABLE `candidates`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nomor_urut` (`nomor_urut`);

--
-- Indeks untuk tabel `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `voters`
--
ALTER TABLE `voters`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `token` (`token`),
  ADD UNIQUE KEY `rfid_uid` (`rfid_uid`);

--
-- Indeks untuk tabel `votes`
--
ALTER TABLE `votes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `voter_id` (`voter_id`),
  ADD KEY `fk_candidate` (`candidate_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT untuk tabel `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `candidates`
--
ALTER TABLE `candidates`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `voters`
--
ALTER TABLE `voters`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `votes`
--
ALTER TABLE `votes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `votes`
--
ALTER TABLE `votes`
  ADD CONSTRAINT `fk_candidate` FOREIGN KEY (`candidate_id`) REFERENCES `candidates` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_voter` FOREIGN KEY (`voter_id`) REFERENCES `voters` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

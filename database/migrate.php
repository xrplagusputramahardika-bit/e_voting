<?php
/**
 * Script Migrasi Otomatis E-Voting Sekolah v2.0
 * Jalankan file ini melalui browser: http://localhost/evoting/database/migrate.php
 * atau via CLI: php database/migrate.php
 */
require __DIR__ . '/../koneksi.php';

$migrations = [
    // admins
    ["admins", "nama_lengkap", "ALTER TABLE admins ADD COLUMN nama_lengkap varchar(100) NOT NULL DEFAULT 'Administrator' AFTER username"],
    ["admins", "role", "ALTER TABLE admins ADD COLUMN role enum('superadmin','panitia') NOT NULL DEFAULT 'superadmin' AFTER nama_lengkap"],
    ["admins", "last_login", "ALTER TABLE admins ADD COLUMN last_login datetime DEFAULT NULL AFTER role"],
    ["admins", "created_at", "ALTER TABLE admins ADD COLUMN created_at datetime NOT NULL DEFAULT current_timestamp() AFTER last_login"],

    // settings
    ["settings", "nama_pemilihan", "ALTER TABLE settings ADD COLUMN nama_pemilihan varchar(150) NOT NULL DEFAULT 'Pemilihan Ketua & Wakil Ketua OSIS' AFTER id"],
    ["settings", "subjudul", "ALTER TABLE settings ADD COLUMN subjudul varchar(200) NOT NULL DEFAULT 'Sistem Pemilihan Umum Sekolah Berbasis Web & RFID' AFTER nama_pemilihan"],
    ["settings", "tahun_ajaran", "ALTER TABLE settings ADD COLUMN tahun_ajaran varchar(20) NOT NULL DEFAULT '2026/2027' AFTER subjudul"],
    ["settings", "waktu_mulai", "ALTER TABLE settings ADD COLUMN waktu_mulai datetime DEFAULT NULL AFTER status_pemilihan"],
    ["settings", "waktu_selesai", "ALTER TABLE settings ADD COLUMN waktu_selesai datetime DEFAULT NULL AFTER waktu_mulai"],
    ["settings", "tampilkan_live_count", "ALTER TABLE settings ADD COLUMN tampilkan_live_count tinyint(1) NOT NULL DEFAULT 0 AFTER waktu_selesai"],
    ["settings", "updated_at", "ALTER TABLE settings ADD COLUMN updated_at datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp() AFTER tampilkan_live_count"],

    // candidates
    ["candidates", "wakil_nama", "ALTER TABLE candidates ADD COLUMN wakil_nama varchar(100) DEFAULT NULL AFTER kelas"],
    ["candidates", "wakil_kelas", "ALTER TABLE candidates ADD COLUMN wakil_kelas varchar(30) DEFAULT NULL AFTER wakil_nama"],
    ["candidates", "slogan", "ALTER TABLE candidates ADD COLUMN slogan varchar(200) DEFAULT NULL AFTER foto"],
    ["candidates", "program_unggulan", "ALTER TABLE candidates ADD COLUMN program_unggulan text DEFAULT NULL AFTER misi"],
    ["candidates", "warna_tema", "ALTER TABLE candidates ADD COLUMN warna_tema varchar(20) NOT NULL DEFAULT '#2563eb' AFTER program_unggulan"],
    ["candidates", "created_at", "ALTER TABLE candidates ADD COLUMN created_at datetime NOT NULL DEFAULT current_timestamp() AFTER warna_tema"],

    // voters
    ["voters", "nis", "ALTER TABLE voters ADD COLUMN nis varchar(30) DEFAULT NULL AFTER id"],
    ["voters", "jenis_kelamin", "ALTER TABLE voters ADD COLUMN jenis_kelamin enum('L','P') DEFAULT NULL AFTER kelas"],
    ["voters", "waktu_memilih", "ALTER TABLE voters ADD COLUMN waktu_memilih datetime DEFAULT NULL AFTER status_memilih"],
    ["voters", "metode_login", "ALTER TABLE voters ADD COLUMN metode_login enum('token','rfid') DEFAULT NULL AFTER waktu_memilih"],
    ["voters", "created_at", "ALTER TABLE voters ADD COLUMN created_at datetime NOT NULL DEFAULT current_timestamp() AFTER metode_login"],

    // votes
    ["votes", "metode", "ALTER TABLE votes ADD COLUMN metode enum('token','rfid') NOT NULL DEFAULT 'token' AFTER candidate_id"],
    ["votes", "ip_address", "ALTER TABLE votes ADD COLUMN ip_address varchar(45) DEFAULT NULL AFTER metode"],
];

$results = [];
foreach ($migrations as [$table, $col, $sql]) {
    $check = $conn->query("SHOW COLUMNS FROM `$table` LIKE '$col'");
    if ($check && $check->num_rows === 0) {
        $conn->query($sql);
        $results[] = "Ditambahkan: $table.$col";
    }
}

$conn->query("CREATE TABLE IF NOT EXISTS `activity_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `actor_type` enum('admin','voter','system') NOT NULL DEFAULT 'system',
  `actor_name` varchar(100) NOT NULL,
  `action` varchar(100) NOT NULL,
  `details` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");

if (php_sapi_name() === 'cli') {
    echo "Migrasi selesai! Perubahan: " . (count($results) ? implode(", ", $results) : "Database sudah versi terbaru.") . "\n";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Migrasi Database v2.0</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center min-vh-100">
<div class="container">
    <div class="card border-0 shadow-sm rounded-4 p-4 mx-auto" style="max-width: 560px;">
        <div class="text-center mb-3">
            <div class="d-inline-flex p-3 rounded-circle bg-success bg-opacity-10 text-success mb-2">
                <i class="bi bi-database-check fs-1"></i>
            </div>
            <h4 class="fw-bold">Migrasi Database v2.0 Berhasil</h4>
            <p class="text-muted small mb-0">Struktur database `evoting_db` telah disesuaikan dengan fitur terbaru.</p>
        </div>
        <div class="bg-light rounded-3 p-3 mb-3 small">
            <?php if (empty($results)): ?>
                <div class="text-success fw-semibold"><i class="bi bi-check-circle me-1"></i> Semua kolom dan tabel sudah mutakhir.</div>
            <?php else: ?>
                <ul class="mb-0 ps-3">
                    <?php foreach ($results as $r): ?>
                        <li><?= htmlspecialchars($r) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
        <div class="d-flex gap-2">
            <a href="../index.php" class="btn btn-primary flex-fill fw-semibold">Halaman Pemilih</a>
            <a href="../login_admin.php" class="btn btn-dark flex-fill fw-semibold">Login Admin</a>
        </div>
    </div>
</div>
</body>
</html>

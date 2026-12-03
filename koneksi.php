<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

date_default_timezone_set('Asia/Jakarta');

$host = "localhost";
$user = "root";
$pass = "";
$db   = "evoting_db";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($host, $user, $pass, $db);
    $conn->set_charset("utf8mb4");
} catch (Exception $e) {
    die("Koneksi database gagal: " . htmlspecialchars($e->getMessage()));
}

/**
 * Ambil pengaturan pemilihan dengan fallback aman.
 */
function get_settings(mysqli $conn): array
{
    $defaults = [
        'id' => 1,
        'nama_pemilihan' => 'Pemilihan Ketua & Wakil Ketua OSIS',
        'subjudul' => 'Sistem Pemilihan Umum Sekolah Berbasis Web & RFID',
        'tahun_ajaran' => '2026/2027',
        'status_pemilihan' => 'ditutup',
        'waktu_mulai' => null,
        'waktu_selesai' => null,
        'tampilkan_live_count' => 0,
    ];

    try {
        $res = $conn->query("SELECT * FROM settings WHERE id = 1 LIMIT 1");
        if ($res && $row = $res->fetch_assoc()) {
            return array_merge($defaults, $row);
        }
    } catch (Exception $e) {
        // Fallback ke default jika tabel belum lengkap
    }
    return $defaults;
}

/**
 * Cek apakah pemilihan sedang dibuka (memperhatikan status & jadwal opsional).
 */
function is_election_open(array $settings): bool
{
    if (($settings['status_pemilihan'] ?? 'ditutup') !== 'dibuka') {
        return false;
    }
    $now = time();
    if (!empty($settings['waktu_mulai']) && strtotime($settings['waktu_mulai']) > $now) {
        return false;
    }
    if (!empty($settings['waktu_selesai']) && strtotime($settings['waktu_selesai']) < $now) {
        return false;
    }
    return true;
}

/**
 * Catat log aktivitas ke tabel activity_logs (aman jika tabel belum dibuat).
 */
function log_activity(mysqli $conn, string $actor_type, string $actor_name, string $action, string $details = ''): void
{
    try {
        $stmt = $conn->prepare("INSERT INTO activity_logs (actor_type, actor_name, action, details) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $actor_type, $actor_name, $action, $details);
        $stmt->execute();
    } catch (Exception $e) {
        // Abaikan jika tabel activity_logs belum dimigrasi
    }
}

/**
 * Cek apakah database sudah menggunakan skema v2.0.
 */
function is_db_v2(mysqli $conn): bool
{
    try {
        $res = $conn->query("SHOW TABLES LIKE 'activity_logs'");
        return $res && $res->num_rows > 0;
    } catch (Exception $e) {
        return false;
    }
}

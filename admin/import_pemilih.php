<?php
require '../koneksi.php';
if (!isset($_SESSION['admin_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: pemilih.php");
    exit;
}

if (empty($_FILES['csv_file']['tmp_name'])) {
    header("Location: pemilih.php?msg=" . urlencode("File CSV tidak ditemukan."));
    exit;
}

$v2 = is_db_v2($conn);
$handle = fopen($_FILES['csv_file']['tmp_name'], 'r');
if (!$handle) {
    header("Location: pemilih.php?msg=" . urlencode("Gagal membaca file CSV."));
    exit;
}

$header = fgetcsv($handle);
$imported = 0;
$skipped = 0;

while (($row = fgetcsv($handle)) !== false) {
    if (count($row) < 2) {
        $skipped++;
        continue;
    }

    // Format: nis, nama, kelas, jenis_kelamin, rfid_uid
    $nis   = trim($row[0] ?? '') ?: null;
    $nama  = trim($row[1] ?? '');
    $kelas = trim($row[2] ?? '');
    $jk    = strtoupper(trim($row[3] ?? ''));
    $jk    = in_array($jk, ['L', 'P'], true) ? $jk : null;
    $uid   = strtoupper(trim($row[4] ?? '')) ?: null;

    if ($nama === '' || $kelas === '') {
        $skipped++;
        continue;
    }

    $token = 'EV' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 4));
    try {
        if ($v2) {
            $stmt = $conn->prepare("INSERT INTO voters (nis, nama, kelas, jenis_kelamin, token, rfid_uid) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssss", $nis, $nama, $kelas, $jk, $token, $uid);
        } else {
            $stmt = $conn->prepare("INSERT INTO voters (nama, kelas, token, rfid_uid) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $nama, $kelas, $token, $uid);
        }
        $stmt->execute();
        $imported++;
    } catch (Exception $e) {
        $skipped++;
    }
}
fclose($handle);

log_activity($conn, 'admin', $_SESSION['admin_user'], 'Import CSV Pemilih', "$imported berhasil, $skipped dilewati");
header("Location: pemilih.php?msg=" . urlencode("Import selesai: $imported pemilih ditambahkan, $skipped dilewati."));
exit;

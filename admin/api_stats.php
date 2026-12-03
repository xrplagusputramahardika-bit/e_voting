<?php
require '../koneksi.php';
header('Content-Type: application/json');

if (!isset($_SESSION['admin_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$total_pemilih  = (int)$conn->query("SELECT COUNT(*) AS jml FROM voters")->fetch_assoc()['jml'];
$sudah_memilih  = (int)$conn->query("SELECT COUNT(*) AS jml FROM voters WHERE status_memilih = 1")->fetch_assoc()['jml'];
$belum_memilih  = $total_pemilih - $sudah_memilih;
$total_suara    = (int)$conn->query("SELECT COUNT(*) AS jml FROM votes")->fetch_assoc()['jml'];
$total_kandidat = (int)$conn->query("SELECT COUNT(*) AS jml FROM candidates")->fetch_assoc()['jml'];
$partisipasi    = $total_pemilih > 0 ? round(($sudah_memilih / $total_pemilih) * 100, 1) : 0;

$kelas_stats = [];
$q_kelas = $conn->query("SELECT kelas, COUNT(*) AS total, SUM(status_memilih = 1) AS sudah FROM voters GROUP BY kelas ORDER BY kelas ASC");
while ($row = $q_kelas->fetch_assoc()) {
    $kelas_stats[] = [
        'kelas' => $row['kelas'],
        'total' => (int)$row['total'],
        'sudah' => (int)$row['sudah'],
    ];
}

echo json_encode([
    'total_pemilih' => $total_pemilih,
    'sudah_memilih' => $sudah_memilih,
    'belum_memilih' => $belum_memilih,
    'total_suara'   => $total_suara,
    'total_kandidat'=> $total_kandidat,
    'partisipasi'   => $partisipasi,
    'kelas_stats'   => $kelas_stats,
    'timestamp'     => date('H:i:s'),
]);

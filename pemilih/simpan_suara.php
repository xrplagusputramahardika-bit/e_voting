<?php
require '../koneksi.php';

if (!isset($_SESSION['voter_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../index.php");
    exit;
}

$voter_id     = (int)$_SESSION['voter_id'];
$voter_nama   = $_SESSION['voter_nama'] ?? 'Pemilih';
$metode       = ($_SESSION['voter_metode'] ?? 'token') === 'rfid' ? 'rfid' : 'token';
$candidate_id = (int)($_POST['candidate_id'] ?? 0);
$ip_address   = $_SERVER['REMOTE_ADDR'] ?? null;

$settings = get_settings($conn);
if (!is_election_open($settings)) {
    session_unset();
    session_destroy();
    header("Location: ../index.php?error=" . urlencode("Gagal! Pemilihan sudah ditutup."));
    exit;
}

$conn->begin_transaction();

try {
    $stmt_cek = $conn->prepare("SELECT status_memilih FROM voters WHERE id = ? FOR UPDATE");
    $stmt_cek->bind_param("i", $voter_id);
    $stmt_cek->execute();
    $voter = $stmt_cek->get_result()->fetch_assoc();

    if (!$voter || (int)$voter['status_memilih'] === 1) {
        throw new Exception("Anda sudah menggunakan hak pilih sebelumnya!");
    }

    $stmt_cand = $conn->prepare("SELECT id FROM candidates WHERE id = ?");
    $stmt_cand->bind_param("i", $candidate_id);
    $stmt_cand->execute();
    if ($stmt_cand->get_result()->num_rows !== 1) {
        throw new Exception("Kandidat tidak valid!");
    }

    if (is_db_v2($conn)) {
        $stmt_vote = $conn->prepare("INSERT INTO votes (voter_id, candidate_id, metode, ip_address) VALUES (?, ?, ?, ?)");
        $stmt_vote->bind_param("iiss", $voter_id, $candidate_id, $metode, $ip_address);
        $stmt_vote->execute();

        $stmt_upd = $conn->prepare("UPDATE voters SET status_memilih = 1, waktu_memilih = NOW(), metode_login = ? WHERE id = ?");
        $stmt_upd->bind_param("si", $metode, $voter_id);
        $stmt_upd->execute();
    } else {
        $stmt_vote = $conn->prepare("INSERT INTO votes (voter_id, candidate_id) VALUES (?, ?)");
        $stmt_vote->bind_param("ii", $voter_id, $candidate_id);
        $stmt_vote->execute();

        $stmt_upd = $conn->prepare("UPDATE voters SET status_memilih = 1 WHERE id = ?");
        $stmt_upd->bind_param("i", $voter_id);
        $stmt_upd->execute();
    }

    $conn->commit();

    log_activity($conn, 'voter', $voter_nama, 'Suara Masuk', 'Pemilih menggunakan hak pilih via ' . strtoupper($metode));

    session_unset();
    session_destroy();

    header("Location: ../index.php?voted=1&success=" . urlencode("Terima kasih! Suara Anda berhasil direkam secara sah."));
    exit;

} catch (Exception $e) {
    $conn->rollback();
    session_unset();
    session_destroy();
    header("Location: ../index.php?error=" . urlencode("Suara ditolak: " . $e->getMessage()));
    exit;
}

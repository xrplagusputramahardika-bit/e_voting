<?php
require 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $settings = get_settings($conn);
    if (!is_election_open($settings)) {
        header("Location: index.php?mode=token&error=" . urlencode("Pemilihan sedang ditutup atau di luar jadwal!"));
        exit;
    }

    $token = strtoupper(trim($_POST['token'] ?? ''));
    if ($token === '') {
        header("Location: index.php?mode=token&error=" . urlencode("Token wajib diisi!"));
        exit;
    }

    $stmt = $conn->prepare("SELECT id, nama, kelas, status_memilih FROM voters WHERE token = ?");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows === 1) {
        $voter = $res->fetch_assoc();
        if ((int)$voter['status_memilih'] === 1) {
            header("Location: index.php?mode=token&error=" . urlencode("Anda sudah menggunakan hak pilih!"));
            exit;
        }
        session_regenerate_id(true);
        $_SESSION['voter_id']     = $voter['id'];
        $_SESSION['voter_nama']   = $voter['nama'];
        $_SESSION['voter_kelas']  = $voter['kelas'];
        $_SESSION['voter_metode'] = 'token';
        header("Location: pemilih/kandidat.php");
        exit;
    } else {
        header("Location: index.php?mode=token&error=" . urlencode("Token tidak terdaftar dalam sistem!"));
        exit;
    }
}
header("Location: index.php");
exit;

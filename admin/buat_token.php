<?php
require '../koneksi.php';
if (!isset($_SESSION['admin_id'])) { header("Location: ../login_admin.php"); exit; }

function generateTokenUnik($conn) {
    do {
        $token = 'EV' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 4));
        $stmt = $conn->prepare("SELECT id FROM voters WHERE token = ?");
        $stmt->bind_param("s", $token);
        $stmt->execute();
        $exists = $stmt->get_result()->num_rows > 0;
    } while ($exists);
    return $token;
}

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $token_baru = generateTokenUnik($conn);
    $stmt = $conn->prepare("UPDATE voters SET token = ? WHERE id = ?");
    $stmt->bind_param("si", $token_baru, $id);
    $stmt->execute();
    header("Location: pemilih.php?msg=" . urlencode("Token baru berhasil dibuat: " . $token_baru));
    exit;
}

header("Location: pemilih.php");
exit;

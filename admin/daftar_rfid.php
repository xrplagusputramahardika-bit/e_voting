<?php
require '../koneksi.php';
if (!isset($_SESSION['admin_id'])) { header("Location: ../login_admin.php"); exit; }

$active = 'pemilih';
$page_title = 'Registrasi Kartu RFID';
$id = (int)($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM voters WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$voter = $stmt->get_result()->fetch_assoc();

if (!$voter) {
    header("Location: pemilih.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $uid = strtoupper(trim($_POST['rfid_uid'] ?? ''));
    $uid = $uid === '' ? null : $uid;

    try {
        $upd = $conn->prepare("UPDATE voters SET rfid_uid = ? WHERE id = ?");
        $upd->bind_param("si", $uid, $id);
        $upd->execute();
        log_activity($conn, 'admin', $_SESSION['admin_user'], 'Registrasi RFID', $voter['nama'] . " -> " . ($uid ?? 'Dihapus'));
        header("Location: pemilih.php?msg=" . urlencode("UID RFID berhasil didaftarkan untuk " . $voter['nama']));
        exit;
    } catch (Exception $e) {
        $error = "UID RFID tersebut sudah terdaftar pada siswa lain!";
    }
}

require '_header.php';
?>

<div class="row justify-content-center py-3">
    <div class="col-md-6 col-lg-5">
        <div class="modern-card p-4 p-md-5">
            <div class="text-center mb-4">
                <div class="d-inline-flex align-items-center justify-content-center bg-success bg-opacity-10 text-success rounded-circle p-3 rfid-pulse mb-3">
                    <i class="bi bi-credit-card-2-front fs-2"></i>
                </div>
                <h4 class="fw-bold mb-1">Daftarkan Kartu RFID</h4>
                <p class="text-muted small mb-0">Tempelkan kartu pelajar pada reader untuk mengisi UID otomatis</p>
            </div>

            <div class="bg-body-secondary rounded-4 p-3 mb-4">
                <div class="small text-muted">Identitas Pemilih:</div>
                <div class="fw-bold fs-5"><?= htmlspecialchars($voter['nama']) ?></div>
                <div class="small text-muted"><?= htmlspecialchars($voter['kelas']) ?> &bull; Token: <span class="font-mono fw-bold text-primary"><?= htmlspecialchars($voter['token']) ?></span></div>
            </div>

            <?php if (isset($error)): ?>
                <div class="alert alert-danger small border-0 rounded-3"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-4">
                    <label class="form-label small fw-semibold">UID KARTU RFID</label>
                    <input type="text" name="rfid_uid" class="form-control form-control-lg text-center font-mono fw-bold text-uppercase rfid-autofocus" value="<?= htmlspecialchars($voter['rfid_uid'] ?? '') ?>" placeholder="Scan kartu sekarang..." autofocus autocomplete="off">
                    <div class="form-text text-center mt-2">Kosongkan dan simpan jika ingin melepas kartu RFID.</div>
                </div>
                <div class="d-flex gap-2">
                    <a href="pemilih.php" class="btn btn-light flex-fill fw-semibold rounded-3">Kembali</a>
                    <button type="submit" class="btn btn-success flex-fill fw-bold rounded-3">
                        <i class="bi bi-check2-circle me-1"></i> Simpan UID
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require '_footer.php'; ?>

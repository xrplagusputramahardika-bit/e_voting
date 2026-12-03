<?php
require '../koneksi.php';
if (!isset($_SESSION['admin_id'])) { header("Location: ../login_admin.php"); exit; }

$active = 'pengaturan';
$page_title = 'Pengaturan Pemilihan';
$v2 = is_db_v2($conn);

if (isset($_POST['ubah_status'])) {
    $status_baru = $_POST['status'] === 'dibuka' ? 'dibuka' : 'ditutup';
    $stmt = $conn->prepare("UPDATE settings SET status_pemilihan = ? WHERE id = 1");
    $stmt->bind_param("s", $status_baru);
    $stmt->execute();
    log_activity($conn, 'admin', $_SESSION['admin_user'], 'Ubah Status Pemilihan', strtoupper($status_baru));
    $msg = "Status pemilihan berhasil diubah menjadi " . strtoupper($status_baru);
}

if (isset($_POST['simpan_info']) && $v2) {
    $nama_pemilihan = trim($_POST['nama_pemilihan']);
    $subjudul       = trim($_POST['subjudul']);
    $tahun_ajaran   = trim($_POST['tahun_ajaran']);
    $waktu_mulai    = !empty($_POST['waktu_mulai']) ? str_replace('T', ' ', $_POST['waktu_mulai']) . ':00' : null;
    $waktu_selesai  = !empty($_POST['waktu_selesai']) ? str_replace('T', ' ', $_POST['waktu_selesai']) . ':00' : null;
    $live_count     = isset($_POST['tampilkan_live_count']) ? 1 : 0;

    $stmt = $conn->prepare("UPDATE settings SET nama_pemilihan=?, subjudul=?, tahun_ajaran=?, waktu_mulai=?, waktu_selesai=?, tampilkan_live_count=? WHERE id=1");
    $stmt->bind_param("sssssi", $nama_pemilihan, $subjudul, $tahun_ajaran, $waktu_mulai, $waktu_selesai, $live_count);
    $stmt->execute();
    log_activity($conn, 'admin', $_SESSION['admin_user'], 'Update Pengaturan', $nama_pemilihan);
    $msg = "Informasi & jadwal pemilihan berhasil disimpan!";
}

if (isset($_POST['reset_suara'])) {
    $pwd = $_POST['admin_password'] ?? '';
    $stmt = $conn->prepare("SELECT password FROM admins WHERE id = ?");
    $stmt->bind_param("i", $_SESSION['admin_id']);
    $stmt->execute();
    $adm = $stmt->get_result()->fetch_assoc();

    if ($adm && password_verify($pwd, $adm['password'])) {
        $conn->begin_transaction();
        try {
            $conn->query("DELETE FROM votes");
            if ($v2) {
                $conn->query("UPDATE voters SET status_memilih = 0, waktu_memilih = NULL, metode_login = NULL");
            } else {
                $conn->query("UPDATE voters SET status_memilih = 0");
            }
            $conn->commit();
            log_activity($conn, 'admin', $_SESSION['admin_user'], 'Reset Suara', 'Semua suara & status pemilih direset ke 0');
            $msg = "Seluruh suara dan status pemilih berhasil direset!";
        } catch (Exception $e) {
            $conn->rollback();
            $error = "Gagal mereset data suara: " . $e->getMessage();
        }
    } else {
        $error = "Password admin salah! Reset dibatalkan.";
    }
}

$settings = get_settings($conn);
$status = $settings['status_pemilihan'] ?? 'ditutup';

require '_header.php';
?>

<?php if (isset($msg)): ?>
    <div class="alert alert-success border-0 rounded-3 shadow-sm"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>
<?php if (isset($error)): ?>
    <div class="alert alert-danger border-0 rounded-3 shadow-sm"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="row g-4">
    <!-- Kontrol Sesi -->
    <div class="col-lg-5">
        <div class="modern-card p-4 text-center h-100 d-flex flex-column justify-content-center">
            <div class="d-inline-flex align-items-center justify-content-center mx-auto rounded-circle p-3 mb-3 <?= $status === 'dibuka' ? 'bg-success bg-opacity-10 text-success' : 'bg-danger bg-opacity-10 text-danger' ?>">
                <i class="bi <?= $status === 'dibuka' ? 'bi-unlock-fill' : 'bi-lock-fill' ?> fs-1"></i>
            </div>
            <h4 class="fw-bold mb-1">Kontrol Sesi Pemilihan</h4>
            <p class="text-muted small mb-4">Buka atau tutup akses bilik suara digital</p>

            <div class="bg-body-secondary rounded-4 p-3 mb-4">
                <div class="small text-muted mb-1">STATUS SAAT INI</div>
                <span class="badge fs-5 px-4 py-2 rounded-pill <?= $status === 'dibuka' ? 'bg-success' : 'bg-danger' ?>">
                    <?= strtoupper($status) ?>
                </span>
            </div>

            <form method="POST">
                <input type="hidden" name="status" value="<?= $status === 'dibuka' ? 'ditutup' : 'dibuka' ?>">
                <?php if ($status === 'dibuka'): ?>
                    <button type="submit" name="ubah_status" class="btn btn-danger btn-lg w-100 fw-bold rounded-3 shadow-sm">
                        <i class="bi bi-stop-circle me-1"></i> TUTUP PEMILIHAN
                    </button>
                <?php else: ?>
                    <button type="submit" name="ubah_status" class="btn btn-success btn-lg w-100 fw-bold rounded-3 shadow-sm">
                        <i class="bi bi-play-circle me-1"></i> BUKA PEMILIHAN
                    </button>
                <?php endif; ?>
            </form>

            <hr class="my-4">
            <div class="text-start">
                <h6 class="fw-bold text-danger small text-uppercase mb-2"><i class="bi bi-exclamation-octagon me-1"></i>Zona Berbahaya</h6>
                <button type="button" class="btn btn-outline-danger btn-sm w-100 rounded-3" data-bs-toggle="modal" data-bs-target="#modalReset">
                    <i class="bi bi-arrow-counterclockwise me-1"></i> Reset Semua Suara Pemilihan
                </button>
            </div>
        </div>
    </div>

    <!-- Pengaturan Detail Pemilihan -->
    <div class="col-lg-7">
        <div class="modern-card p-4 h-100">
            <h5 class="fw-bold mb-3"><i class="bi bi-gear-wide-connected text-primary me-2"></i>Identitas &amp; Jadwal Pemilihan</h5>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Judul / Nama Pemilihan</label>
                    <input type="text" name="nama_pemilihan" class="form-control" value="<?= htmlspecialchars($settings['nama_pemilihan']) ?>" required <?= !$v2 ? 'disabled' : '' ?>>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-8">
                        <label class="form-label small fw-semibold">Subjudul / Deskripsi</label>
                        <input type="text" name="subjudul" class="form-control" value="<?= htmlspecialchars($settings['subjudul']) ?>" required <?= !$v2 ? 'disabled' : '' ?>>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Tahun Ajaran</label>
                        <input type="text" name="tahun_ajaran" class="form-control" value="<?= htmlspecialchars($settings['tahun_ajaran']) ?>" required <?= !$v2 ? 'disabled' : '' ?>>
                    </div>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Waktu Mulai (Opsional)</label>
                        <input type="datetime-local" name="waktu_mulai" class="form-control" value="<?= !empty($settings['waktu_mulai']) ? date('Y-m-d\TH:i', strtotime($settings['waktu_mulai'])) : '' ?>" <?= !$v2 ? 'disabled' : '' ?>>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Waktu Selesai / Countdown (Opsional)</label>
                        <input type="datetime-local" name="waktu_selesai" class="form-control" value="<?= !empty($settings['waktu_selesai']) ? date('Y-m-d\TH:i', strtotime($settings['waktu_selesai'])) : '' ?>" <?= !$v2 ? 'disabled' : '' ?>>
                    </div>
                </div>
                <div class="form-check form-switch mb-4">
                    <input class="form-check-input" type="checkbox" name="tampilkan_live_count" id="liveCountSwitch" <?= !empty($settings['tampilkan_live_count']) ? 'checked' : '' ?> <?= !$v2 ? 'disabled' : '' ?>>
                    <label class="form-check-label small fw-semibold" for="liveCountSwitch">Izinkan Admin melihat Live Quick Count saat pemilihan masih dibuka</label>
                </div>
                <button type="submit" name="simpan_info" class="btn btn-aurora fw-semibold rounded-pill px-4" <?= !$v2 ? 'disabled' : '' ?>>
                    <i class="bi bi-save me-1"></i> Simpan Pengaturan
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Reset -->
<div class="modal fade" id="modalReset" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold text-danger"><i class="bi bi-exclamation-triangle-fill me-2"></i>Reset Seluruh Suara</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <p class="small text-muted">Tindakan ini akan menghapus semua data di tabel <code>votes</code> dan mengembalikan status semua pemilih menjadi <strong>Belum Memilih</strong>. Masukkan password admin untuk konfirmasi:</p>
                    <input type="password" name="admin_password" class="form-control" placeholder="Password Admin" required>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="reset_suara" class="btn btn-danger fw-bold">Ya, Reset Sekarang</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require '_footer.php'; ?>

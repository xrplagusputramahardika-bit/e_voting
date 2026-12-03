<?php
require '../koneksi.php';
if (!isset($_SESSION['admin_id'])) { header("Location: ../login_admin.php"); exit; }

$active = 'pemilih';
$page_title = 'Manajemen Pemilih & RFID';
$v2 = is_db_v2($conn);

if (isset($_POST['tambah'])) {
    $nis   = !empty($_POST['nis']) ? trim($_POST['nis']) : null;
    $nama  = trim($_POST['nama']);
    $kelas = trim($_POST['kelas']);
    $jk    = in_array($_POST['jenis_kelamin'] ?? '', ['L', 'P'], true) ? $_POST['jenis_kelamin'] : null;
    $token = !empty($_POST['token']) ? strtoupper(trim($_POST['token'])) : 'EV' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 4));
    $uid   = !empty($_POST['rfid_uid']) ? strtoupper(trim($_POST['rfid_uid'])) : null;

    try {
        if ($v2) {
            $stmt = $conn->prepare("INSERT INTO voters (nis, nama, kelas, jenis_kelamin, token, rfid_uid) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssss", $nis, $nama, $kelas, $jk, $token, $uid);
        } else {
            $stmt = $conn->prepare("INSERT INTO voters (nama, kelas, token, rfid_uid) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $nama, $kelas, $token, $uid);
        }
        $stmt->execute();
        log_activity($conn, 'admin', $_SESSION['admin_user'], 'Tambah Pemilih', "$nama ($kelas)");
        header("Location: pemilih.php?msg=" . urlencode("Data pemilih berhasil ditambahkan!"));
        exit;
    } catch (Exception $e) {
        $error = "Token atau UID RFID sudah terdaftar pada pemilih lain!";
    }
}

if (isset($_POST['edit'])) {
    $id    = (int)$_POST['id'];
    $nis   = !empty($_POST['nis']) ? trim($_POST['nis']) : null;
    $nama  = trim($_POST['nama']);
    $kelas = trim($_POST['kelas']);
    $jk    = in_array($_POST['jenis_kelamin'] ?? '', ['L', 'P'], true) ? $_POST['jenis_kelamin'] : null;
    $token = strtoupper(trim($_POST['token']));
    $uid   = !empty($_POST['rfid_uid']) ? strtoupper(trim($_POST['rfid_uid'])) : null;

    try {
        if ($v2) {
            $stmt = $conn->prepare("UPDATE voters SET nis=?, nama=?, kelas=?, jenis_kelamin=?, token=?, rfid_uid=? WHERE id=?");
            $stmt->bind_param("ssssssi", $nis, $nama, $kelas, $jk, $token, $uid, $id);
        } else {
            $stmt = $conn->prepare("UPDATE voters SET nama=?, kelas=?, token=?, rfid_uid=? WHERE id=?");
            $stmt->bind_param("ssssi", $nama, $kelas, $token, $uid, $id);
        }
        $stmt->execute();
        header("Location: pemilih.php?msg=" . urlencode("Data pemilih berhasil diperbarui!"));
        exit;
    } catch (Exception $e) {
        $error = "Gagal memperbarui! Token atau UID RFID duplikat.";
    }
}

if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $stmt = $conn->prepare("DELETE FROM voters WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: pemilih.php?msg=" . urlencode("Data pemilih dihapus."));
    exit;
}

if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=daftar_pemilih_' . date('Ymd_His') . '.csv');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['No', 'NIS', 'Nama', 'Kelas', 'L/P', 'Token', 'RFID UID', 'Status Memilih']);
    $q_exp = $conn->query("SELECT * FROM voters ORDER BY kelas ASC, nama ASC");
    $n = 1;
    while ($r = $q_exp->fetch_assoc()) {
        fputcsv($out, [
            $n++,
            $r['nis'] ?? '',
            $r['nama'],
            $r['kelas'],
            $r['jenis_kelamin'] ?? '',
            $r['token'],
            $r['rfid_uid'] ?? '',
            ((int)$r['status_memilih'] === 1 ? 'Sudah Memilih' : 'Belum Memilih')
        ]);
    }
    fclose($out);
    exit;
}

$voters = $conn->query("SELECT * FROM voters ORDER BY id DESC");
$kelas_list = [];
$q_kl = $conn->query("SELECT DISTINCT kelas FROM voters ORDER BY kelas ASC");
while ($kl = $q_kl->fetch_assoc()) {
    $kelas_list[] = $kl['kelas'];
}

require '_header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h4 class="fw-bold mb-0">Daftar Pemilih &amp; Kartu RFID</h4>
        <p class="text-muted small mb-0">Kelola data siswa, token unik, kartu RFID, import CSV &amp; cetak kartu pemilih</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="cetak_kartu.php" target="_blank" class="btn btn-outline-dark btn-sm fw-semibold rounded-3 d-flex align-items-center">
            <i class="bi bi-qr-code me-1"></i> Cetak Kartu QR
        </a>
        <a href="?export=csv" class="btn btn-outline-success btn-sm fw-semibold rounded-3 d-flex align-items-center">
            <i class="bi bi-download me-1"></i> Export CSV
        </a>
        <button class="btn btn-outline-primary btn-sm fw-semibold rounded-3" data-bs-toggle="modal" data-bs-target="#modalImportCsv">
            <i class="bi bi-upload me-1"></i> Import CSV
        </button>
        <button class="btn btn-aurora btn-sm fw-semibold rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#modalTambahPemilih">
            <i class="bi bi-person-plus-fill me-1"></i> Tambah Pemilih
        </button>
    </div>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success border-0 rounded-3 shadow-sm"><?= htmlspecialchars($_GET['msg']) ?></div>
<?php endif; ?>
<?php if (isset($error)): ?>
    <div class="alert alert-danger border-0 rounded-3 shadow-sm"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="modern-card overflow-hidden">
    <div class="p-3 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="d-flex flex-wrap gap-2">
            <select id="filterKelas" class="form-select form-select-sm" style="width: 150px;">
                <option value="">Semua Kelas</option>
                <?php foreach ($kelas_list as $kl): ?>
                    <option value="<?= htmlspecialchars($kl) ?>"><?= htmlspecialchars($kl) ?></option>
                <?php endforeach; ?>
            </select>
            <select id="filterStatus" class="form-select form-select-sm" style="width: 155px;">
                <option value="">Semua Status</option>
                <option value="1">Sudah Memilih</option>
                <option value="0">Belum Memilih</option>
            </select>
        </div>
        <div class="input-group input-group-sm" style="max-width: 280px;">
            <span class="input-group-text"><i class="bi bi-search text-muted"></i></span>
            <input type="text" id="tableSearch" class="form-control" placeholder="Cari nama, NIS, token...">
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" id="dataTable">
            <thead>
                <tr class="text-muted small">
                    <th class="ps-4">No</th>
                    <th>Nama Siswa</th>
                    <th>Kelas</th>
                    <th>Token</th>
                    <th>UID RFID</th>
                    <th>Status</th>
                    <th class="text-end pe-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; while ($v = $voters->fetch_assoc()): ?>
                <tr data-kelas="<?= htmlspecialchars($v['kelas']) ?>" data-status="<?= (int)$v['status_memilih'] ?>">
                    <td class="ps-4 text-muted"><?= $no++ ?></td>
                    <td>
                        <div class="fw-bold"><?= htmlspecialchars($v['nama']) ?></div>
                        <?php if (!empty($v['nis'])): ?>
                            <div class="text-muted font-mono" style="font-size: 0.72rem;">NIS: <?= htmlspecialchars($v['nis']) ?></div>
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($v['kelas']) ?></td>
                    <td><span class="badge bg-primary-subtle text-primary font-mono fs-6" data-copy="<?= htmlspecialchars($v['token']) ?>"><?= htmlspecialchars($v['token']) ?> <i class="bi bi-copy ms-1 small opacity-50"></i></span></td>
                    <td>
                        <?php if ($v['rfid_uid']): ?>
                            <span class="badge bg-dark font-mono"><i class="bi bi-credit-card me-1"></i><?= htmlspecialchars($v['rfid_uid']) ?></span>
                        <?php else: ?>
                            <span class="text-muted small fst-italic">Belum ada</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ((int)$v['status_memilih'] === 1): ?>
                            <span class="badge rounded-pill bg-success-subtle text-success">
                                <i class="bi bi-check-circle me-1"></i>Sudah
                                <?php if (!empty($v['waktu_memilih'])): ?>
                                    (<?= date('H:i', strtotime($v['waktu_memilih'])) ?>)
                                <?php endif; ?>
                            </span>
                        <?php else: ?>
                            <span class="badge rounded-pill bg-warning-subtle text-warning-emphasis">
                                <i class="bi bi-clock me-1"></i>Belum
                            </span>
                        <?php endif; ?>
                    </td>
                    <td class="text-end pe-4">
                        <div class="btn-group btn-group-sm">
                            <a href="daftar_rfid.php?id=<?= $v['id'] ?>" class="btn btn-success" title="Scan/Daftar RFID">
                                <i class="bi bi-upc-scan"></i>
                            </a>
                            <a href="buat_token.php?id=<?= $v['id'] ?>" class="btn btn-info text-white" title="Generate Token Baru" onclick="return confirm('Buat ulang token unik untuk <?= addslashes($v['nama']) ?>?')">
                                <i class="bi bi-arrow-repeat"></i>
                            </a>
                            <button type="button"
                                    class="btn btn-outline-secondary btn-edit-pemilih"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalEditPemilih"
                                    data-id="<?= $v['id'] ?>"
                                    data-nis="<?= htmlspecialchars($v['nis'] ?? '') ?>"
                                    data-nama="<?= htmlspecialchars($v['nama']) ?>"
                                    data-kelas="<?= htmlspecialchars($v['kelas']) ?>"
                                    data-jk="<?= htmlspecialchars($v['jenis_kelamin'] ?? '') ?>"
                                    data-token="<?= htmlspecialchars($v['token']) ?>"
                                    data-uid="<?= htmlspecialchars($v['rfid_uid'] ?? '') ?>"
                                    title="Edit Pemilih">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <a href="?hapus=<?= $v['id'] ?>" class="btn btn-outline-danger" onclick="return confirm('Hapus pemilih <?= addslashes($v['nama']) ?>?')" title="Hapus">
                                <i class="bi bi-trash"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah Pemilih -->
<div class="modal fade" id="modalTambahPemilih" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 rounded-4">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Tambah Data Pemilih</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">NIS (Opsional)</label>
                            <input type="text" name="nis" class="form-control" placeholder="2024001">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Jenis Kelamin</label>
                            <select name="jenis_kelamin" class="form-select">
                                <option value="">- Pilih -</option>
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Nama Lengkap Siswa</label>
                            <input type="text" name="nama" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Kelas</label>
                            <input type="text" name="kelas" class="form-control" placeholder="XII RPL 1" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Token (Kosong = Auto)</label>
                            <input type="text" name="token" class="form-control font-mono text-uppercase" placeholder="Otomatis">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">UID RFID (Opsional)</label>
                            <input type="text" name="rfid_uid" class="form-control font-mono text-uppercase" placeholder="A1B2C3D4">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="tambah" class="btn btn-primary fw-semibold">Simpan Pemilih</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Pemilih -->
<div class="modal fade" id="modalEditPemilih" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 rounded-4">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Edit Data Pemilih</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <input type="hidden" name="id" id="editPemilihId">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">NIS</label>
                            <input type="text" name="nis" id="editPemilihNis" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Jenis Kelamin</label>
                            <select name="jenis_kelamin" id="editPemilihJk" class="form-select">
                                <option value="">- Pilih -</option>
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Nama Lengkap Siswa</label>
                            <input type="text" name="nama" id="editPemilihNama" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Kelas</label>
                            <input type="text" name="kelas" id="editPemilihKelas" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Kode Token</label>
                            <input type="text" name="token" id="editPemilihToken" class="form-control font-mono text-uppercase" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">UID RFID</label>
                            <input type="text" name="rfid_uid" id="editPemilihUid" class="form-control font-mono text-uppercase">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="edit" class="btn btn-primary fw-semibold">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Import CSV -->
<div class="modal fade" id="modalImportCsv" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 rounded-4">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Import Pemilih via CSV</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="import_pemilih.php" method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="alert alert-info small border-0 rounded-3">
                        <strong>Format kolom CSV (baris pertama header):</strong><br>
                        <code>nis,nama,kelas,jenis_kelamin,rfid_uid</code><br>
                        Token unik akan otomatis dibuat untuk setiap siswa.
                    </div>
                    <input type="file" name="csv_file" class="form-control" accept=".csv" required>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary fw-semibold">Upload &amp; Import</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.btn-edit-pemilih').forEach(btn => {
    btn.addEventListener('click', function () {
        document.getElementById('editPemilihId').value = this.dataset.id;
        document.getElementById('editPemilihNis').value = this.dataset.nis;
        document.getElementById('editPemilihNama').value = this.dataset.nama;
        document.getElementById('editPemilihKelas').value = this.dataset.kelas;
        document.getElementById('editPemilihJk').value = this.dataset.jk;
        document.getElementById('editPemilihToken').value = this.dataset.token;
        document.getElementById('editPemilihUid').value = this.dataset.uid;
    });
});
</script>

<?php require '_footer.php'; ?>

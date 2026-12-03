<?php
require '../koneksi.php';
if (!isset($_SESSION['admin_id'])) { header("Location: ../login_admin.php"); exit; }

$active = 'kandidat';
$page_title = 'Manajemen Kandidat';
$v2 = is_db_v2($conn);

if (isset($_POST['tambah'])) {
    $no      = (int)$_POST['nomor_urut'];
    $nama    = trim($_POST['nama']);
    $kelas   = trim($_POST['kelas']);
    $wakil   = trim($_POST['wakil_nama'] ?? '');
    $wakil_k = trim($_POST['wakil_kelas'] ?? '');
    $slogan  = trim($_POST['slogan'] ?? '');
    $visi    = trim($_POST['visi']);
    $misi    = trim($_POST['misi']);
    $prog    = trim($_POST['program_unggulan'] ?? '');
    $warna   = trim($_POST['warna_tema'] ?? '#2563eb');

    $foto_upload = $_FILES['foto'] ?? null;
    if (!is_array($foto_upload) || ($foto_upload['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        $error = "Foto kandidat wajib dipilih.";
    } elseif (($foto_upload['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || !is_uploaded_file($foto_upload['tmp_name'] ?? '')) {
        $error = "Foto kandidat gagal diunggah. Silakan pilih ulang.";
    } else {
        $mime_type = (new finfo(FILEINFO_MIME_TYPE))->file($foto_upload['tmp_name']);
        $allowed_images = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/gif' => 'gif',
            'image/webp' => 'webp',
        ];

        if (!isset($allowed_images[$mime_type])) {
            $error = "File foto harus berupa gambar JPEG, PNG, GIF, atau WebP.";
        } else {
            $foto = bin2hex(random_bytes(16)) . '.' . $allowed_images[$mime_type];
            $foto_path = '../uploads/kandidat/' . $foto;

            if (!move_uploaded_file($foto_upload['tmp_name'], $foto_path)) {
                $error = "Foto kandidat gagal disimpan. Silakan coba lagi.";
            } else {
                try {
                    if ($v2) {
                        $stmt = $conn->prepare("INSERT INTO candidates (nomor_urut, nama, kelas, wakil_nama, wakil_kelas, foto, slogan, visi, misi, program_unggulan, warna_tema) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                        $stmt->bind_param("issssssssss", $no, $nama, $kelas, $wakil, $wakil_k, $foto, $slogan, $visi, $misi, $prog, $warna);
                    } else {
                        $stmt = $conn->prepare("INSERT INTO candidates (nomor_urut, nama, kelas, foto, visi, misi) VALUES (?, ?, ?, ?, ?, ?)");
                        $stmt->bind_param("isssss", $no, $nama, $kelas, $foto, $visi, $misi);
                    }
                    $stmt->execute();
                    log_activity($conn, 'admin', $_SESSION['admin_user'], 'Tambah Kandidat', "No. Urut $no - $nama");
                    header("Location: kandidat.php?msg=" . urlencode("Kandidat berhasil ditambahkan!"));
                    exit;
                } catch (mysqli_sql_exception $e) {
                    if (is_file($foto_path)) {
                        unlink($foto_path);
                    }
                    $error = $e->getCode() === 1062
                        ? "Nomor urut kandidat sudah digunakan!"
                        : "Data kandidat gagal disimpan. Silakan coba lagi.";
                }
            }
        }
    }
}

if (isset($_POST['edit'])) {
    $id      = (int)$_POST['id'];
    $no      = (int)$_POST['nomor_urut'];
    $nama    = trim($_POST['nama']);
    $kelas   = trim($_POST['kelas']);
    $wakil   = trim($_POST['wakil_nama'] ?? '');
    $wakil_k = trim($_POST['wakil_kelas'] ?? '');
    $slogan  = trim($_POST['slogan'] ?? '');
    $visi    = trim($_POST['visi']);
    $misi    = trim($_POST['misi']);
    $prog    = trim($_POST['program_unggulan'] ?? '');
    $warna   = trim($_POST['warna_tema'] ?? '#2563eb');

    try {
        $has_new_foto = !empty($_FILES['foto']['name']);
        $foto = null;
        if ($has_new_foto) {
            $ext  = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
            $foto = time() . '_' . rand(100, 999) . '.' . $ext;
            move_uploaded_file($_FILES['foto']['tmp_name'], '../uploads/kandidat/' . $foto);

            $old = $conn->query("SELECT foto FROM candidates WHERE id=$id")->fetch_assoc();
            if ($old && !str_starts_with($old['foto'], 'kandidat_') && file_exists('../uploads/kandidat/' . $old['foto'])) {
                unlink('../uploads/kandidat/' . $old['foto']);
            }
        }

        if ($v2) {
            if ($has_new_foto) {
                $stmt = $conn->prepare("UPDATE candidates SET nomor_urut=?, nama=?, kelas=?, wakil_nama=?, wakil_kelas=?, foto=?, slogan=?, visi=?, misi=?, program_unggulan=?, warna_tema=? WHERE id=?");
                $stmt->bind_param("issssssssssi", $no, $nama, $kelas, $wakil, $wakil_k, $foto, $slogan, $visi, $misi, $prog, $warna, $id);
            } else {
                $stmt = $conn->prepare("UPDATE candidates SET nomor_urut=?, nama=?, kelas=?, wakil_nama=?, wakil_kelas=?, slogan=?, visi=?, misi=?, program_unggulan=?, warna_tema=? WHERE id=?");
                $stmt->bind_param("isssssssssi", $no, $nama, $kelas, $wakil, $wakil_k, $slogan, $visi, $misi, $prog, $warna, $id);
            }
        } else {
            if ($has_new_foto) {
                $stmt = $conn->prepare("UPDATE candidates SET nomor_urut=?, nama=?, kelas=?, foto=?, visi=?, misi=? WHERE id=?");
                $stmt->bind_param("isssssi", $no, $nama, $kelas, $foto, $visi, $misi, $id);
            } else {
                $stmt = $conn->prepare("UPDATE candidates SET nomor_urut=?, nama=?, kelas=?, visi=?, misi=? WHERE id=?");
                $stmt->bind_param("issssi", $no, $nama, $kelas, $visi, $misi, $id);
            }
        }
        $stmt->execute();
        log_activity($conn, 'admin', $_SESSION['admin_user'], 'Edit Kandidat', "No. Urut $no - $nama");
        header("Location: kandidat.php?msg=" . urlencode("Data kandidat berhasil diperbarui!"));
        exit;
    } catch (Exception $e) {
        $error = "Gagal memperbarui data! Pastikan nomor urut tidak duplikat.";
    }
}

if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $old = $conn->query("SELECT nama, foto FROM candidates WHERE id=$id")->fetch_assoc();
    if ($old && !str_starts_with($old['foto'], 'kandidat_') && file_exists('../uploads/kandidat/' . $old['foto'])) {
        unlink('../uploads/kandidat/' . $old['foto']);
    }
    $stmt = $conn->prepare("DELETE FROM candidates WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    log_activity($conn, 'admin', $_SESSION['admin_user'], 'Hapus Kandidat', $old['nama'] ?? "ID $id");
    header("Location: kandidat.php?msg=" . urlencode("Kandidat telah dihapus."));
    exit;
}

$data = $conn->query("SELECT * FROM candidates ORDER BY nomor_urut ASC");
require '_header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h4 class="fw-bold mb-0">Daftar Pasangan Calon</h4>
        <p class="text-muted small mb-0">Kelola profil kandidat, wakil, slogan, visi, misi &amp; warna tema kartu</p>
    </div>
    <button class="btn btn-aurora fw-semibold rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#modalTambah">
        <i class="bi bi-plus-circle me-1"></i> Tambah Kandidat
    </button>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success border-0 rounded-3 shadow-sm"><?= htmlspecialchars($_GET['msg']) ?></div>
<?php endif; ?>
<?php if (isset($error)): ?>
    <div class="alert alert-danger border-0 rounded-3 shadow-sm"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="row g-4">
    <?php if ($data->num_rows === 0): ?>
        <div class="col-12">
            <div class="modern-card p-5 text-center text-muted">
                <i class="bi bi-people fs-1 d-block mb-2"></i>
                Belum ada kandidat. Klik <strong>Tambah Kandidat</strong> untuk memulai.
            </div>
        </div>
    <?php endif; ?>

    <?php while ($row = $data->fetch_assoc()):
        $accent = $row['warna_tema'] ?? '#2563eb';
    ?>
    <div class="col-lg-4 col-md-6">
        <div class="card candidate-card candidate-admin-card h-100 shadow-sm" style="--accent-color: <?= htmlspecialchars($accent) ?>;">
            <div class="candidate-img-wrap candidate-admin-image">
                <img src="../uploads/kandidat/<?= htmlspecialchars($row['foto']) ?>" alt="<?= htmlspecialchars($row['nama']) ?>">
                <div class="position-absolute top-0 start-0 m-3 candidate-number" style="background: <?= htmlspecialchars($accent) ?>;">
                    <?= str_pad($row['nomor_urut'], 2, '0', STR_PAD_LEFT) ?>
                </div>
            </div>
            <div class="card-body candidate-admin-body p-3 p-lg-4">
                <div class="candidate-admin-identity">
                    <div class="min-w-0">
                        <h5 class="candidate-admin-name fw-bold mb-1"><?= htmlspecialchars($row['nama']) ?></h5>
                        <?php if (!empty($row['wakil_nama'])): ?>
                            <div class="candidate-admin-partner">&amp; <?= htmlspecialchars($row['wakil_nama']) ?><?= !empty($row['wakil_kelas']) ? ' (' . htmlspecialchars($row['wakil_kelas']) . ')' : '' ?></div>
                        <?php endif; ?>
                    </div>
                    <span class="candidate-admin-class"><i class="bi bi-mortarboard-fill"></i><?= htmlspecialchars($row['kelas']) ?></span>
                </div>

                <?php if (!empty($row['slogan'])): ?>
                    <div class="candidate-admin-slogan">
                        <i class="bi bi-quote"></i>
                        <span><?= htmlspecialchars($row['slogan']) ?></span>
                    </div>
                <?php endif; ?>

                <div class="candidate-admin-content">
                    <section class="candidate-admin-copy candidate-admin-vision">
                        <div class="candidate-admin-copy-title"><i class="bi bi-bullseye"></i> Visi</div>
                        <p><?= nl2br(htmlspecialchars($row['visi'])) ?></p>
                    </section>
                    <section class="candidate-admin-copy candidate-admin-mission">
                        <div class="candidate-admin-copy-title"><i class="bi bi-list-check"></i> Misi</div>
                        <p><?= nl2br(htmlspecialchars($row['misi'])) ?></p>
                    </section>
                </div>
            </div>
            <div class="card-footer candidate-admin-footer bg-transparent border-top d-flex gap-2 p-3 mt-auto">
                <button type="button"
                        class="btn btn-outline-primary btn-sm flex-fill fw-semibold rounded-pill btn-edit"
                        data-bs-toggle="modal"
                        data-bs-target="#modalEdit"
                        data-id="<?= $row['id'] ?>"
                        data-no="<?= $row['nomor_urut'] ?>"
                        data-nama="<?= htmlspecialchars($row['nama']) ?>"
                        data-kelas="<?= htmlspecialchars($row['kelas']) ?>"
                        data-wakil="<?= htmlspecialchars($row['wakil_nama'] ?? '') ?>"
                        data-wakil-kelas="<?= htmlspecialchars($row['wakil_kelas'] ?? '') ?>"
                        data-slogan="<?= htmlspecialchars($row['slogan'] ?? '') ?>"
                        data-visi="<?= htmlspecialchars($row['visi']) ?>"
                        data-misi="<?= htmlspecialchars($row['misi']) ?>"
                        data-program="<?= htmlspecialchars($row['program_unggulan'] ?? '') ?>"
                        data-warna="<?= htmlspecialchars($accent) ?>">
                    <i class="bi bi-pencil me-1"></i> Edit
                </button>
                <a href="?hapus=<?= $row['id'] ?>" class="btn btn-outline-danger btn-sm rounded-pill" aria-label="Hapus kandidat <?= htmlspecialchars($row['nama']) ?>" title="Hapus kandidat" onclick="return confirm('Hapus kandidat <?= addslashes($row['nama']) ?>?')">
                    <i class="bi bi-trash"></i>
                </a>
            </div>
        </div>
    </div>
    <?php endwhile; ?>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 rounded-4">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Tambah Kandidat Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">No. Urut</label>
                            <input type="number" name="nomor_urut" class="form-control" min="1" required>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label small fw-semibold">Nama Ketua</label>
                            <input type="text" name="nama" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Kelas Ketua</label>
                            <input type="text" name="kelas" class="form-control" placeholder="XI RPL 1" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Nama Wakil (Opsional)</label>
                            <input type="text" name="wakil_nama" class="form-control" placeholder="Nama Wakil Ketua">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">Kelas Wakil</label>
                            <input type="text" name="wakil_kelas" class="form-control" placeholder="X TKJ 2">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">Warna Tema</label>
                            <input type="color" name="warna_tema" class="form-control form-control-color w-100" value="#2563eb">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Slogan / Tagline</label>
                            <input type="text" name="slogan" class="form-control" placeholder="Bersama Membangun Sekolah">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Foto Kandidat <span class="text-danger">*</span></label>
                            <input type="file" name="foto" class="form-control" accept="image/jpeg,image/png,image/gif,image/webp" aria-describedby="fotoRequiredHelp" required>
                            <div class="form-text" id="fotoRequiredHelp">Wajib diunggah. Format: JPEG, PNG, GIF, atau WebP.</div>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Visi</label>
                            <textarea name="visi" class="form-control" rows="4" placeholder="Contoh: Mewujudkan OSIS yang aktif, kreatif, dan menjadi wadah aspirasi siswa." aria-describedby="visiHelp" required></textarea>
                            <div class="form-text" id="visiHelp">Tulis tujuan utama secara singkat dan jelas.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Misi</label>
                            <textarea name="misi" class="form-control" rows="5" placeholder="Contoh:&#10;1. Menampung aspirasi siswa.&#10;2. Mengadakan kegiatan yang positif.&#10;3. Mendorong lingkungan sekolah yang aktif." aria-describedby="misiHelp" required></textarea>
                            <div class="form-text" id="misiHelp">Pisahkan setiap poin dengan baris baru agar tampil rapi.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Program Unggulan (Opsional)</label>
                            <textarea name="program_unggulan" class="form-control" rows="3"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="tambah" class="btn btn-primary fw-semibold">Simpan Kandidat</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 rounded-4">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Edit Kandidat</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" id="editId">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">No. Urut</label>
                            <input type="number" name="nomor_urut" id="editNo" class="form-control" min="1" required>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label small fw-semibold">Nama Ketua</label>
                            <input type="text" name="nama" id="editNama" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Kelas Ketua</label>
                            <input type="text" name="kelas" id="editKelas" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Nama Wakil (Opsional)</label>
                            <input type="text" name="wakil_nama" id="editWakil" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">Kelas Wakil</label>
                            <input type="text" name="wakil_kelas" id="editWakilKelas" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">Warna Tema</label>
                            <input type="color" name="warna_tema" id="editWarna" class="form-control form-control-color w-100">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Slogan / Tagline</label>
                            <input type="text" name="slogan" id="editSlogan" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Ganti Foto (Opsional)</label>
                            <input type="file" name="foto" class="form-control" accept="image/*">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Visi</label>
                            <textarea name="visi" id="editVisi" class="form-control" rows="4" placeholder="Tulis tujuan utama kandidat secara singkat dan jelas." aria-describedby="editVisiHelp" required></textarea>
                            <div class="form-text" id="editVisiHelp">Baris baru akan dipertahankan pada kartu kandidat.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Misi</label>
                            <textarea name="misi" id="editMisi" class="form-control" rows="5" placeholder="Pisahkan setiap poin misi dengan baris baru." aria-describedby="editMisiHelp" required></textarea>
                            <div class="form-text" id="editMisiHelp">Baris baru akan dipertahankan pada kartu kandidat.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Program Unggulan</label>
                            <textarea name="program_unggulan" id="editProgram" class="form-control" rows="3"></textarea>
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

<script>
document.querySelectorAll('.btn-edit').forEach(btn => {
    btn.addEventListener('click', function () {
        document.getElementById('editId').value = this.dataset.id;
        document.getElementById('editNo').value = this.dataset.no;
        document.getElementById('editNama').value = this.dataset.nama;
        document.getElementById('editKelas').value = this.dataset.kelas;
        document.getElementById('editWakil').value = this.dataset.wakil;
        document.getElementById('editWakilKelas').value = this.dataset.wakilKelas;
        document.getElementById('editSlogan').value = this.dataset.slogan;
        document.getElementById('editVisi').value = this.dataset.visi;
        document.getElementById('editMisi').value = this.dataset.misi;
        document.getElementById('editProgram').value = this.dataset.program;
        document.getElementById('editWarna').value = this.dataset.warna || '#2563eb';
    });
});
</script>

<?php require '_footer.php'; ?>

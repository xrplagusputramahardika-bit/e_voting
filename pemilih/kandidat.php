<?php
require '../koneksi.php';

if (!isset($_SESSION['voter_id'])) {
    header("Location: ../index.php");
    exit;
}

$settings = get_settings($conn);
if (!is_election_open($settings)) {
    session_unset();
    session_destroy();
    header("Location: ../index.php?error=" . urlencode("Sesi pemilihan sudah ditutup!"));
    exit;
}

$voter_id = (int)$_SESSION['voter_id'];
$stmt_cek = $conn->prepare("SELECT status_memilih FROM voters WHERE id = ?");
$stmt_cek->bind_param("i", $voter_id);
$stmt_cek->execute();
$cek = $stmt_cek->get_result()->fetch_assoc();

if (!$cek || (int)$cek['status_memilih'] === 1) {
    session_unset();
    session_destroy();
    header("Location: ../index.php?error=" . urlencode("Anda sudah menggunakan hak pilih!"));
    exit;
}

$kandidat = $conn->query("SELECT * FROM candidates ORDER BY nomor_urut ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bilik Suara Digital | <?= htmlspecialchars($settings['nama_pemilihan']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="../assets/css/style.css?v=<?= filemtime(__DIR__ . '/../assets/css/style.css') ?>" rel="stylesheet">
    <script>
        (function(){
            const t = localStorage.getItem('evoting_theme') || 'light';
            document.documentElement.setAttribute('data-bs-theme', t);
        })();
    </script>
</head>
<body>
<nav class="navbar navbar-dark navbar-modern sticky-top py-3 mb-4">
    <div class="container">
        <span class="navbar-brand fw-bold d-flex align-items-center gap-2">
            <i class="bi bi-box-seam-fill text-primary fs-4"></i>
            <span>BILIK SUARA DIGITAL</span>
        </span>
        <div class="d-flex align-items-center gap-2 gap-sm-3">
            <div class="text-white text-end d-none d-sm-block">
                <div class="fw-bold small"><?= htmlspecialchars($_SESSION['voter_nama']) ?></div>
                <div class="text-white-50" style="font-size: 0.75rem;">
                    <?= htmlspecialchars($_SESSION['voter_kelas']) ?> &bull; <?= strtoupper($_SESSION['voter_metode'] ?? 'token') ?>
                </div>
            </div>
            <button type="button" class="theme-toggle-btn" data-theme-toggle title="Ganti Tema">
                <i class="bi bi-moon-stars-fill" data-theme-icon></i>
            </button>
            <a href="../logout.php" class="btn btn-outline-light btn-sm rounded-3">
                <i class="bi bi-box-arrow-right me-1"></i>Batal
            </a>
        </div>
    </div>
</nav>

<div class="container pb-5">
    <div class="text-center mb-5">
        <span class="badge btn-aurora px-3 py-2 rounded-pill mb-2">SURAT SUARA ELEKTRONIK</span>
        <h2 class="fw-bold text-gradient"><?= htmlspecialchars($settings['nama_pemilihan']) ?></h2>
        <p class="text-muted mx-auto" style="max-width: 600px;">
            Klik tombol <strong>Pilih Kandidat</strong> pada pasangan calon pilihan Anda. Pilihan bersifat rahasia dan hanya dapat dilakukan satu kali.
        </p>
    </div>

    <div class="row g-4 justify-content-center">
        <?php while ($row = $kandidat->fetch_assoc()):
            $accent = !empty($row['warna_tema']) ? $row['warna_tema'] : '#4f46e5';
            $visi_preview = mb_strimwidth(trim($row['visi']), 0, 120, '...');
        ?>
        <div class="col-lg-4 col-md-6">
            <div class="card candidate-card spotlight-card h-100 shadow-sm" style="--accent-color: <?= htmlspecialchars($accent) ?>;">
                <div class="candidate-img-wrap">
                    <img src="../uploads/kandidat/<?= htmlspecialchars($row['foto']) ?>" alt="<?= htmlspecialchars($row['nama']) ?>">
                    <div class="position-absolute top-0 start-0 m-3 candidate-number" style="background: <?= htmlspecialchars($accent) ?>;">
                        <?= str_pad($row['nomor_urut'], 2, '0', STR_PAD_LEFT) ?>
                    </div>
                </div>
                <div class="card-body p-4 d-flex flex-column">
                    <div class="mb-3">
                        <h4 class="fw-bold mb-0"><?= htmlspecialchars($row['nama']) ?></h4>
                        <?php if (!empty($row['wakil_nama'])): ?>
                            <div class="text-muted fw-semibold small mt-1">
                                <i class="bi bi-person-plus me-1"></i>Wakil: <?= htmlspecialchars($row['wakil_nama']) ?>
                                <?= !empty($row['wakil_kelas']) ? '(' . htmlspecialchars($row['wakil_kelas']) . ')' : '' ?>
                            </div>
                        <?php endif; ?>
                        <span class="badge bg-body-secondary text-body border mt-2"><?= htmlspecialchars($row['kelas']) ?></span>
                    </div>

                    <?php if (!empty($row['slogan'])): ?>
                        <div class="p-2 px-3 rounded-3 bg-body-secondary fst-italic small mb-3 border-start border-3" style="border-color: <?= htmlspecialchars($accent) ?> !important;">
                            "<?= htmlspecialchars($row['slogan']) ?>"
                        </div>
                    <?php endif; ?>

                    <div class="candidate-voter-summary">
                        <div class="candidate-voter-section-title" style="--candidate-accent: <?= htmlspecialchars($accent) ?>;">
                            <i class="bi bi-bullseye"></i> Visi
                        </div>
                        <p class="candidate-voter-preview"><?= htmlspecialchars($visi_preview) ?></p>
                        <button type="button"
                                class="candidate-voter-toggle collapsed"
                                data-bs-toggle="collapse"
                                data-bs-target="#candidateDetails<?= (int)$row['id'] ?>"
                                aria-expanded="false"
                                aria-controls="candidateDetails<?= (int)$row['id'] ?>">
                            <span class="candidate-voter-toggle-more">Lihat selengkapnya</span>
                            <span class="candidate-voter-toggle-less">Sembunyikan</span>
                            <i class="bi bi-chevron-down"></i>
                        </button>
                    </div>

                    <div class="collapse candidate-voter-details" id="candidateDetails<?= (int)$row['id'] ?>">
                        <section class="candidate-voter-detail-block" style="--candidate-accent: <?= htmlspecialchars($accent) ?>;">
                            <h6><i class="bi bi-bullseye"></i> Visi</h6>
                            <p><?= nl2br(htmlspecialchars($row['visi'])) ?></p>
                        </section>
                        <section class="candidate-voter-detail-block candidate-voter-detail-mission">
                            <h6><i class="bi bi-list-check"></i> Misi</h6>
                            <p><?= nl2br(htmlspecialchars($row['misi'])) ?></p>
                        </section>
                        <?php if (!empty($row['program_unggulan'])): ?>
                            <section class="candidate-voter-detail-block candidate-voter-detail-program">
                                <h6><i class="bi bi-stars"></i> Program Unggulan</h6>
                                <p><?= nl2br(htmlspecialchars($row['program_unggulan'])) ?></p>
                            </section>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0 p-4 pt-0">
                    <button type="button"
                            class="btn btn-lg w-100 fw-bold rounded-4 text-white btn-pilih shadow"
                            style="background: linear-gradient(135deg, <?= htmlspecialchars($accent) ?>, #4f46e5);"
                            data-bs-toggle="modal"
                            data-bs-target="#modalKonfirmasi"
                            data-id="<?= $row['id'] ?>"
                            data-nomor="<?= $row['nomor_urut'] ?>"
                            data-nama="<?= htmlspecialchars($row['nama']) ?>"
                            data-wakil="<?= htmlspecialchars($row['wakil_nama'] ?? '') ?>"
                            data-kelas="<?= htmlspecialchars($row['kelas']) ?>"
                            data-foto="../uploads/kandidat/<?= htmlspecialchars($row['foto']) ?>">
                        <i class="bi bi-check2-square me-1"></i> PILIH NO. <?= $row['nomor_urut'] ?>
                    </button>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<!-- Modal Konfirmasi Pilihan -->
<div class="modal fade" id="modalKonfirmasi" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow-lg">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold"><i class="bi bi-shield-check text-success me-2"></i>Konfirmasi Pilihan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="simpan_suara.php" method="POST">
                <div class="modal-body text-center p-4">
                    <img id="modalFoto" src="" class="rounded-circle shadow mb-3" width="115" height="115" style="object-fit: cover;">
                    <div><span class="badge btn-aurora px-3 py-2 rounded-pill mb-2" id="modalNomor">NOMOR URUT 1</span></div>
                    <h4 class="fw-bold mb-1" id="modalNama">Nama Kandidat</h4>
                    <div class="text-muted small fw-semibold mb-1" id="modalWakil"></div>
                    <p class="text-muted small mb-3" id="modalKelas">Kelas</p>
                    <div class="alert alert-warning small text-start border-0 rounded-3 mb-0">
                        <i class="bi bi-exclamation-triangle-fill me-1"></i>
                        <strong>Perhatian:</strong> Setelah menekan tombol <em>Ya, Kirim Suara</em>, pilihan Anda akan dikunci permanen dan tidak dapat diubah kembali.
                    </div>
                    <input type="hidden" name="candidate_id" id="modalCandidateId" value="">
                </div>
                <div class="modal-footer border-0 pt-0 px-4 pb-4 d-flex gap-2">
                    <button type="button" class="btn btn-light flex-fill fw-semibold rounded-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-emerald-glow flex-fill fw-bold rounded-3">
                        <i class="bi bi-send-check-fill me-1"></i> Ya, Kirim Suara
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/app.js"></script>
<script>
document.querySelectorAll('.btn-pilih').forEach(btn => {
    btn.addEventListener('click', function () {
        document.getElementById('modalCandidateId').value = this.dataset.id;
        document.getElementById('modalNomor').textContent = 'NOMOR URUT ' + this.dataset.nomor;
        document.getElementById('modalNama').textContent = this.dataset.nama;
        document.getElementById('modalWakil').textContent = this.dataset.wakil ? ('Wakil: ' + this.dataset.wakil) : '';
        document.getElementById('modalKelas').textContent = this.dataset.kelas;
        document.getElementById('modalFoto').src = this.dataset.foto;
    });
});
</script>
</body>
</html>

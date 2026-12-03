<?php
require 'koneksi.php';

if (isset($_SESSION['voter_id'])) {
    header("Location: pemilih/kandidat.php");
    exit;
}

$settings = get_settings($conn);
$election_open = is_election_open($settings);
$mode = $_GET['mode'] ?? 'token';
if (!in_array($mode, ['token', 'rfid', 'kandidat'], true)) {
    $mode = 'token';
}

$stat = $conn->query("SELECT COUNT(*) AS total, SUM(status_memilih = 1) AS sudah FROM voters")->fetch_assoc();
$total_voters = (int)($stat['total'] ?? 0);
$voted_count  = (int)($stat['sudah'] ?? 0);
$turnout_pct  = $total_voters > 0 ? round(($voted_count / $total_voters) * 100, 1) : 0;

$kandidat_preview = [];
if ($mode === 'kandidat') {
    $q_cand = $conn->query("SELECT * FROM candidates ORDER BY nomor_urut ASC");
    while ($c = $q_cand->fetch_assoc()) {
        $kandidat_preview[] = $c;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($settings['nama_pemilihan']) ?> | E-Voting Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/css/style.css?v=<?= filemtime(__DIR__ . '/assets/css/style.css') ?>" rel="stylesheet">
    <script>
        (function(){
            const t = localStorage.getItem('evoting_theme') || 'light';
            document.documentElement.setAttribute('data-bs-theme', t);
        })();
    </script>
</head>
<body class="hero-bg d-flex flex-column justify-content-between py-4">
<div class="aurora-orb aurora-orb-1"></div>
<div class="aurora-orb aurora-orb-2"></div>
<div class="aurora-orb aurora-orb-3"></div>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex align-items-center gap-2 text-white">
            <div class="btn-aurora rounded-3 p-2 d-flex align-items-center justify-content-center" style="width:40px;height:40px;">
                <i class="bi bi-box-seam-fill fs-5"></i>
            </div>
            <div>
                <div class="fw-bold lh-1">E-VOTING SEKOLAH</div>
                <small class="text-white-50" style="font-size: 0.72rem;">Tahun Ajaran <?= htmlspecialchars($settings['tahun_ajaran']) ?></small>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <button type="button" class="theme-toggle-btn" data-theme-toggle title="Ganti Tema">
                <i class="bi bi-moon-stars-fill" data-theme-icon></i>
            </button>
            <a href="login_admin.php" class="btn btn-outline-light btn-sm rounded-3 px-3">
                <i class="bi bi-shield-lock me-1"></i> Admin
            </a>
        </div>
    </div>

    <div class="row justify-content-center align-items-center g-4 my-2">
        <div class="<?= $mode === 'kandidat' ? 'col-lg-10' : 'col-lg-5 col-md-8' ?>">
            <div class="glass-card spotlight-card p-4 p-md-5">
                <div class="text-center mb-4">
                    <?php if ($election_open): ?>
                        <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-3 py-2 mb-3">
                            <i class="bi bi-broadcast me-1"></i> PEMILIHAN SEDANG DIBUKA
                        </span>
                    <?php else: ?>
                        <span class="badge rounded-pill bg-danger-subtle text-danger border border-danger-subtle px-3 py-2 mb-3">
                            <i class="bi bi-lock-fill me-1"></i> PEMILIHAN DITUTUP
                        </span>
                    <?php endif; ?>

                    <h3 class="fw-extrabold mb-1 text-gradient"><?= htmlspecialchars($settings['nama_pemilihan']) ?></h3>
                    <p class="text-muted small mb-3"><?= htmlspecialchars($settings['subjudul']) ?></p>

                    <div class="d-flex flex-wrap justify-content-center gap-2 mb-2">
                        <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill">
                            <i class="bi bi-bar-chart-fill me-1"></i> Partisipasi: <?= $turnout_pct ?>% (<?= $voted_count ?>/<?= $total_voters ?>)
                        </span>
                        <?php if ($election_open && !empty($settings['waktu_selesai'])): ?>
                            <span class="badge bg-warning bg-opacity-10 text-warning-emphasis px-3 py-2 rounded-pill">
                                <i class="bi bi-hourglass-split me-1"></i> Sisa Waktu: <span class="font-mono fw-bold" data-countdown="<?= htmlspecialchars(date('c', strtotime($settings['waktu_selesai']))) ?>">--:--:--</span>
                            </span>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if (isset($_GET['error'])): ?>
                    <div class="alert alert-danger d-flex align-items-center rounded-3 border-0 shadow-sm" role="alert">
                        <i class="bi bi-exclamation-triangle-fill fs-5 me-2"></i>
                        <div class="small fw-semibold"><?= htmlspecialchars($_GET['error']) ?></div>
                    </div>
                <?php endif; ?>

                <?php if (isset($_GET['success'])): ?>
                    <div class="alert alert-success d-flex align-items-center rounded-3 border-0 shadow-sm" role="alert">
                        <i class="bi bi-check-circle-fill fs-5 me-2"></i>
                        <div class="small fw-semibold"><?= htmlspecialchars($_GET['success']) ?></div>
                    </div>
                <?php endif; ?>

                <div class="mode-switcher d-flex gap-1 mb-4">
                    <a href="?mode=token" class="btn flex-fill fw-semibold rounded-3 btn-sm py-2 <?= $mode === 'token' ? 'btn-aurora' : 'text-body-secondary' ?>">
                        <i class="bi bi-key-fill me-1"></i> Token
                    </a>
                    <a href="?mode=rfid" class="btn flex-fill fw-semibold rounded-3 btn-sm py-2 <?= $mode === 'rfid' ? 'btn-emerald-glow' : 'text-body-secondary' ?>">
                        <i class="bi bi-credit-card-2-front-fill me-1"></i> Kartu RFID
                    </a>
                    <a href="?mode=kandidat" class="btn flex-fill fw-semibold rounded-3 btn-sm py-2 <?= $mode === 'kandidat' ? 'btn-dark shadow-sm' : 'text-body-secondary' ?>">
                        <i class="bi bi-people-fill me-1"></i> Kandidat
                    </a>
                </div>

                <?php if ($mode === 'kandidat'): ?>
                    <?php if (empty($kandidat_preview)): ?>
                        <div class="candidate-empty-state">
                            <i class="bi bi-people"></i>
                            <span>Belum ada data kandidat yang ditambahkan oleh panitia.</span>
                        </div>
                    <?php else: ?>
                        <div class="candidate-grid" role="list" aria-label="Daftar kandidat. Geser ke samping untuk melihat kandidat lainnya." tabindex="0">
                            <?php foreach ($kandidat_preview as $kp):
                                $accent = !empty($kp['warna_tema']) ? $kp['warna_tema'] : '#4f46e5';
                            ?>
                                <article class="card candidate-card candidate-public-card spotlight-card h-100" role="listitem" style="--accent-color: <?= htmlspecialchars($accent) ?>;">
                                        <div class="candidate-img-wrap candidate-public-image">
                                            <img src="uploads/kandidat/<?= htmlspecialchars($kp['foto']) ?>" alt="<?= htmlspecialchars($kp['nama']) ?>">
                                            <div class="position-absolute top-0 start-0 m-3 candidate-number candidate-public-number" style="background: <?= htmlspecialchars($accent) ?>;">
                                                <?= str_pad($kp['nomor_urut'], 2, '0', STR_PAD_LEFT) ?>
                                            </div>
                                        </div>
                                        <div class="card-body candidate-public-body">
                                            <div class="candidate-public-identity">
                                                <div class="min-w-0">
                                                    <h5 class="candidate-public-name"><?= htmlspecialchars($kp['nama']) ?></h5>
                                                    <?php if (!empty($kp['wakil_nama'])): ?>
                                                        <div class="candidate-public-partner">&amp; <?= htmlspecialchars($kp['wakil_nama']) ?></div>
                                                    <?php endif; ?>
                                                </div>
                                                <span class="candidate-public-class"><i class="bi bi-mortarboard-fill"></i><?= htmlspecialchars($kp['kelas']) ?></span>
                                            </div>
                                            <?php if (!empty($kp['slogan'])): ?>
                                                <div class="candidate-public-slogan">
                                                    <i class="bi bi-quote"></i>
                                                    <span><?= htmlspecialchars($kp['slogan']) ?></span>
                                                </div>
                                            <?php endif; ?>
                                            <div class="candidate-public-copy-grid">
                                                <section class="candidate-public-copy">
                                                    <div class="candidate-public-copy-title"><i class="bi bi-bullseye"></i> Visi</div>
                                                    <p><?= htmlspecialchars(mb_strimwidth($kp['visi'], 0, 100, '...')) ?></p>
                                                </section>
                                                <section class="candidate-public-copy candidate-public-copy-mission">
                                                    <div class="candidate-public-copy-title"><i class="bi bi-list-check"></i> Misi</div>
                                                    <p><?= htmlspecialchars(mb_strimwidth($kp['misi'], 0, 100, '...')) ?></p>
                                                </section>
                                            </div>
                                            <button type="button"
                                                    class="btn btn-outline-primary rounded-pill mt-auto fw-semibold candidate-public-detail-btn btn-detail-kandidat"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalDetailKandidat"
                                                    data-nomor="<?= $kp['nomor_urut'] ?>"
                                                    data-nama="<?= htmlspecialchars($kp['nama']) ?>"
                                                    data-wakil="<?= htmlspecialchars($kp['wakil_nama'] ?? '') ?>"
                                                    data-kelas="<?= htmlspecialchars($kp['kelas']) ?>"
                                                    data-slogan="<?= htmlspecialchars($kp['slogan'] ?? '') ?>"
                                                    data-visi="<?= htmlspecialchars($kp['visi']) ?>"
                                                    data-misi="<?= htmlspecialchars($kp['misi']) ?>"
                                                    data-program="<?= htmlspecialchars($kp['program_unggulan'] ?? '') ?>"
                                                    data-foto="uploads/kandidat/<?= htmlspecialchars($kp['foto']) ?>">
                                                <i class="bi bi-eye me-1"></i> Lihat Profil Lengkap
                                            </button>
                                        </div>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                <?php elseif (!$election_open): ?>
                    <div class="text-center bg-body-secondary rounded-4 p-4 my-2">
                        <i class="bi bi-shield-lock text-secondary fs-1"></i>
                        <h6 class="fw-bold mt-2">Akses Bilik Suara Ditutup</h6>
                        <p class="text-muted small mb-0">Pemungutan suara belum dibuka atau sudah berakhir. Silakan hubungi panitia pemilihan.</p>
                    </div>
                <?php elseif ($mode === 'token'): ?>
                    <form action="login_pemilih.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-body-secondary">KODE TOKEN PEMILIH</label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text"><i class="bi bi-ticket-perforated text-primary"></i></span>
                                <input type="text" name="token" class="form-control fw-bold font-mono text-uppercase text-center" placeholder="EV001A" required autofocus autocomplete="off">
                            </div>
                            <div class="form-text text-center mt-2">Masukkan kode token unik atau scan QR dari kartu pemilih Anda.</div>
                        </div>
                        <button type="submit" class="btn btn-aurora btn-lg w-100 fw-bold rounded-4">
                            MASUK BILIK SUARA <i class="bi bi-arrow-right-circle ms-1"></i>
                        </button>
                    </form>
                <?php else: ?>
                    <form action="login_rfid.php" method="POST">
                        <div class="text-center mb-3">
                            <div class="d-inline-flex align-items-center justify-content-center bg-success bg-opacity-10 text-success rounded-circle p-3 rfid-pulse mb-2">
                                <i class="bi bi-wifi fs-2"></i>
                            </div>
                            <p class="small text-muted mb-0">Tempelkan Kartu Pelajar / RFID pada Reader</p>
                        </div>
                        <div class="mb-3">
                            <div class="input-group input-group-lg">
                                <span class="input-group-text"><i class="bi bi-upc-scan text-success"></i></span>
                                <input type="text" name="rfid_uid" class="form-control fw-bold font-mono text-uppercase text-center rfid-autofocus" placeholder="Menunggu scan UID..." required autofocus autocomplete="off">
                            </div>
                            <div class="form-text text-center mt-2">Simulasi UID: <code>A1B2C3D4</code> lalu tekan Enter.</div>
                        </div>
                        <button type="submit" class="btn btn-emerald-glow btn-lg w-100 fw-bold rounded-4">
                            VERIFIKASI KARTU RFID <i class="bi bi-check2-circle ms-1"></i>
                        </button>
                    </form>
                <?php endif; ?>

                <hr class="my-4">
                <div class="d-flex justify-content-between align-items-center small text-muted">
                    <span><i class="bi bi-shield-check text-success me-1"></i>LUBER &amp; JURDIL</span>
                    <span>1 Siswa = 1 Suara</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Detail Profil Kandidat -->
<div class="modal fade" id="modalDetailKandidat" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content candidate-detail-modal border-0 rounded-4 shadow-lg">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold">Profil Pasangan Calon</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4 pt-0">
                <div class="candidate-detail-profile">
                    <img id="detFoto" src="" width="88" height="88" class="rounded-4 shadow-sm" style="object-fit: cover;">
                    <div>
                        <span class="badge btn-aurora rounded-pill mb-1" id="detNomor">NO. 01</span>
                        <h4 class="candidate-detail-name fw-bold mb-0" id="detNama"></h4>
                        <div class="text-muted small" id="detWakil"></div>
                        <div class="candidate-detail-slogan small fw-semibold mt-1" id="detSlogan"></div>
                    </div>
                </div>
                <div class="candidate-detail-copy candidate-detail-vision">
                    <h6><i class="bi bi-bullseye"></i> Visi</h6>
                    <p id="detVisi"></p>
                </div>
                <div class="candidate-detail-copy candidate-detail-mission">
                    <h6><i class="bi bi-list-check"></i> Misi</h6>
                    <p id="detMisi"></p>
                </div>
                <div class="candidate-detail-copy candidate-detail-program" id="detProgramWrap">
                    <h6><i class="bi bi-stars"></i> Program Unggulan</h6>
                    <p id="detProgram"></p>
                </div>
            </div>
        </div>
    </div>
</div>

<footer class="text-center text-white-50 small mt-4">
    &copy; <?= date('Y') ?> E-Voting Sekolah &bull; Digital Democracy System
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/app.js"></script>
<script>
document.querySelectorAll('.btn-detail-kandidat').forEach(btn => {
    btn.addEventListener('click', function () {
        document.getElementById('detNomor').textContent = 'NOMOR URUT ' + this.dataset.nomor;
        document.getElementById('detNama').textContent = this.dataset.nama + ' (' + this.dataset.kelas + ')';
        document.getElementById('detWakil').textContent = this.dataset.wakil ? ('Wakil: ' + this.dataset.wakil) : '';
        document.getElementById('detSlogan').textContent = this.dataset.slogan ? ('"' + this.dataset.slogan + '"') : '';
        document.getElementById('detVisi').textContent = this.dataset.visi;
        document.getElementById('detMisi').textContent = this.dataset.misi;
        document.getElementById('detFoto').src = this.dataset.foto;
        const progWrap = document.getElementById('detProgramWrap');
        if (this.dataset.program) {
            progWrap.style.display = '';
            document.getElementById('detProgram').textContent = this.dataset.program;
        } else {
            progWrap.style.display = 'none';
        }
    });
});
</script>
<?php if (isset($_GET['voted'])): ?>
<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.9.3/dist/confetti.browser.min.js"></script>
<script>
    confetti({ particleCount: 110, spread: 80, origin: { y: 0.6 } });
</script>
<?php endif; ?>
</body>
</html>

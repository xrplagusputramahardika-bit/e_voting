<?php
require '../koneksi.php';
if (!isset($_SESSION['admin_id'])) { header("Location: ../login_admin.php"); exit; }

$active = 'dashboard';
$page_title = 'Dashboard Monitoring';
$load_chartjs = true;

$total_pemilih  = (int)$conn->query("SELECT COUNT(*) AS jml FROM voters")->fetch_assoc()['jml'];
$sudah_memilih  = (int)$conn->query("SELECT COUNT(*) AS jml FROM voters WHERE status_memilih = 1")->fetch_assoc()['jml'];
$belum_memilih  = $total_pemilih - $sudah_memilih;
$total_suara    = (int)$conn->query("SELECT COUNT(*) AS jml FROM votes")->fetch_assoc()['jml'];
$total_kandidat = (int)$conn->query("SELECT COUNT(*) AS jml FROM candidates")->fetch_assoc()['jml'];
$partisipasi    = $total_pemilih > 0 ? round(($sudah_memilih / $total_pemilih) * 100, 1) : 0;

$kelas_labels = [];
$kelas_sudah  = [];
$kelas_belum  = [];
$q_kelas = $conn->query("SELECT kelas, COUNT(*) AS total, SUM(status_memilih = 1) AS sudah FROM voters GROUP BY kelas ORDER BY kelas ASC");
while ($rk = $q_kelas->fetch_assoc()) {
    $kelas_labels[] = $rk['kelas'];
    $s = (int)$rk['sudah'];
    $t = (int)$rk['total'];
    $kelas_sudah[] = $s;
    $kelas_belum[] = max(0, $t - $s);
}

$recent_voters = $conn->query("
    SELECT v.nama, v.kelas, vt.created_at 
    FROM votes vt 
    JOIN voters v ON vt.voter_id = v.id 
    ORDER BY vt.created_at DESC LIMIT 6
");

$logs = [];
if (is_db_v2($conn)) {
    $q_log = $conn->query("SELECT * FROM activity_logs ORDER BY created_at DESC LIMIT 6");
    while ($l = $q_log->fetch_assoc()) {
        $logs[] = $l;
    }
}

require '_header.php';
?>

<div class="aurora-banner spotlight-card p-4 mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-2" style="background: rgba(255,255,255,0.08); font-size: 0.75rem;">
                <span class="rounded-circle bg-success d-inline-block" style="width:8px;height:8px;"></span>
                <span class="text-white-50">Monitoring Real-Time &bull; <?= htmlspecialchars($settings['tahun_ajaran']) ?></span>
            </div>
            <h4 class="fw-bold mb-1 text-white"><?= htmlspecialchars($settings['nama_pemilihan']) ?></h4>
            <p class="text-white-50 small mb-0">Pantau partisipasi pemilih per kelas, log suara masuk, dan status bilik suara secara langsung.</p>
        </div>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <div class="form-check form-switch rounded-pill px-3 py-2 m-0 d-flex align-items-center gap-2" style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.12);">
                <input class="form-check-input m-0" type="checkbox" id="liveRefreshSwitch" checked>
                <label class="form-check-label small fw-semibold text-white" for="liveRefreshSwitch">Live Auto-Refresh</label>
            </div>
            <span class="badge font-mono px-3 py-2 rounded-pill" style="background: rgba(6, 182, 212, 0.2); color: #67e8f9;" id="lastUpdated">Update: <?= date('H:i:s') ?></span>
        </div>
    </div>
</div>

<!-- KPI Cards -->
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card spotlight-card p-3 p-md-4 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small fw-semibold">TOTAL PEMILIH</div>
                    <h2 class="fw-bold mb-0 mt-1 font-mono" id="kpiTotal" data-count-to="<?= $total_pemilih ?>"><?= $total_pemilih ?></h2>
                </div>
                <div class="kpi-icon kpi-icon-indigo">
                    <i class="bi bi-people"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card spotlight-card p-3 p-md-4 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small fw-semibold">SUDAH MEMILIH</div>
                    <h2 class="fw-bold text-success mb-0 mt-1 font-mono" id="kpiSudah" data-count-to="<?= $sudah_memilih ?>"><?= $sudah_memilih ?></h2>
                </div>
                <div class="kpi-icon kpi-icon-emerald">
                    <i class="bi bi-check-circle"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card spotlight-card p-3 p-md-4 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small fw-semibold">BELUM MEMILIH</div>
                    <h2 class="fw-bold text-warning mb-0 mt-1 font-mono" id="kpiBelum" data-count-to="<?= $belum_memilih ?>"><?= $belum_memilih ?></h2>
                </div>
                <div class="kpi-icon kpi-icon-amber">
                    <i class="bi bi-hourglass-split"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card spotlight-card p-3 p-md-4 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small fw-semibold">PARTISIPASI</div>
                    <h2 class="fw-bold text-gradient mb-0 mt-1 font-mono"><span id="kpiPartisipasi" data-count-to="<?= $partisipasi ?>"><?= $partisipasi ?></span>%</h2>
                </div>
                <div class="kpi-icon kpi-icon-cyan">
                    <i class="bi bi-pie-chart"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="modern-card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-bar-chart-line text-primary me-2"></i>Partisipasi Pemilih per Kelas</h6>
                <span class="small text-muted" id="progressText"><?= $sudah_memilih ?> dari <?= $total_pemilih ?> siswa</span>
            </div>
            <div class="progress rounded-pill mb-4" style="height: 14px;">
                <div class="progress-bar progress-bar-striped progress-bar-animated progress-aurora" id="progressBar" style="width: <?= $partisipasi ?>%"></div>
            </div>
            <div style="height: 260px;">
                <canvas id="chartKelas"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="modern-card p-4 h-100 d-flex flex-column">
            <h6 class="fw-bold mb-3"><i class="bi bi-clock-history text-success me-2"></i>Suara Masuk Terbaru</h6>
            <?php if ($recent_voters->num_rows === 0): ?>
                <div class="text-center text-muted py-5 my-auto">
                    <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                    Belum ada suara yang masuk.
                </div>
            <?php else: ?>
                <ul class="list-group list-group-flush">
                    <?php while ($rv = $recent_voters->fetch_assoc()): ?>
                    <li class="list-group-item bg-transparent px-0 d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fw-bold small"><?= htmlspecialchars($rv['nama']) ?></div>
                            <div class="text-muted" style="font-size: 0.75rem;"><?= htmlspecialchars($rv['kelas']) ?></div>
                        </div>
                        <span class="badge bg-success-subtle text-success rounded-pill font-mono">
                            <i class="bi bi-check2 me-1"></i><?= date('H:i', strtotime($rv['created_at'])) ?>
                        </span>
                    </li>
                    <?php endwhile; ?>
                </ul>
            <?php endif; ?>

            <div class="mt-auto pt-3 d-grid gap-2">
                <a href="pemilih.php" class="btn btn-outline-primary btn-sm rounded-3 fw-semibold">
                    <i class="bi bi-person-vcard me-1"></i> Kelola Pemilih &amp; Cetak Kartu
                </a>
                <a href="hasil.php" class="btn btn-aurora btn-sm rounded-pill fw-semibold">
                    <i class="bi bi-graph-up-arrow me-1"></i> Buka Quick Count (<?= $total_kandidat ?> Kandidat)
                </a>
            </div>
        </div>
    </div>
</div>

<?php if (!empty($logs)): ?>
<div class="modern-card p-4">
    <h6 class="fw-bold mb-3"><i class="bi bi-activity text-info me-2"></i>Audit Log Aktivitas Terbaru</h6>
    <div class="table-responsive">
        <table class="table table-sm align-middle mb-0">
            <thead>
                <tr class="text-muted small">
                    <th>Waktu</th>
                    <th>Aktor</th>
                    <th>Aksi</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($logs as $lg): ?>
                <tr>
                    <td class="font-mono small text-muted"><?= date('d/m H:i:s', strtotime($lg['created_at'])) ?></td>
                    <td><span class="badge bg-body-secondary text-body"><?= htmlspecialchars($lg['actor_name']) ?></span></td>
                    <td class="fw-semibold small"><?= htmlspecialchars($lg['action']) ?></td>
                    <td class="small text-muted"><?= htmlspecialchars($lg['details']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<script>
const ctxKelas = document.getElementById('chartKelas');
const chartKelas = new Chart(ctxKelas, {
    type: 'bar',
    data: {
        labels: <?= json_encode($kelas_labels) ?>,
        datasets: [
            {
                label: 'Sudah Memilih',
                data: <?= json_encode($kelas_sudah) ?>,
                backgroundColor: '#10b981',
                borderRadius: 6
            },
            {
                label: 'Belum Memilih',
                data: <?= json_encode($kelas_belum) ?>,
                backgroundColor: '#cbd5e1',
                borderRadius: 6
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            x: { stacked: true },
            y: { stacked: true, beginAtZero: true, ticks: { stepSize: 1 } }
        }
    }
});

setInterval(() => {
    const sw = document.getElementById('liveRefreshSwitch');
    if (!sw || !sw.checked) return;

    fetch('api_stats.php')
        .then(r => r.ok ? r.json() : null)
        .then(data => {
            if (!data) return;
            document.getElementById('kpiTotal').textContent = data.total_pemilih;
            document.getElementById('kpiSudah').textContent = data.sudah_memilih;
            document.getElementById('kpiBelum').textContent = data.belum_memilih;
            document.getElementById('kpiPartisipasi').textContent = data.partisipasi;
            document.getElementById('progressBar').style.width = data.partisipasi + '%';
            document.getElementById('progressText').textContent = data.sudah_memilih + ' dari ' + data.total_pemilih + ' siswa';
            document.getElementById('lastUpdated').textContent = 'Update: ' + data.timestamp;

            if (data.kelas_stats) {
                chartKelas.data.labels = data.kelas_stats.map(x => x.kelas);
                chartKelas.data.datasets[0].data = data.kelas_stats.map(x => x.sudah);
                chartKelas.data.datasets[1].data = data.kelas_stats.map(x => Math.max(0, x.total - x.sudah));
                chartKelas.update('none');
            }
        })
        .catch(() => {});
}, 10000);
</script>

<?php require '_footer.php'; ?>

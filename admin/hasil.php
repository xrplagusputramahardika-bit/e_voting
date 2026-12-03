<?php
require '../koneksi.php';
if (!isset($_SESSION['admin_id'])) { header("Location: ../login_admin.php"); exit; }

$active = 'hasil';
$page_title = 'Quick Count & Hasil';
$load_chartjs = true;
$settings = get_settings($conn);
$status = $settings['status_pemilihan'] ?? 'ditutup';
$allow_live = !empty($settings['tampilkan_live_count']);
$can_view = ($status === 'ditutup') || $allow_live;

$hasil = [];
$total_suara = 0;
$pemenang = null;
$max_suara = -1;

if ($can_view) {
    $query = $conn->query("
        SELECT c.id, c.nomor_urut, c.nama, c.wakil_nama, c.kelas, c.foto, c.warna_tema, COUNT(v.id) AS jumlah_suara
        FROM candidates c
        LEFT JOIN votes v ON c.id = v.candidate_id
        GROUP BY c.id
        ORDER BY c.nomor_urut ASC
    ");

    while ($row = $query->fetch_assoc()) {
        $row['jumlah_suara'] = (int)$row['jumlah_suara'];
        $hasil[] = $row;
        $total_suara += $row['jumlah_suara'];
        if ($row['jumlah_suara'] > $max_suara && $row['jumlah_suara'] > 0) {
            $max_suara = $row['jumlah_suara'];
            $pemenang = $row;
        }
    }
}

require '_header.php';
?>

<?php if (!$can_view): ?>
    <div class="modern-card p-5 text-center my-4">
        <div class="d-inline-flex align-items-center justify-content-center mx-auto bg-warning bg-opacity-10 text-warning rounded-circle p-4 mb-3">
            <i class="bi bi-shield-lock-fill fs-1"></i>
        </div>
        <h3 class="fw-bold">Quick Count Masih Terkunci</h3>
        <p class="text-muted mx-auto" style="max-width: 520px;">
            Sesuai prosedur netralitas E-Voting, hasil perolehan suara dikunci selama pemilihan berlangsung. Tutup pemilihan atau aktifkan <em>Live Count</em> di halaman Pengaturan.
        </p>
        <a href="pengaturan.php" class="btn btn-primary btn-lg fw-semibold rounded-3 px-4">
            <i class="bi bi-sliders me-1"></i> Ke Pengaturan Pemilihan
        </a>
    </div>
<?php else: ?>
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h4 class="fw-bold mb-0">
                <?= $status === 'dibuka' ? 'Live Quick Count (Sementara)' : 'Hasil Akhir Pemilihan' ?>
            </h4>
            <p class="text-muted small mb-0">
                <?= htmlspecialchars($settings['nama_pemilihan']) ?> &bull; Total Suara Sah: <strong><?= $total_suara ?> Suara</strong>
            </p>
        </div>
        <button onclick="window.print()" class="btn btn-outline-dark btn-sm rounded-3 no-print">
            <i class="bi bi-printer me-1"></i> Cetak Berita Acara
        </button>
    </div>

    <?php if ($pemenang): ?>
    <div class="aurora-podium spotlight-card p-4 mb-4">
        <div class="d-flex flex-wrap align-items-center gap-4">
            <img src="../uploads/kandidat/<?= htmlspecialchars($pemenang['foto']) ?>" width="94" height="94" class="rounded-circle border border-3 border-white shadow-lg" style="object-fit: cover;">
            <div>
                <span class="badge bg-warning text-dark fw-bold rounded-pill px-3 py-1 mb-2"><i class="bi bi-trophy-fill me-1"></i>PEROLEHAN SUARA TERTINGGI</span>
                <h3 class="fw-bold mb-1 text-white">
                    No. Urut <?= $pemenang['nomor_urut'] ?> — <?= htmlspecialchars($pemenang['nama']) ?>
                    <?= !empty($pemenang['wakil_nama']) ? ' &amp; ' . htmlspecialchars($pemenang['wakil_nama']) : '' ?>
                </h3>
                <p class="mb-0 text-white-50">
                    <?= htmlspecialchars($pemenang['kelas']) ?> &bull; Meraih <strong class="text-white"><?= $pemenang['jumlah_suara'] ?> Suara</strong>
                    (<?= $total_suara > 0 ? round(($pemenang['jumlah_suara'] / $total_suara) * 100, 1) : 0 ?>%)
                </p>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <div class="row g-4 mb-4">
        <div class="col-lg-7">
            <div class="modern-card h-100 overflow-hidden">
                <div class="p-3 border-bottom fw-bold">Rincian Perolehan Suara</div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr class="text-muted small">
                                <th class="ps-3">No</th>
                                <th>Kandidat</th>
                                <th>Suara</th>
                                <th class="pe-3">Persentase</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($hasil as $h):
                                $persen = $total_suara > 0 ? round(($h['jumlah_suara'] / $total_suara) * 100, 1) : 0;
                                $color = !empty($h['warna_tema']) ? $h['warna_tema'] : '#2563eb';
                            ?>
                            <tr>
                                <td class="ps-3 fw-bold font-mono"><?= str_pad($h['nomor_urut'], 2, '0', STR_PAD_LEFT) ?></td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="../uploads/kandidat/<?= htmlspecialchars($h['foto']) ?>" width="44" height="44" class="rounded-circle" style="object-fit: cover;">
                                        <div>
                                            <div class="fw-bold small">
                                                <?= htmlspecialchars($h['nama']) ?>
                                                <?= !empty($h['wakil_nama']) ? ' &amp; ' . htmlspecialchars($h['wakil_nama']) : '' ?>
                                            </div>
                                            <div class="text-muted" style="font-size: 0.75rem;"><?= htmlspecialchars($h['kelas']) ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="fw-bold fs-5 font-mono"><?= $h['jumlah_suara'] ?></td>
                                <td class="pe-3" style="min-width: 140px;">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="progress flex-grow-1" style="height: 8px;">
                                            <div class="progress-bar" style="width: <?= $persen ?>%; background-color: <?= htmlspecialchars($color) ?>;"></div>
                                        </div>
                                        <span class="small fw-bold font-mono"><?= $persen ?>%</span>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="modern-card p-4 h-100">
                <h6 class="fw-bold mb-3">Proporsi Suara (Doughnut)</h6>
                <div style="height: 260px;">
                    <canvas id="grafikDonut"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="modern-card p-4">
        <h6 class="fw-bold mb-3">Grafik Batang Perolehan Suara</h6>
        <div style="height: 260px;">
            <canvas id="grafikBar"></canvas>
        </div>
    </div>

    <script>
    const labels = <?= json_encode(array_map(fn($x) => 'No. ' . $x['nomor_urut'] . ' - ' . $x['nama'], $hasil)) ?>;
    const counts = <?= json_encode(array_column($hasil, 'jumlah_suara')) ?>;
    const colors = <?= json_encode(array_map(fn($x) => !empty($x['warna_tema']) ? $x['warna_tema'] : '#2563eb', $hasil)) ?>;

    new Chart(document.getElementById('grafikDonut'), {
        type: 'doughnut',
        data: {
            labels: labels,
            datasets: [{ data: counts, backgroundColor: colors, borderWidth: 0 }]
        },
        options: { responsive: true, maintainAspectRatio: false, cutout: '62%' }
    });

    new Chart(document.getElementById('grafikBar'), {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Jumlah Suara',
                data: counts,
                backgroundColor: colors,
                borderRadius: 10
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
        }
    });
    </script>
<?php endif; ?>

<?php require '_footer.php'; ?>

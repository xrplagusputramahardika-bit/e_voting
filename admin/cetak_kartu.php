<?php
require '../koneksi.php';
if (!isset($_SESSION['admin_id'])) { header("Location: ../login_admin.php"); exit; }

$settings = get_settings($conn);
$voters = $conn->query("SELECT * FROM voters ORDER BY kelas ASC, nama ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Kartu Pemilih | E-Voting Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <style>
        body { background: #f1f5f9; font-family: system-ui, -apple-system, sans-serif; }
        .voter-card {
            background: #fff;
            border: 1px dashed #94a3b8;
            border-radius: 12px;
            padding: 14px;
            page-break-inside: avoid;
        }
        .token-box {
            font-family: monospace;
            font-size: 1.15rem;
            font-weight: 800;
            letter-spacing: 2px;
            background: #eff6ff;
            color: #1d4ed8;
            padding: 4px 10px;
            border-radius: 6px;
            display: inline-block;
        }
        @media print {
            body { background: #fff; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <div>
            <h4 class="fw-bold mb-0">Cetak Kartu Pemilih (Token &amp; QR)</h4>
            <p class="text-muted small mb-0"><?= htmlspecialchars($settings['nama_pemilihan']) ?></p>
        </div>
        <div class="d-flex gap-2">
            <a href="pemilih.php" class="btn btn-light border">Kembali</a>
            <button onclick="window.print()" class="btn btn-primary fw-semibold">
                <i class="bi bi-printer me-1"></i> Cetak Semua Kartu
            </button>
        </div>
    </div>

    <div class="row g-3">
        <?php while ($v = $voters->fetch_assoc()): ?>
        <div class="col-md-6 col-lg-4">
            <div class="voter-card d-flex align-items-center justify-content-between gap-3">
                <div>
                    <div class="text-uppercase text-primary fw-bold" style="font-size: 0.68rem;">KARTU PEMILIH E-VOTING</div>
                    <div class="fw-bold fs-6 mt-1"><?= htmlspecialchars($v['nama']) ?></div>
                    <div class="text-muted small mb-2"><?= htmlspecialchars($v['kelas']) ?> <?= !empty($v['nis']) ? '&bull; ' . htmlspecialchars($v['nis']) : '' ?></div>
                    <div class="token-box"><?= htmlspecialchars($v['token']) ?></div>
                </div>
                <div class="qr-box flex-shrink-0" data-token="<?= htmlspecialchars($v['token']) ?>"></div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<script>
document.querySelectorAll('.qr-box').forEach(el => {
    new QRCode(el, {
        text: el.dataset.token,
        width: 72,
        height: 72,
        correctLevel: QRCode.CorrectLevel.M
    });
});
</script>
</body>
</html>

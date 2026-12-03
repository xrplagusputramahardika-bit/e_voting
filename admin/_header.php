<?php
if (!isset($conn)) {
    require '../koneksi.php';
}
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login_admin.php");
    exit;
}

$settings = get_settings($conn);
$election_open = is_election_open($settings);
$db_v2_ready = is_db_v2($conn);
$page_title = $page_title ?? 'Panel Admin | E-Voting';
$active = $active ?? 'dashboard';

$cnt_cand = (int)($conn->query("SELECT COUNT(*) AS j FROM candidates")->fetch_assoc()['j'] ?? 0);
$cnt_voter = (int)($conn->query("SELECT COUNT(*) AS j FROM voters")->fetch_assoc()['j'] ?? 0);
$is_data_active = in_array($active, ['kandidat', 'pemilih'], true);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title) ?> | E-Voting Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    <?php if (!empty($load_chartjs)): ?>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <?php endif; ?>
    <script>
        (function(){
            const t = localStorage.getItem('evoting_theme') || 'light';
            document.documentElement.setAttribute('data-bs-theme', t);
        })();
    </script>
</head>
<body>
<div class="admin-wrapper">
    <!-- Floating Oval / Semi-Pill Sidebar Desktop -->
    <aside class="admin-sidebar no-print" id="adminSidebar">
        <div class="sidebar-dots">
            <span class="sidebar-dot red"></span>
            <span class="sidebar-dot yellow"></span>
            <span class="sidebar-dot green"></span>
        </div>

        <div class="brand d-flex align-items-center gap-2">
            <div class="sidebar-avatar">
                <?= strtoupper(substr($_SESSION['admin_user'] ?? 'A', 0, 1)) ?>
            </div>
            <div class="sidebar-text overflow-hidden">
                <div class="text-white-50" style="font-size: 0.72rem;">Hello &#x1F44B;</div>
                <div class="fw-bold text-white text-truncate small"><?= htmlspecialchars($_SESSION['admin_nama'] ?? $_SESSION['admin_user']) ?></div>
            </div>
            <button type="button" class="sidebar-toggle-edge" id="sidebarToggleBtn" title="Ciutkan / Lebarkan Sidebar">
                <i class="bi bi-chevron-left"></i>
            </button>
        </div>

        <nav class="sidebar-nav-scroll" aria-label="Navigasi admin">
            <div class="sidebar-section-label" aria-hidden="true">Ringkasan</div>
            <div class="nav-item-wrap">
                <a class="nav-link <?= $active === 'dashboard' ? 'active' : '' ?>" href="dashboard.php" title="Dashboard" <?= $active === 'dashboard' ? 'aria-current="page"' : '' ?>>
                    <i class="bi bi-grid-1x2-fill"></i>
                    <span class="sidebar-text">Dashboard</span>
                </a>
            </div>

            <div class="sidebar-section-label" aria-hidden="true">Kelola Data</div>
            <div class="nav-item-wrap">
                <a class="nav-link <?= $is_data_active ? 'active' : '' ?>" href="#submenuData" data-submenu-toggle title="Data Pemilihan" aria-expanded="<?= $is_data_active ? 'true' : 'false' ?>">
                    <i class="bi bi-layers-fill"></i>
                    <span class="sidebar-text">Data Pemilihan</span>
                    <i class="bi bi-chevron-down ms-auto small sidebar-chevron"></i>
                </a>
                <div class="sidebar-submenu <?= $is_data_active ? '' : 'is-hidden' ?>" id="submenuData" aria-hidden="<?= $is_data_active ? 'false' : 'true' ?>">
                    <a class="sub-link <?= $active === 'kandidat' ? 'active' : '' ?>" href="kandidat.php" <?= $active === 'kandidat' ? 'aria-current="page"' : '' ?>>
                        <span>Kandidat</span>
                        <span class="sidebar-badge"><?= $cnt_cand ?></span>
                    </a>
                    <a class="sub-link <?= $active === 'pemilih' ? 'active' : '' ?>" href="pemilih.php" <?= $active === 'pemilih' ? 'aria-current="page"' : '' ?>>
                        <span>Pemilih &amp; RFID</span>
                        <span class="sidebar-badge"><?= $cnt_voter ?></span>
                    </a>
                    <a class="sub-link" href="cetak_kartu.php" target="_blank">
                        <span>Cetak Kartu QR</span>
                        <i class="bi bi-box-arrow-up-right small opacity-75"></i>
                    </a>
                </div>
            </div>

            <div class="sidebar-section-label" aria-hidden="true">Sistem</div>
            <div class="nav-item-wrap">
                <a class="nav-link <?= $active === 'hasil' ? 'active' : '' ?>" href="hasil.php" title="Quick Count" <?= $active === 'hasil' ? 'aria-current="page"' : '' ?>>
                    <i class="bi bi-bar-chart-fill"></i>
                    <span class="sidebar-text">Quick Count</span>
                </a>
            </div>

            <div class="nav-item-wrap">
                <a class="nav-link <?= $active === 'pengaturan' ? 'active' : '' ?>" href="pengaturan.php" title="Pengaturan" <?= $active === 'pengaturan' ? 'aria-current="page"' : '' ?>>
                    <i class="bi bi-sliders"></i>
                    <span class="sidebar-text">Pengaturan</span>
                </a>
            </div>

            <div class="nav-item-wrap">
                <a class="nav-link" href="../index.php" target="_blank" title="Portal Pemilih">
                    <i class="bi bi-box-arrow-up-right"></i>
                    <span class="sidebar-text">Portal Pemilih</span>
                </a>
            </div>

            <div class="nav-item-wrap">
                <a class="nav-link sidebar-logout" href="../logout.php" title="Keluar">
                    <i class="bi bi-box-arrow-right"></i>
                    <span class="sidebar-text">Keluar</span>
                </a>
            </div>
        </nav>

        <!-- Bottom Quick Action Box -->
        <div class="sidebar-quick-box">
            <a href="pemilih.php" class="sidebar-quick-btn mb-2" title="Kelola Pemilih" aria-label="Kelola pemilih">
                <i class="bi bi-plus-lg"></i>
            </a>
            <div class="sidebar-quick-text">
                <div class="text-white fw-semibold" style="font-size: 0.78rem;">Tambah Pemilih</div>
                <div class="text-white-50" style="font-size: 0.68rem;">Kelola token &amp; RFID</div>
            </div>
        </div>
    </aside>

    <!-- Offcanvas Sidebar Mobile -->
    <div class="offcanvas offcanvas-start bg-dark text-white no-print" tabindex="-1" id="mobileSidebar" style="width: 260px;">
        <div class="offcanvas-header border-bottom border-secondary border-opacity-25">
            <h5 class="offcanvas-title fw-bold"><i class="bi bi-shield-check text-primary me-2"></i>E-VOTING</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body p-2 d-flex flex-column">
            <a class="nav-link text-white py-2 px-3 rounded-pill mb-1 <?= $active === 'dashboard' ? 'btn-aurora' : '' ?>" href="dashboard.php"><i class="bi bi-grid-1x2-fill me-2"></i>Dashboard</a>
            <a class="nav-link text-white py-2 px-3 rounded-pill mb-1 <?= $active === 'kandidat' ? 'btn-aurora' : '' ?>" href="kandidat.php"><i class="bi bi-people-fill me-2"></i>Kandidat</a>
            <a class="nav-link text-white py-2 px-3 rounded-pill mb-1 <?= $active === 'pemilih' ? 'btn-aurora' : '' ?>" href="pemilih.php"><i class="bi bi-person-vcard-fill me-2"></i>Pemilih &amp; RFID</a>
            <a class="nav-link text-white py-2 px-3 rounded-pill mb-1 <?= $active === 'hasil' ? 'btn-aurora' : '' ?>" href="hasil.php"><i class="bi bi-bar-chart-fill me-2"></i>Quick Count</a>
            <a class="nav-link text-white py-2 px-3 rounded-pill mb-1 <?= $active === 'pengaturan' ? 'btn-aurora' : '' ?>" href="pengaturan.php"><i class="bi bi-sliders me-2"></i>Pengaturan</a>
            <hr class="border-secondary">
            <a href="../logout.php" class="btn btn-outline-danger btn-sm rounded-pill mt-auto"><i class="bi bi-box-arrow-right me-1"></i>Keluar</a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="admin-main">
        <header class="admin-topbar d-flex align-items-center justify-content-between gap-3 no-print">
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-outline-secondary btn-sm d-lg-none rounded-3" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <div>
                    <h6 class="fw-bold mb-0"><?= htmlspecialchars($page_title) ?></h6>
                    <div class="text-muted d-none d-sm-block" style="font-size: 0.75rem;"><?= htmlspecialchars($settings['nama_pemilihan']) ?> (<?= htmlspecialchars($settings['tahun_ajaran']) ?>)</div>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2">
                <button type="button" class="cmd-trigger-btn d-none d-md-inline-flex" data-bs-toggle="modal" data-bs-target="#commandPaletteModal">
                    <i class="bi bi-search"></i>
                    <span>Cari cepat...</span>
                    <span class="cmd-kbd">Ctrl K</span>
                </button>
                <span class="badge rounded-pill px-3 py-2 <?= $election_open ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-danger-subtle text-danger border border-danger-subtle' ?>">
                    <i class="bi bi-circle-fill me-1" style="font-size: 0.55rem;"></i>
                    <?= $election_open ? 'Pemilihan Dibuka' : 'Pemilihan Ditutup' ?>
                </span>
                <button type="button" class="theme-toggle-btn" data-theme-toggle title="Ganti Tema Terang/Gelap">
                    <i class="bi bi-moon-stars-fill" data-theme-icon></i>
                </button>
            </div>
        </header>

        <main class="p-3 p-md-4 flex-grow-1">
            <?php if (!$db_v2_ready): ?>
                <div class="alert alert-warning border-0 rounded-4 shadow-sm d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4 no-print">
                    <div>
                        <i class="bi bi-database-exclamation me-1"></i>
                        <strong>Database perlu disesuaikan ke v2.0!</strong> Beberapa kolom &amp; tabel baru belum tersedia.
                    </div>
                    <a href="../database/migrate.php" class="btn btn-warning btn-sm fw-bold rounded-3">
                        <i class="bi bi-magic me-1"></i> Sinkronkan Database Sekarang
                    </a>
                </div>
            <?php endif; ?>

<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php?pesan=belum_login");
    exit;
}

$total_umkm = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM umkm"));
$total_kategori = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM kategori"));
$total_produk = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM produk"));
$produk_menunggu = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM produk WHERE status='menunggu'"));
$produk_aktif = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM produk WHERE status='aktif'"));
$produk_ditolak = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM produk WHERE status='ditolak'"));

$produk_terbaru = mysqli_query($koneksi, "
    SELECT 
        produk.*, 
        umkm.nama_umkm, 
        kategori.nama_kategori
    FROM produk
    JOIN umkm ON produk.id_umkm = umkm.id_umkm
    JOIN kategori ON produk.id_kategori = kategori.id_kategori
    ORDER BY produk.id_produk DESC
    LIMIT 5
");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Dashboard Admin WARUNGKU">
    <title>Dashboard Admin | WARUNGKU</title>

    <link rel="stylesheet" href="../template/adminhmd/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../template/adminhmd/assets/vendors/bootstrap-icons/bootstrap-icons.css">
    <link rel="stylesheet" href="../template/adminhmd/assets/css/style.css">

    <style>
        :root {
            --wk-green-dark: #064e3b;
            --wk-green-main: #15803d;
            --wk-green-hover: #166534;
            --wk-green-soft: #22c55e;
            --wk-green-light: #dcfce7;
            --wk-green-pale: #f0fdf4;
            --wk-green-border: #bbf7d0;
            --wk-white: #ffffff;
            --wk-text-dark: #064e3b;
            --wk-text-normal: #14532d;
            --wk-text-muted: #166534;
        }

        body {
            background: var(--wk-green-pale) !important;
            color: var(--wk-text-dark) !important;
        }

        .admin-main,
        .dashboard-content {
            background: var(--wk-green-pale) !important;
            color: var(--wk-text-dark) !important;
        }

        /* ================= SIDEBAR ================= */
        .admin-sidebar {
            background: linear-gradient(180deg, #064e3b 0%, #14532d 55%, #166534 100%) !important;
            border-right: none !important;
        }

        .sidebar-header {
            border-bottom: 1px solid rgba(255, 255, 255, 0.18) !important;
        }

        .brand-icon {
            background: rgba(255, 255, 255, 0.18) !important;
            color: #ffffff !important;
        }

        .brand-title,
        .brand-subtitle,
        .sidebar-user strong,
        .sidebar-user small,
        .sidebar-footer-text {
            color: #ffffff !important;
            opacity: 1 !important;
        }

        .sidebar-footer {
            border-top: 1px solid rgba(255, 255, 255, 0.18) !important;
        }

        .sidebar-nav .nav-link {
            color: rgba(255, 255, 255, 0.85) !important;
            opacity: 1 !important;
        }

        .sidebar-nav .nav-link .nav-icon,
        .sidebar-nav .nav-link .nav-text {
            color: rgba(255, 255, 255, 0.85) !important;
            opacity: 1 !important;
        }

        .sidebar-nav .nav-link:hover {
            background: rgba(255, 255, 255, 0.14) !important;
            color: #ffffff !important;
        }

        .sidebar-nav .nav-link:hover .nav-icon,
        .sidebar-nav .nav-link:hover .nav-text {
            color: #ffffff !important;
        }

        .sidebar-nav .nav-link.active {
            background: #ffffff !important;
            color: var(--wk-green-dark) !important;
            box-shadow: 0 10px 25px rgba(6, 78, 59, 0.28) !important;
        }

        .sidebar-nav .nav-link.active .nav-icon,
        .sidebar-nav .nav-link.active .nav-text {
            color: var(--wk-green-dark) !important;
            font-weight: 700 !important;
        }

        .status-dot,
        .notification-dot {
            background: #86efac !important;
        }

        /* ================= NAVBAR ================= */
        .admin-navbar {
            background: #ffffff !important;
            border-bottom: 1px solid #bbf7d0 !important;
            box-shadow: 0 8px 28px rgba(6, 78, 59, 0.08) !important;
        }

        .search-input {
            background: #ffffff !important;
            border-color: #bbf7d0 !important;
            color: var(--wk-text-dark) !important;
        }

        .search-input::placeholder {
            color: #166534 !important;
            opacity: 0.75 !important;
        }

        .search-input:focus,
        .form-control:focus {
            border-color: var(--wk-green-main) !important;
            box-shadow: 0 0 0 0.2rem rgba(21, 128, 61, 0.16) !important;
        }

        .icon-button,
        .profile-button {
            background: #ffffff !important;
            color: var(--wk-green-dark) !important;
            border: 1px solid #bbf7d0 !important;
        }

        .icon-button i,
        .profile-button,
        .profile-name {
            color: var(--wk-green-dark) !important;
            opacity: 1 !important;
        }

        .profile-button:hover,
        .icon-button:hover {
            background: var(--wk-green-light) !important;
            color: var(--wk-green-dark) !important;
        }

        /* ================= TEXT FIX ================= */
        h1,
        h2,
        h3,
        h4,
        h5,
        h6,
        p,
        span,
        small,
        label,
        td,
        th,
        .text-muted,
        .section-title,
        .section-title span,
        .page-heading,
        .page-heading h1,
        .page-heading p,
        .page-heading-copy,
        .metric-label,
        .metric-value,
        .metric-meta,
        .activity-item p,
        .panel-header p {
            color: var(--wk-text-dark) !important;
            opacity: 1 !important;
        }

        .text-muted {
            color: var(--wk-text-muted) !important;
            opacity: 1 !important;
        }

        .eyebrow {
            color: var(--wk-green-main) !important;
            font-weight: 800 !important;
            letter-spacing: 0.05em !important;
            opacity: 1 !important;
        }

        .page-icon {
            background: var(--wk-green-light) !important;
            color: var(--wk-green-dark) !important;
        }

        .page-icon i {
            color: var(--wk-green-dark) !important;
        }

        /* ================= BUTTON ================= */
        .btn-primary {
            background: var(--wk-green-main) !important;
            border-color: var(--wk-green-main) !important;
            color: #ffffff !important;
        }

        .btn-primary:hover {
            background: var(--wk-green-hover) !important;
            border-color: var(--wk-green-hover) !important;
            color: #ffffff !important;
        }

        .btn-outline-secondary {
            color: var(--wk-green-dark) !important;
            border-color: var(--wk-green-main) !important;
            background: #ffffff !important;
            font-weight: 700 !important;
        }

        .btn-outline-secondary:hover {
            background: var(--wk-green-main) !important;
            color: #ffffff !important;
            border-color: var(--wk-green-main) !important;
        }

        .btn-light {
            background: var(--wk-green-light) !important;
            color: var(--wk-green-dark) !important;
            border-color: var(--wk-green-border) !important;
            font-weight: 700 !important;
        }

        .btn-light:hover {
            background: #bbf7d0 !important;
            color: var(--wk-green-dark) !important;
        }

        /* ================= METRIC CARD ================= */
        .metric-card {
            border: 1px solid var(--wk-green-border) !important;
            background: linear-gradient(135deg, #ffffff 0%, #f0fdf4 100%) !important;
            box-shadow: 0 14px 35px rgba(6, 78, 59, 0.10) !important;
        }

        .metric-primary,
        .metric-success,
        .metric-warning,
        .metric-danger {
            background: linear-gradient(135deg, #ffffff 0%, #f0fdf4 100%) !important;
        }

        .metric-icon {
            background: var(--wk-green-light) !important;
            color: var(--wk-green-main) !important;
        }

        .metric-icon i {
            color: var(--wk-green-main) !important;
        }

        .metric-label {
            color: var(--wk-green-dark) !important;
            font-weight: 800 !important;
            text-transform: uppercase !important;
        }

        .metric-value {
            color: var(--wk-green-dark) !important;
            font-weight: 900 !important;
        }

        .metric-meta span {
            color: var(--wk-green-main) !important;
            font-weight: 700 !important;
        }

        .metric-meta .text-success,
        .text-success {
            color: var(--wk-green-main) !important;
        }

        .metric-meta .text-danger,
        .text-danger {
            color: var(--wk-green-main) !important;
        }

        /* ================= PANEL ================= */
        .panel {
            background: #ffffff !important;
            border: 1px solid var(--wk-green-border) !important;
            box-shadow: 0 14px 35px rgba(6, 78, 59, 0.10) !important;
        }

        .panel-header h2,
        .panel-header h5,
        .panel-header p,
        .section-title,
        .section-title span {
            color: var(--wk-green-dark) !important;
            opacity: 1 !important;
        }

        .section-title i {
            color: var(--wk-green-main) !important;
        }

        /* ================= CHART ================= */
        .chart-bars {
            background: #ffffff !important;
            border: 1px solid var(--wk-green-border) !important;
        }

        .chart-column span {
            background: linear-gradient(180deg, #22c55e 0%, #15803d 100%) !important;
        }

        .chart-column small {
            color: var(--wk-green-dark) !important;
            font-weight: 700 !important;
            opacity: 1 !important;
        }

        /* ================= ACTIVITY ================= */
        .activity-item {
            border-bottom-color: #bbf7d0 !important;
        }

        .activity-item p {
            color: var(--wk-green-dark) !important;
            opacity: 1 !important;
        }

        .activity-dot.bg-primary,
        .activity-dot.bg-success,
        .activity-dot.bg-warning {
            background: var(--wk-green-main) !important;
        }

        /* ================= TABLE ================= */
        .table {
            color: var(--wk-green-dark) !important;
        }

        .table thead th {
            background: #dcfce7 !important;
            color: var(--wk-green-dark) !important;
            font-weight: 800 !important;
            opacity: 1 !important;
        }

        .table tbody td,
        .table tbody td p,
        .table tbody td small {
            color: var(--wk-green-dark) !important;
            opacity: 1 !important;
        }

        .table tbody tr:hover {
            background: #f0fdf4 !important;
        }

        /* ================= BADGE ================= */
        .badge.text-bg-success {
            background: #15803d !important;
            color: #ffffff !important;
        }

        .badge.text-bg-warning {
            background: #dcfce7 !important;
            color: #064e3b !important;
        }

        .badge.text-bg-danger {
            background: #bbf7d0 !important;
            color: #064e3b !important;
        }

        .badge.text-bg-secondary {
            background: #e5e7eb !important;
            color: #374151 !important;
        }

        /* ================= DROPDOWN ================= */
        .dropdown-menu {
            border: 1px solid #bbf7d0 !important;
            box-shadow: 0 12px 30px rgba(6, 78, 59, 0.12) !important;
        }

        .dropdown-item {
            color: var(--wk-green-dark) !important;
        }

        .dropdown-item:hover,
        .dropdown-item:active {
            background: var(--wk-green-light) !important;
            color: var(--wk-green-dark) !important;
        }

        .dropdown-header,
        .notification-title,
        .notification-time {
            color: var(--wk-green-dark) !important;
            opacity: 1 !important;
        }

        /* ================= FOOTER ================= */
        .admin-footer {
            background: #ffffff !important;
            border-top: 1px solid #bbf7d0 !important;
            color: var(--wk-green-dark) !important;
        }

        .admin-footer span {
            color: var(--wk-green-dark) !important;
            opacity: 1 !important;
        }

        .avatar-img {
            object-fit: cover;
        }
    </style>
</head>

<body>
    <div class="admin-shell">
        <div class="sidebar-backdrop" data-sidebar-close></div>

        <aside class="admin-sidebar" id="adminSidebar" aria-label="Main navigation">
            <div class="sidebar-header">
                <a class="brand-mark" href="dashboard.php" aria-label="WARUNGKU Dashboard">
                    <span class="brand-icon">
                        <i class="bi bi-shop" aria-hidden="true"></i>
                    </span>
                    <span class="brand-copy">
                        <span class="brand-title">WARUNGKU</span>
                        <span class="brand-subtitle">Admin Panel</span>
                    </span>
                </a>
            </div>

            <nav class="sidebar-nav">
                <a class="nav-link active" href="dashboard.php" aria-current="page">
                    <span class="nav-icon"><i class="bi bi-speedometer2" aria-hidden="true"></i></span>
                    <span class="nav-text">Dashboard</span>
                </a>

                <a class="nav-link" href="data_umkm.php">
                    <span class="nav-icon"><i class="bi bi-buildings" aria-hidden="true"></i></span>
                    <span class="nav-text">Data UMKM</span>
                </a>

                <a class="nav-link" href="kategori.php">
                    <span class="nav-icon"><i class="bi bi-tags" aria-hidden="true"></i></span>
                    <span class="nav-text">Kategori Produk</span>
                </a>

                <a class="nav-link" href="verifikasi_produk.php">
                    <span class="nav-icon"><i class="bi bi-patch-check" aria-hidden="true"></i></span>
                    <span class="nav-text">Verifikasi Produk</span>
                </a>

                <a class="nav-link" href="laporan.php">
                    <span class="nav-icon"><i class="bi bi-file-earmark-text" aria-hidden="true"></i></span>
                    <span class="nav-text">Laporan Produk</span>
                </a>

                <a class="nav-link" href="../public/index.php" target="_blank">
                    <span class="nav-icon"><i class="bi bi-globe" aria-hidden="true"></i></span>
                    <span class="nav-text">Lihat Website</span>
                </a>

                <a class="nav-link" href="../logout.php">
                    <span class="nav-icon"><i class="bi bi-box-arrow-right" aria-hidden="true"></i></span>
                    <span class="nav-text">Logout</span>
                </a>
            </nav>

            <div class="sidebar-user">
                <strong><?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?></strong>
                <small>Administrator</small>
            </div>

            <div class="sidebar-footer">
                <span class="status-dot"></span>
                <span class="sidebar-footer-text">Sistem WARUNGKU aktif</span>
            </div>
        </aside>

        <div class="admin-main">
            <nav class="navbar admin-navbar navbar-expand bg-white">
                <div class="container-fluid px-3 px-lg-4">
                    <button class="sidebar-toggle" type="button" data-sidebar-toggle aria-controls="adminSidebar" aria-expanded="true" aria-label="Toggle sidebar">
                        <span></span>
                        <span></span>
                        <span></span>
                    </button>

                    <form class="d-none d-md-flex ms-3 flex-grow-1" role="search">
                        <input class="form-control search-input" type="search" placeholder="Cari data UMKM, kategori, atau produk..." aria-label="Search">
                    </form>

                    <div class="navbar-actions ms-auto">
                        <button class="icon-button theme-toggle" type="button" data-theme-toggle aria-label="Switch color theme" title="Switch color theme">
                            <i class="bi bi-moon-stars" data-theme-icon aria-hidden="true"></i>
                        </button>

                        <div class="dropdown">
                            <button class="icon-button" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Notifications">
                                <?php if ($produk_menunggu > 0) { ?>
                                    <span class="notification-dot"></span>
                                <?php } ?>
                                <i class="bi bi-bell" aria-hidden="true"></i>
                            </button>

                            <div class="dropdown-menu dropdown-menu-end notification-menu">
                                <div class="dropdown-header fw-bold text-body">Notifikasi</div>
                                <a class="dropdown-item" href="verifikasi_produk.php">
                                    <span class="notification-title"><?php echo $produk_menunggu; ?> produk menunggu verifikasi</span>
                                    <span class="notification-time">Perlu ditinjau admin</span>
                                </a>
                            </div>
                        </div>

                        <div class="dropdown">
                            <button class="profile-button dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <span class="profile-name d-none d-sm-inline"><?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?></span>
                            </button>

                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="dashboard.php">Dashboard</a></li>
                                <li><a class="dropdown-item" href="../public/index.php" target="_blank">Lihat Website</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item" href="../logout.php">Logout</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </nav>

            <main class="dashboard-content">
                <div class="container-fluid px-3 px-lg-4 py-4">
                    <div class="page-heading">
                        <div class="page-heading-copy">
                            <span class="page-icon">
                                <i class="bi bi-speedometer2" aria-hidden="true"></i>
                            </span>

                            <div>
                                <p class="eyebrow mb-1">Overview</p>
                                <h1 class="h3 mb-1">Dashboard Admin</h1>
                                <p class="text-muted mb-0">
                                    Kelola data UMKM, kategori produk, verifikasi produk, dan laporan WARUNGKU.
                                </p>
                            </div>
                        </div>

                        <div class="heading-actions">
                            <a class="btn btn-outline-secondary btn-sm" href="laporan.php">
                                <i class="bi bi-file-earmark-text" aria-hidden="true"></i> Lihat Laporan
                            </a>

                            <a class="btn btn-primary btn-sm" href="verifikasi_produk.php">
                                <i class="bi bi-patch-check" aria-hidden="true"></i> Verifikasi Produk
                            </a>
                        </div>
                    </div>

                    <section class="row g-3 mt-1" aria-label="Dashboard metrics">
                        <div class="col-12 col-sm-6 col-xl-3">
                            <article class="metric-card metric-primary">
                                <div class="metric-top">
                                    <span class="metric-label">Total UMKM</span>
                                    <span class="metric-icon"><i class="bi bi-buildings" aria-hidden="true"></i></span>
                                </div>

                                <div class="metric-value"><?php echo $total_umkm; ?></div>

                                <div class="metric-meta">
                                    <span class="text-success">Terdaftar</span>
                                    <span>pelaku usaha</span>
                                </div>
                            </article>
                        </div>

                        <div class="col-12 col-sm-6 col-xl-3">
                            <article class="metric-card metric-success">
                                <div class="metric-top">
                                    <span class="metric-label">Total Produk</span>
                                    <span class="metric-icon"><i class="bi bi-bag-check" aria-hidden="true"></i></span>
                                </div>

                                <div class="metric-value"><?php echo $total_produk; ?></div>

                                <div class="metric-meta">
                                    <span class="text-success"><?php echo $produk_aktif; ?> aktif</span>
                                    <span>di katalog</span>
                                </div>
                            </article>
                        </div>

                        <div class="col-12 col-sm-6 col-xl-3">
                            <article class="metric-card metric-warning">
                                <div class="metric-top">
                                    <span class="metric-label">Kategori</span>
                                    <span class="metric-icon"><i class="bi bi-tags" aria-hidden="true"></i></span>
                                </div>

                                <div class="metric-value"><?php echo $total_kategori; ?></div>

                                <div class="metric-meta">
                                    <span class="text-success">Kategori</span>
                                    <span>produk UMKM</span>
                                </div>
                            </article>
                        </div>

                        <div class="col-12 col-sm-6 col-xl-3">
                            <article class="metric-card metric-danger">
                                <div class="metric-top">
                                    <span class="metric-label">Menunggu</span>
                                    <span class="metric-icon"><i class="bi bi-hourglass-split" aria-hidden="true"></i></span>
                                </div>

                                <div class="metric-value"><?php echo $produk_menunggu; ?></div>

                                <div class="metric-meta">
                                    <span class="text-danger">Perlu dicek</span>
                                    <span>oleh admin</span>
                                </div>
                            </article>
                        </div>
                    </section>

                    <section class="row g-3 mt-1">
                        <div class="col-12 col-xl-8">
                            <div class="panel">
                                <div class="panel-header">
                                    <div>
                                        <h2 class="h5 mb-1 section-title">
                                            <i class="bi bi-bar-chart-line" aria-hidden="true"></i>
                                            <span>Status Produk</span>
                                        </h2>

                                        <p class="text-muted mb-0">Ringkasan status produk yang masuk ke sistem WARUNGKU.</p>
                                    </div>

                                    <a class="btn btn-light btn-sm" href="laporan.php">Lihat Detail</a>
                                </div>

                                <div class="chart-bars" aria-label="Grafik status produk">
                                    <div class="chart-column bar-83">
                                        <span></span>
                                        <small>Aktif: <?php echo $produk_aktif; ?></small>
                                    </div>

                                    <div class="chart-column bar-58">
                                        <span></span>
                                        <small>Menunggu: <?php echo $produk_menunggu; ?></small>
                                    </div>

                                    <div class="chart-column bar-42">
                                        <span></span>
                                        <small>Ditolak: <?php echo $produk_ditolak; ?></small>
                                    </div>

                                    <div class="chart-column bar-66">
                                        <span></span>
                                        <small>Kategori: <?php echo $total_kategori; ?></small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-xl-4">
                            <div class="panel h-100">
                                <div class="panel-header">
                                    <div>
                                        <h2 class="h5 mb-1 section-title">
                                            <i class="bi bi-activity" aria-hidden="true"></i>
                                            <span>Aktivitas Admin</span>
                                        </h2>

                                        <p class="text-muted mb-0">Tugas utama pengelolaan sistem.</p>
                                    </div>
                                </div>

                                <div class="activity-list">
                                    <div class="activity-item">
                                        <span class="activity-dot bg-primary"></span>
                                        <div>
                                            <p class="mb-1 fw-semibold">Kelola UMKM</p>
                                            <p class="text-muted small mb-0">Admin dapat menambah, mengedit, dan menghapus data UMKM.</p>
                                        </div>
                                    </div>

                                    <div class="activity-item">
                                        <span class="activity-dot bg-success"></span>
                                        <div>
                                            <p class="mb-1 fw-semibold">Verifikasi Produk</p>
                                            <p class="text-muted small mb-0">Produk dari penjual harus disetujui sebelum tampil di katalog.</p>
                                        </div>
                                    </div>

                                    <div class="activity-item">
                                        <span class="activity-dot bg-warning"></span>
                                        <div>
                                            <p class="mb-1 fw-semibold">Pantau Laporan</p>
                                            <p class="text-muted small mb-0">Admin dapat melihat rekap data produk berdasarkan status.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <section class="panel mt-3">
                        <div class="panel-header">
                            <div>
                                <h2 class="h5 mb-1 section-title">
                                    <i class="bi bi-bag" aria-hidden="true"></i>
                                    <span>Produk Terbaru</span>
                                </h2>

                                <p class="text-muted mb-0">Daftar produk UMKM terbaru yang masuk ke sistem.</p>
                            </div>

                            <a class="btn btn-outline-secondary btn-sm" href="verifikasi_produk.php">Kelola Produk</a>
                        </div>

                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th scope="col">Produk</th>
                                        <th scope="col">UMKM</th>
                                        <th scope="col">Kategori</th>
                                        <th scope="col">Harga</th>
                                        <th scope="col">Stok</th>
                                        <th scope="col">Status</th>
                                        <th scope="col" class="text-end">Aksi</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php if (mysqli_num_rows($produk_terbaru) > 0) { ?>
                                        <?php while ($row = mysqli_fetch_assoc($produk_terbaru)) { ?>
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center gap-2">
                                                        <?php if (!empty($row['foto_produk'])) { ?>
                                                            <img class="avatar-img avatar-sm" src="../uploads/produk/<?php echo htmlspecialchars($row['foto_produk']); ?>" alt="<?php echo htmlspecialchars($row['nama_produk']); ?>">
                                                        <?php } else { ?>
                                                            <span class="avatar-img avatar-sm d-inline-flex align-items-center justify-content-center bg-light">
                                                                <i class="bi bi-image text-muted"></i>
                                                            </span>
                                                        <?php } ?>

                                                        <div>
                                                            <p class="fw-semibold mb-0"><?php echo htmlspecialchars($row['nama_produk']); ?></p>
                                                            <p class="text-muted small mb-0">ID Produk: <?php echo $row['id_produk']; ?></p>
                                                        </div>
                                                    </div>
                                                </td>

                                                <td><?php echo htmlspecialchars($row['nama_umkm']); ?></td>
                                                <td><?php echo htmlspecialchars($row['nama_kategori']); ?></td>
                                                <td>Rp<?php echo number_format($row['harga'], 0, ',', '.'); ?></td>
                                                <td><?php echo $row['stok']; ?></td>

                                                <td>
                                                    <?php if ($row['status'] == 'aktif') { ?>
                                                        <span class="badge text-bg-success">Aktif</span>
                                                    <?php } elseif ($row['status'] == 'menunggu') { ?>
                                                        <span class="badge text-bg-warning">Menunggu</span>
                                                    <?php } elseif ($row['status'] == 'ditolak') { ?>
                                                        <span class="badge text-bg-danger">Ditolak</span>
                                                    <?php } else { ?>
                                                        <span class="badge text-bg-secondary">Nonaktif</span>
                                                    <?php } ?>
                                                </td>

                                                <td class="text-end">
                                                    <a class="btn btn-light btn-sm" href="verifikasi_produk.php">Lihat</a>
                                                </td>
                                            </tr>
                                        <?php } ?>
                                    <?php } else { ?>
                                        <tr>
                                            <td colspan="7" class="text-center text-muted">Belum ada data produk.</td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </section>
                </div>
            </main>

            <footer class="admin-footer">
                <div class="container-fluid px-3 px-lg-4">
                    <span>Copyright 2026 WARUNGKU. Sistem Katalog Produk UMKM Warga.</span>
                    <span>Project Akhir Pemrograman Web.</span>
                </div>
            </footer>
        </div>
    </div>

    <script src="../template/adminhmd/assets/js/bootstrap.bundle.min.js"></script>
    <script src="../template/adminhmd/assets/js/main.js"></script>
</body>

</html>
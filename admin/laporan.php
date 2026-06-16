<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php?pesan=belum_login");
    exit;
}

/* ===============================
   DATA RINGKASAN
================================ */
$total_produk = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM produk"));
$produk_aktif = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM produk WHERE status='aktif'"));
$produk_menunggu = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM produk WHERE status='menunggu'"));
$produk_ditolak = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM produk WHERE status='ditolak'"));
$produk_nonaktif = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM produk WHERE status='nonaktif'"));
$total_umkm = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM umkm"));
$total_kategori = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM kategori"));

/* ===============================
   FILTER LAPORAN
================================ */
$status = isset($_GET['status']) ? mysqli_real_escape_string($koneksi, $_GET['status']) : '';
$id_kategori = isset($_GET['id_kategori']) ? mysqli_real_escape_string($koneksi, $_GET['id_kategori']) : '';
$tanggal_awal = isset($_GET['tanggal_awal']) ? mysqli_real_escape_string($koneksi, $_GET['tanggal_awal']) : '';
$tanggal_akhir = isset($_GET['tanggal_akhir']) ? mysqli_real_escape_string($koneksi, $_GET['tanggal_akhir']) : '';

$where = "WHERE 1=1";

if ($status != '') {
    $where .= " AND produk.status='$status'";
}

if ($id_kategori != '') {
    $where .= " AND produk.id_kategori='$id_kategori'";
}

if ($tanggal_awal != '') {
    $where .= " AND DATE(produk.created_at) >= '$tanggal_awal'";
}

if ($tanggal_akhir != '') {
    $where .= " AND DATE(produk.created_at) <= '$tanggal_akhir'";
}

$data_kategori = mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY nama_kategori ASC");

$data_laporan = mysqli_query($koneksi, "
    SELECT 
        produk.*,
        umkm.nama_umkm,
        umkm.nama_pemilik,
        umkm.no_whatsapp,
        kategori.nama_kategori
    FROM produk
    JOIN umkm ON produk.id_umkm = umkm.id_umkm
    JOIN kategori ON produk.id_kategori = kategori.id_kategori
    $where
    ORDER BY produk.created_at DESC
");

$jumlah_filter = mysqli_num_rows($data_laporan);
?>

<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Laporan Produk | WARUNGKU</title>

  <link rel="stylesheet" href="../template/adminhmd/assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="../template/adminhmd/assets/vendors/bootstrap-icons/bootstrap-icons.css">
  <link rel="stylesheet" href="../template/adminhmd/assets/css/style.css">

  <style>
    :root {
      --wk-green-dark: #064e3b;
      --wk-green-main: #15803d;
      --wk-green-hover: #166534;
      --wk-green-light: #dcfce7;
      --wk-green-pale: #f0fdf4;
      --wk-green-border: #bbf7d0;
      --wk-white: #ffffff;
      --wk-text-muted: #166534;
    }

    body,
    .admin-main,
    .dashboard-content {
      background: var(--wk-green-pale) !important;
      color: var(--wk-green-dark) !important;
    }

    .admin-sidebar {
      background: linear-gradient(180deg, #064e3b 0%, #14532d 55%, #166534 100%) !important;
      border-right: none !important;
    }

    .brand-icon {
      background: rgba(255,255,255,0.18) !important;
      color: #ffffff !important;
    }

    .brand-title,
    .brand-subtitle,
    .sidebar-user strong,
    .sidebar-user small,
    .sidebar-footer-text,
    .sidebar-nav .nav-link,
    .sidebar-nav .nav-link .nav-icon,
    .sidebar-nav .nav-link .nav-text {
      color: rgba(255,255,255,0.88) !important;
      opacity: 1 !important;
    }

    .sidebar-nav .nav-link:hover {
      background: rgba(255,255,255,0.14) !important;
    }

    .sidebar-nav .nav-link.active {
      background: #ffffff !important;
      color: var(--wk-green-dark) !important;
      box-shadow: 0 10px 25px rgba(6,78,59,0.28) !important;
    }

    .sidebar-nav .nav-link.active .nav-icon,
    .sidebar-nav .nav-link.active .nav-text {
      color: var(--wk-green-dark) !important;
      font-weight: 700 !important;
    }

    .admin-navbar {
      background: #ffffff !important;
      border-bottom: 1px solid var(--wk-green-border) !important;
      box-shadow: 0 8px 28px rgba(6,78,59,0.08) !important;
    }

    .search-input,
    .form-control,
    .form-select {
      background: #ffffff !important;
      border: 1px solid var(--wk-green-border) !important;
      color: var(--wk-green-dark) !important;
      font-weight: 500 !important;
    }

    .search-input::placeholder,
    .form-control::placeholder {
      color: #166534 !important;
      opacity: 0.65 !important;
    }

    .search-input:focus,
    .form-control:focus,
    .form-select:focus {
      border-color: var(--wk-green-main) !important;
      box-shadow: 0 0 0 0.2rem rgba(21,128,61,0.16) !important;
    }

    h1,h2,h3,h4,h5,h6,p,span,small,label,td,th,.text-muted {
      color: var(--wk-green-dark) !important;
      opacity: 1 !important;
    }

    .text-muted {
      color: var(--wk-text-muted) !important;
    }

    .eyebrow {
      color: var(--wk-green-main) !important;
      font-weight: 800 !important;
      letter-spacing: 0.05em !important;
    }

    .page-icon {
      background: var(--wk-green-light) !important;
      color: var(--wk-green-dark) !important;
    }

    .page-icon i {
      color: var(--wk-green-dark) !important;
    }

    .panel,
    .metric-card {
      background: #ffffff !important;
      border: 1px solid var(--wk-green-border) !important;
      box-shadow: 0 14px 35px rgba(6,78,59,0.10) !important;
    }

    .metric-card {
      background: linear-gradient(135deg, #ffffff 0%, #f0fdf4 100%) !important;
    }

    .metric-icon {
      background: var(--wk-green-light) !important;
      color: var(--wk-green-main) !important;
    }

    .metric-icon i {
      color: var(--wk-green-main) !important;
    }

    .metric-label,
    .metric-value,
    .metric-meta span {
      color: var(--wk-green-dark) !important;
      opacity: 1 !important;
      font-weight: 700 !important;
    }

    .metric-value {
      font-weight: 900 !important;
    }

    .form-label {
      color: var(--wk-green-dark) !important;
      font-weight: 700 !important;
    }

    .btn-success,
    .btn-primary {
      background: var(--wk-green-main) !important;
      border-color: var(--wk-green-main) !important;
      color: #ffffff !important;
      font-weight: 700 !important;
    }

    .btn-success:hover,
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
    }

    .table thead th {
      background: #dcfce7 !important;
      color: var(--wk-green-dark) !important;
      font-weight: 800 !important;
      border-color: var(--wk-green-border) !important;
      white-space: nowrap;
    }

    .table tbody td {
      color: var(--wk-green-dark) !important;
      border-color: #e5f7eb !important;
      vertical-align: middle !important;
    }

    .table tbody tr:hover {
      background: #f0fdf4 !important;
    }

    .badge.text-bg-success,
    .badge.bg-success {
      background: #15803d !important;
      color: #ffffff !important;
    }

    .badge.text-bg-warning,
    .badge.bg-warning {
      background: #facc15 !important;
      color: #064e3b !important;
    }

    .badge.text-bg-danger,
    .badge.bg-danger {
      background: #dc2626 !important;
      color: #ffffff !important;
    }

    .badge.text-bg-secondary,
    .badge.bg-secondary {
      background: #64748b !important;
      color: #ffffff !important;
    }

    .icon-button,
    .profile-button {
      background: #ffffff !important;
      color: var(--wk-green-dark) !important;
      border: 1px solid var(--wk-green-border) !important;
    }

    .profile-name,
    .icon-button i {
      color: var(--wk-green-dark) !important;
    }

    .admin-footer {
      background: #ffffff !important;
      border-top: 1px solid var(--wk-green-border) !important;
      color: var(--wk-green-dark) !important;
    }

    .admin-footer span {
      color: var(--wk-green-dark) !important;
    }

    .avatar-img {
      object-fit: cover;
    }

    .print-title {
      display: none;
    }

    @media print {
      .admin-sidebar,
      .admin-navbar,
      .page-heading,
      .filter-panel,
      .admin-footer,
      .no-print {
        display: none !important;
      }

      .admin-main {
        margin: 0 !important;
        width: 100% !important;
      }

      .dashboard-content {
        background: #ffffff !important;
      }

      .panel {
        box-shadow: none !important;
        border: none !important;
      }

      .print-title {
        display: block !important;
        text-align: center;
        margin-bottom: 20px;
      }

      .table thead th {
        background: #e5e7eb !important;
        color: #000000 !important;
      }

      .table tbody td {
        color: #000000 !important;
      }
    }
  </style>
</head>

<body>
  <div class="admin-shell">
    <div class="sidebar-backdrop" data-sidebar-close></div>

    <aside class="admin-sidebar" id="adminSidebar">
      <div class="sidebar-header">
        <a class="brand-mark" href="dashboard.php">
          <span class="brand-icon"><i class="bi bi-shop"></i></span>
          <span class="brand-copy">
            <span class="brand-title">WARUNGKU</span>
            <span class="brand-subtitle">Admin Panel</span>
          </span>
        </a>
      </div>

      <nav class="sidebar-nav">
        <a class="nav-link" href="dashboard.php">
          <span class="nav-icon"><i class="bi bi-speedometer2"></i></span>
          <span class="nav-text">Dashboard</span>
        </a>

        <a class="nav-link" href="data_umkm.php">
          <span class="nav-icon"><i class="bi bi-buildings"></i></span>
          <span class="nav-text">Data UMKM</span>
        </a>

        <a class="nav-link" href="kategori.php">
          <span class="nav-icon"><i class="bi bi-tags"></i></span>
          <span class="nav-text">Kategori Produk</span>
        </a>

        <a class="nav-link" href="verifikasi_produk.php">
          <span class="nav-icon"><i class="bi bi-patch-check"></i></span>
          <span class="nav-text">Verifikasi Produk</span>
        </a>

        <a class="nav-link active" href="laporan.php">
          <span class="nav-icon"><i class="bi bi-file-earmark-text"></i></span>
          <span class="nav-text">Laporan Produk</span>
        </a>

        <a class="nav-link" href="../public/index.php" target="_blank">
          <span class="nav-icon"><i class="bi bi-globe"></i></span>
          <span class="nav-text">Lihat Website</span>
        </a>

        <a class="nav-link" href="../logout.php">
          <span class="nav-icon"><i class="bi bi-box-arrow-right"></i></span>
          <span class="nav-text">Logout</span>
        </a>
      </nav>

      <div class="sidebar-user">
        <strong>Admin</strong>
        <small>Administrator</small>
      </div>
    </aside>

    <div class="admin-main">
      <nav class="navbar admin-navbar navbar-expand bg-white">
        <div class="container-fluid px-3 px-lg-4">
          <button class="sidebar-toggle" type="button" data-sidebar-toggle>
            <span></span>
            <span></span>
            <span></span>
          </button>

          <form class="d-none d-md-flex ms-3 flex-grow-1" role="search">
            <input class="form-control search-input" type="search" placeholder="Laporan produk WARUNGKU..." aria-label="Search">
          </form>

          <div class="navbar-actions ms-auto">
            <button class="icon-button theme-toggle" type="button" data-theme-toggle>
              <i class="bi bi-sun" data-theme-icon></i>
            </button>

            <div class="dropdown">
              <button class="profile-button dropdown-toggle" type="button" data-bs-toggle="dropdown">
                <span class="profile-name d-none d-sm-inline">Admin</span>
              </button>

              <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="dashboard.php">Dashboard</a></li>
                <li><a class="dropdown-item" href="../public/index.php" target="_blank">Lihat Website</a></li>
                <li><hr class="dropdown-divider"></li>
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
                <i class="bi bi-file-earmark-text"></i>
              </span>

              <div>
                <p class="eyebrow mb-1">REKAP DATA</p>
                <h1 class="h3 mb-1">Laporan Produk</h1>
                <p class="text-muted mb-0">
                  Admin dapat melihat rekap produk UMKM berdasarkan status, kategori, dan tanggal input produk.
                </p>
              </div>
            </div>

            <div class="heading-actions">
              <button type="button" onclick="window.print()" class="btn btn-primary btn-sm">
                <i class="bi bi-printer"></i> Cetak Laporan
              </button>

              <a class="btn btn-outline-secondary btn-sm" href="dashboard.php">
                <i class="bi bi-arrow-left-circle"></i> Dashboard
              </a>
            </div>
          </div>

          <section class="row g-3 mt-1 no-print">
            <div class="col-12 col-sm-6 col-xl-3">
              <article class="metric-card">
                <div class="metric-top">
                  <span class="metric-label">Total Produk</span>
                  <span class="metric-icon"><i class="bi bi-bag-check"></i></span>
                </div>
                <div class="metric-value"><?php echo $total_produk; ?></div>
                <div class="metric-meta">
                  <span>Semua data produk</span>
                </div>
              </article>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
              <article class="metric-card">
                <div class="metric-top">
                  <span class="metric-label">Produk Aktif</span>
                  <span class="metric-icon"><i class="bi bi-check-circle"></i></span>
                </div>
                <div class="metric-value"><?php echo $produk_aktif; ?></div>
                <div class="metric-meta">
                  <span>Tampil di katalog</span>
                </div>
              </article>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
              <article class="metric-card">
                <div class="metric-top">
                  <span class="metric-label">Total UMKM</span>
                  <span class="metric-icon"><i class="bi bi-buildings"></i></span>
                </div>
                <div class="metric-value"><?php echo $total_umkm; ?></div>
                <div class="metric-meta">
                  <span>Pelaku usaha</span>
                </div>
              </article>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
              <article class="metric-card">
                <div class="metric-top">
                  <span class="metric-label">Kategori</span>
                  <span class="metric-icon"><i class="bi bi-tags"></i></span>
                </div>
                <div class="metric-value"><?php echo $total_kategori; ?></div>
                <div class="metric-meta">
                  <span>Kategori produk</span>
                </div>
              </article>
            </div>
          </section>

          <section class="panel mt-3 filter-panel">
            <div class="panel-header">
              <div>
                <h2 class="h5 mb-1 section-title">
                  <i class="bi bi-filter-circle"></i>
                  <span>Filter Laporan</span>
                </h2>
                <p class="text-muted mb-0">Gunakan filter untuk menampilkan laporan sesuai kebutuhan.</p>
              </div>
            </div>

            <form method="GET" action="laporan.php">
              <div class="row g-3">
                <div class="col-md-3">
                  <label class="form-label">Status Produk</label>
                  <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="menunggu" <?php if ($status == 'menunggu') echo 'selected'; ?>>Menunggu</option>
                    <option value="aktif" <?php if ($status == 'aktif') echo 'selected'; ?>>Aktif</option>
                    <option value="ditolak" <?php if ($status == 'ditolak') echo 'selected'; ?>>Ditolak</option>
                    <option value="nonaktif" <?php if ($status == 'nonaktif') echo 'selected'; ?>>Nonaktif</option>
                  </select>
                </div>

                <div class="col-md-3">
                  <label class="form-label">Kategori</label>
                  <select name="id_kategori" class="form-select">
                    <option value="">Semua Kategori</option>
                    <?php while ($kat = mysqli_fetch_assoc($data_kategori)) { ?>
                      <option value="<?php echo $kat['id_kategori']; ?>" <?php if ($id_kategori == $kat['id_kategori']) echo 'selected'; ?>>
                        <?php echo htmlspecialchars($kat['nama_kategori']); ?>
                      </option>
                    <?php } ?>
                  </select>
                </div>

                <div class="col-md-3">
                  <label class="form-label">Tanggal Awal</label>
                  <input type="date" name="tanggal_awal" class="form-control" value="<?php echo $tanggal_awal; ?>">
                </div>

                <div class="col-md-3">
                  <label class="form-label">Tanggal Akhir</label>
                  <input type="date" name="tanggal_akhir" class="form-control" value="<?php echo $tanggal_akhir; ?>">
                </div>
              </div>

              <div class="mt-4 d-flex flex-wrap gap-2">
                <button type="submit" class="btn btn-success">
                  <i class="bi bi-search"></i> Tampilkan
                </button>

                <a href="laporan.php" class="btn btn-outline-secondary">
                  <i class="bi bi-arrow-clockwise"></i> Reset
                </a>

                <button type="button" onclick="window.print()" class="btn btn-primary">
                  <i class="bi bi-printer"></i> Cetak
                </button>
              </div>
            </form>
          </section>

          <section class="panel mt-3">
            <div class="print-title">
              <h2>Laporan Produk WARUNGKU</h2>
              <p>Sistem Katalog Produk UMKM Warga Berbasis Web</p>
              <hr>
            </div>

            <div class="panel-header">
              <div>
                <h2 class="h5 mb-1 section-title">
                  <i class="bi bi-table"></i>
                  <span>Data Laporan Produk</span>
                </h2>
                <p class="text-muted mb-0">
                  Jumlah data yang ditampilkan: <b><?php echo $jumlah_filter; ?></b> produk.
                </p>
              </div>

              <div class="no-print">
                <button type="button" onclick="window.print()" class="btn btn-primary btn-sm">
                  <i class="bi bi-printer"></i> Cetak
                </button>
              </div>
            </div>

            <div class="table-responsive">
              <table class="table align-middle mb-0">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>Nama Produk</th>
                    <th>UMKM</th>
                    <th>Pemilik</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th>Tanggal Input</th>
                  </tr>
                </thead>

                <tbody>
                  <?php 
                  $no = 1;
                  if (mysqli_num_rows($data_laporan) > 0) {
                    while ($row = mysqli_fetch_assoc($data_laporan)) { 
                  ?>
                    <tr>
                      <td><?php echo $no++; ?></td>

                      <td>
                        <b><?php echo htmlspecialchars($row['nama_produk']); ?></b><br>
                        <small><?php echo htmlspecialchars($row['deskripsi']); ?></small>
                      </td>

                      <td><?php echo htmlspecialchars($row['nama_umkm']); ?></td>
                      <td><?php echo htmlspecialchars($row['nama_pemilik']); ?></td>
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

                      <td><?php echo date('d-m-Y', strtotime($row['created_at'])); ?></td>
                    </tr>
                  <?php 
                    }
                  } else { 
                  ?>
                    <tr>
                      <td colspan="9" class="text-center text-muted">Tidak ada data produk sesuai filter.</td>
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

  <script>
    document.documentElement.setAttribute("data-bs-theme", "light");
    document.documentElement.setAttribute("data-theme", "light");
  </script>

  <script src="../template/adminhmd/assets/js/bootstrap.bundle.min.js"></script>
  <script src="../template/adminhmd/assets/js/main.js"></script>
</body>
</html>
<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php?pesan=belum_login");
    exit;
}

$status_filter = isset($_GET['status']) ? mysqli_real_escape_string($koneksi, $_GET['status']) : 'semua';

$where = "";
if ($status_filter != 'semua') {
    $where = "WHERE produk.status = '$status_filter'";
}

$total_produk = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM produk"));
$produk_menunggu = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM produk WHERE status='menunggu'"));
$produk_aktif = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM produk WHERE status='aktif'"));
$produk_ditolak = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM produk WHERE status='ditolak'"));

$data_produk = mysqli_query($koneksi, "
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
    ORDER BY produk.id_produk DESC
");
?>

<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Verifikasi Produk | WARUNGKU</title>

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
    .form-select,
    textarea {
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

    .btn-warning {
      background: #facc15 !important;
      border-color: #facc15 !important;
      color: #064e3b !important;
      font-weight: 700 !important;
    }

    .btn-danger {
      background: #dc2626 !important;
      border-color: #dc2626 !important;
      color: #ffffff !important;
      font-weight: 700 !important;
    }

    .btn-secondary {
      background: #64748b !important;
      border-color: #64748b !important;
      color: #ffffff !important;
      font-weight: 700 !important;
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

    .alert-success {
      background: #dcfce7 !important;
      border-color: #bbf7d0 !important;
      color: #064e3b !important;
      font-weight: 700 !important;
    }

    .alert-danger {
      background: #fee2e2 !important;
      border-color: #fecaca !important;
      color: #7f1d1d !important;
      font-weight: 700 !important;
    }

    .alert-warning {
      background: #fef9c3 !important;
      border-color: #fde68a !important;
      color: #713f12 !important;
      font-weight: 700 !important;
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

    .produk-img {
      width: 56px;
      height: 56px;
      object-fit: cover;
      border-radius: 12px;
      border: 1px solid #bbf7d0;
      background: #f0fdf4;
    }

    .produk-placeholder {
      width: 56px;
      height: 56px;
      border-radius: 12px;
      border: 1px solid #bbf7d0;
      background: #f0fdf4;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #15803d;
      font-size: 22px;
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

        <a class="nav-link active" href="verifikasi_produk.php">
          <span class="nav-icon"><i class="bi bi-patch-check"></i></span>
          <span class="nav-text">Verifikasi Produk</span>
        </a>

        <a class="nav-link" href="laporan.php">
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
            <input class="form-control search-input" type="search" placeholder="Cari produk UMKM..." aria-label="Search">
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
                <i class="bi bi-patch-check"></i>
              </span>

              <div>
                <p class="eyebrow mb-1">VALIDASI PRODUK</p>
                <h1 class="h3 mb-1">Verifikasi Produk</h1>
                <p class="text-muted mb-0">
                  Admin dapat menyetujui, menolak, atau menonaktifkan produk yang ditambahkan oleh pelaku UMKM.
                </p>
              </div>
            </div>

            <div class="heading-actions">
              <a class="btn btn-outline-secondary btn-sm" href="dashboard.php">
                <i class="bi bi-arrow-left-circle"></i> Dashboard
              </a>
            </div>
          </div>

          <section class="row g-3 mt-1">
            <div class="col-12 col-sm-6 col-xl-3">
              <article class="metric-card">
                <div class="metric-top">
                  <span class="metric-label">Total Produk</span>
                  <span class="metric-icon"><i class="bi bi-bag-check"></i></span>
                </div>
                <div class="metric-value"><?php echo $total_produk; ?></div>
                <div class="metric-meta">
                  <span>Semua produk</span>
                </div>
              </article>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
              <article class="metric-card">
                <div class="metric-top">
                  <span class="metric-label">Menunggu</span>
                  <span class="metric-icon"><i class="bi bi-hourglass-split"></i></span>
                </div>
                <div class="metric-value"><?php echo $produk_menunggu; ?></div>
                <div class="metric-meta">
                  <span>Perlu verifikasi</span>
                </div>
              </article>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
              <article class="metric-card">
                <div class="metric-top">
                  <span class="metric-label">Aktif</span>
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
                  <span class="metric-label">Ditolak</span>
                  <span class="metric-icon"><i class="bi bi-x-circle"></i></span>
                </div>
                <div class="metric-value"><?php echo $produk_ditolak; ?></div>
                <div class="metric-meta">
                  <span>Tidak tampil</span>
                </div>
              </article>
            </div>
          </section>

          <section class="panel mt-3">
            <div class="panel-header">
              <div>
                <h2 class="h5 mb-1 section-title">
                  <i class="bi bi-filter-circle"></i>
                  <span>Filter Status Produk</span>
                </h2>
                <p class="text-muted mb-0">Pilih status produk yang ingin ditampilkan.</p>
              </div>
            </div>

            <div class="d-flex flex-wrap gap-2">
              <a href="verifikasi_produk.php?status=semua" class="btn <?php echo $status_filter == 'semua' ? 'btn-success' : 'btn-outline-secondary'; ?>">
                Semua
              </a>
              <a href="verifikasi_produk.php?status=menunggu" class="btn <?php echo $status_filter == 'menunggu' ? 'btn-success' : 'btn-outline-secondary'; ?>">
                Menunggu
              </a>
              <a href="verifikasi_produk.php?status=aktif" class="btn <?php echo $status_filter == 'aktif' ? 'btn-success' : 'btn-outline-secondary'; ?>">
                Aktif
              </a>
              <a href="verifikasi_produk.php?status=ditolak" class="btn <?php echo $status_filter == 'ditolak' ? 'btn-success' : 'btn-outline-secondary'; ?>">
                Ditolak
              </a>
              <a href="verifikasi_produk.php?status=nonaktif" class="btn <?php echo $status_filter == 'nonaktif' ? 'btn-success' : 'btn-outline-secondary'; ?>">
                Nonaktif
              </a>
            </div>
          </section>

          <section class="panel mt-3">
            <div class="panel-header">
              <div>
                <h2 class="h5 mb-1 section-title">
                  <i class="bi bi-table"></i>
                  <span>Daftar Produk UMKM</span>
                </h2>
                <p class="text-muted mb-0">Produk yang ditambahkan penjual akan diverifikasi oleh admin sebelum tampil di katalog pembeli.</p>
              </div>
            </div>

            <?php if (isset($_GET['pesan']) && $_GET['pesan'] == 'setujui') { ?>
              <div class="alert alert-success">Produk berhasil disetujui dan tampil di katalog.</div>
            <?php } ?>

            <?php if (isset($_GET['pesan']) && $_GET['pesan'] == 'tolak') { ?>
              <div class="alert alert-danger">Produk berhasil ditolak.</div>
            <?php } ?>

            <?php if (isset($_GET['pesan']) && $_GET['pesan'] == 'nonaktif') { ?>
              <div class="alert alert-warning">Produk berhasil dinonaktifkan.</div>
            <?php } ?>

            <?php if (isset($_GET['pesan']) && $_GET['pesan'] == 'menunggu') { ?>
              <div class="alert alert-success">Produk dikembalikan ke status menunggu.</div>
            <?php } ?>

            <div class="table-responsive">
              <table class="table align-middle mb-0">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>Produk</th>
                    <th>UMKM</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th>Catatan</th>
                    <th class="text-end">Aksi</th>
                  </tr>
                </thead>

                <tbody>
                  <?php 
                  $no = 1;
                  if (mysqli_num_rows($data_produk) > 0) {
                    while ($row = mysqli_fetch_assoc($data_produk)) { 
                  ?>
                    <tr>
                      <td><?php echo $no++; ?></td>

                      <td>
                        <div class="d-flex align-items-center gap-2">
                          <?php if (!empty($row['foto_produk'])) { ?>
                            <img class="produk-img" src="../uploads/produk/<?php echo htmlspecialchars($row['foto_produk']); ?>" alt="<?php echo htmlspecialchars($row['nama_produk']); ?>">
                          <?php } else { ?>
                            <div class="produk-placeholder">
                              <i class="bi bi-image"></i>
                            </div>
                          <?php } ?>

                          <div>
                            <b><?php echo htmlspecialchars($row['nama_produk']); ?></b><br>
                            <small><?php echo htmlspecialchars($row['deskripsi']); ?></small>
                          </div>
                        </div>
                      </td>

                      <td>
                        <b><?php echo htmlspecialchars($row['nama_umkm']); ?></b><br>
                        <small><?php echo htmlspecialchars($row['nama_pemilik']); ?></small>
                      </td>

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

                      <td>
                        <?php echo !empty($row['catatan_admin']) ? htmlspecialchars($row['catatan_admin']) : '-'; ?>
                      </td>

                      <td class="text-end">
                        <?php if ($row['status'] != 'aktif') { ?>
                          <a href="../proses/proses_produk.php?setujui_produk=<?php echo $row['id_produk']; ?>" 
                             class="btn btn-success btn-sm mb-1"
                             onclick="return confirm('Setujui produk ini agar tampil di katalog?')">
                            <i class="bi bi-check-circle"></i> Setujui
                          </a>
                        <?php } ?>

                        <?php if ($row['status'] != 'ditolak') { ?>
                          <a href="../proses/proses_produk.php?tolak_produk=<?php echo $row['id_produk']; ?>" 
                             class="btn btn-danger btn-sm mb-1"
                             onclick="return confirm('Tolak produk ini?')">
                            <i class="bi bi-x-circle"></i> Tolak
                          </a>
                        <?php } ?>

                        <?php if ($row['status'] != 'nonaktif') { ?>
                          <a href="../proses/proses_produk.php?nonaktif_produk=<?php echo $row['id_produk']; ?>" 
                             class="btn btn-secondary btn-sm mb-1"
                             onclick="return confirm('Nonaktifkan produk ini?')">
                            <i class="bi bi-eye-slash"></i> Nonaktif
                          </a>
                        <?php } ?>

                        <?php if ($row['status'] != 'menunggu') { ?>
                          <a href="../proses/proses_produk.php?menunggu_produk=<?php echo $row['id_produk']; ?>" 
                             class="btn btn-warning btn-sm mb-1"
                             onclick="return confirm('Kembalikan produk ke status menunggu?')">
                            <i class="bi bi-hourglass-split"></i> Menunggu
                          </a>
                        <?php } ?>
                      </td>
                    </tr>
                  <?php 
                    }
                  } else { 
                  ?>
                    <tr>
                      <td colspan="9" class="text-center text-muted">Belum ada data produk.</td>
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
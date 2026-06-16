<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
  header("Location: ../login.php?pesan=belum_login");
  exit;
}

$data_umkm = mysqli_query($koneksi, "
    SELECT umkm.*, users.username, users.nama_lengkap 
    FROM umkm 
    JOIN users ON umkm.id_user = users.id_user 
    ORDER BY umkm.id_umkm DESC
");
?>

<!DOCTYPE html>
<html lang="id" data-bs-theme="light">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data UMKM | WARUNGKU</title>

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
      --wk-text-muted: #166534;
    }

    body,
    .admin-main,
    .dashboard-content {
      background: var(--wk-green-pale) !important;
      color: var(--wk-text-dark) !important;
    }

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

    .sidebar-nav .nav-link {
      color: rgba(255, 255, 255, 0.85) !important;
    }

    .sidebar-nav .nav-link .nav-icon,
    .sidebar-nav .nav-link .nav-text {
      color: rgba(255, 255, 255, 0.85) !important;
    }

    .sidebar-nav .nav-link:hover {
      background: rgba(255, 255, 255, 0.14) !important;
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

    .sidebar-footer {
      border-top: 1px solid rgba(255, 255, 255, 0.18) !important;
    }

    .status-dot {
      background: #86efac !important;
    }

    .admin-navbar {
      background: #ffffff !important;
      border-bottom: 1px solid #bbf7d0 !important;
      box-shadow: 0 8px 28px rgba(6, 78, 59, 0.08) !important;
    }

    .search-input {
      background: #ffffff !important;
      border-color: #bbf7d0 !important;
      color: var(--wk-green-dark) !important;
    }

    .search-input::placeholder {
      color: #166534 !important;
      opacity: 0.75 !important;
    }

    .search-input:focus,
    .form-control:focus,
    .form-select:focus {
      border-color: var(--wk-green-main) !important;
      box-shadow: 0 0 0 0.2rem rgba(21, 128, 61, 0.16) !important;
    }

    .icon-button,
    .profile-button {
      background: #ffffff !important;
      color: var(--wk-green-dark) !important;
      border: 1px solid #bbf7d0 !important;
    }

    .profile-name,
    .icon-button i {
      color: var(--wk-green-dark) !important;
      opacity: 1 !important;
    }

    .icon-button:hover,
    .profile-button:hover {
      background: var(--wk-green-light) !important;
      color: var(--wk-green-dark) !important;
    }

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
    .page-heading h1,
    .page-heading p,
    .section-title,
    .section-title span {
      color: var(--wk-green-dark) !important;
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
    }

    .page-icon {
      background: var(--wk-green-light) !important;
      color: var(--wk-green-dark) !important;
    }

    .page-icon i {
      color: var(--wk-green-dark) !important;
    }

    .panel {
      background: #ffffff !important;
      border: 1px solid var(--wk-green-border) !important;
      box-shadow: 0 14px 35px rgba(6, 78, 59, 0.10) !important;
    }

    .form-label {
      color: var(--wk-green-dark) !important;
      font-weight: 700 !important;
    }

    .form-control,
    .form-select,
    textarea {
      background: #ffffff !important;
      border: 1px solid var(--wk-green-border) !important;
      color: var(--wk-green-dark) !important;
      font-weight: 500 !important;
    }

    .form-control::placeholder {
      color: #166534 !important;
      opacity: 0.65 !important;
    }

    .btn-primary,
    .btn-success {
      background: var(--wk-green-main) !important;
      border-color: var(--wk-green-main) !important;
      color: #ffffff !important;
      font-weight: 700 !important;
    }

    .btn-primary:hover,
    .btn-success:hover {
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

    .table {
      color: var(--wk-green-dark) !important;
    }

    .table thead th {
      background: #dcfce7 !important;
      color: var(--wk-green-dark) !important;
      font-weight: 800 !important;
      border-color: #bbf7d0 !important;
    }

    .table tbody td {
      color: var(--wk-green-dark) !important;
      border-color: #e5f7eb !important;
      vertical-align: middle !important;
    }

    .table tbody tr:hover {
      background: #f0fdf4 !important;
    }

    .badge.bg-success {
      background: #15803d !important;
      color: #ffffff !important;
    }

    .badge.bg-secondary {
      background: #e5e7eb !important;
      color: #374151 !important;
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

    .dropdown-menu {
      border: 1px solid #bbf7d0 !important;
      box-shadow: 0 12px 30px rgba(6, 78, 59, 0.12) !important;
    }

    .dropdown-item {
      color: var(--wk-green-dark) !important;
    }

    .dropdown-item:hover {
      background: var(--wk-green-light) !important;
      color: var(--wk-green-dark) !important;
    }

    .admin-footer {
      background: #ffffff !important;
      border-top: 1px solid #bbf7d0 !important;
      color: var(--wk-green-dark) !important;
    }

    .admin-footer span {
      color: var(--wk-green-dark) !important;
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
        <a class="nav-link" href="dashboard.php">
          <span class="nav-icon"><i class="bi bi-speedometer2" aria-hidden="true"></i></span>
          <span class="nav-text">Dashboard</span>
        </a>

        <a class="nav-link active" href="data_umkm.php" aria-current="page">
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
        <strong>Admin</strong>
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
            <input class="form-control search-input" type="search" placeholder="Cari data UMKM..." aria-label="Search">
          </form>

          <div class="navbar-actions ms-auto">
            <button class="icon-button theme-toggle" type="button" data-theme-toggle aria-label="Switch color theme" title="Switch color theme">
              <i class="bi bi-sun" data-theme-icon aria-hidden="true"></i>
            </button>

            <div class="dropdown">
              <button class="profile-button dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <span class="profile-name d-none d-sm-inline">Admin</span>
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
                <i class="bi bi-buildings" aria-hidden="true"></i>
              </span>

              <div>
                <p class="eyebrow mb-1">DATA MASTER</p>
                <h1 class="h3 mb-1">Data UMKM</h1>
                <p class="text-muted mb-0">
                  Admin dapat menambahkan dan mengelola akun pelaku UMKM yang terdaftar di WARUNGKU.
                </p>
              </div>
            </div>

            <div class="heading-actions">
              <a class="btn btn-outline-secondary btn-sm" href="dashboard.php">
                <i class="bi bi-arrow-left-circle"></i> Dashboard
              </a>
            </div>
          </div>

          <section class="panel mt-3">
            <div class="panel-header">
              <div>
                <h2 class="h5 mb-1 section-title">
                  <i class="bi bi-plus-circle" aria-hidden="true"></i>
                  <span>Tambah Data UMKM</span>
                </h2>
                <p class="text-muted mb-0">Form ini digunakan untuk membuat akun penjual sekaligus data usaha UMKM.</p>
              </div>
            </div>

            <form action="../proses/proses_umkm.php" method="POST">
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label">Nama Lengkap Pemilik</label>
                  <input type="text" name="nama_lengkap" class="form-control" required>
                </div>

                <div class="col-md-6">
                  <label class="form-label">Username Login</label>
                  <input type="text" name="username" class="form-control" required>
                </div>

                <div class="col-md-6">
                  <label class="form-label">Password Login</label>
                  <input type="text" name="password" class="form-control" value="123" required>
                </div>

                <div class="col-md-6">
                  <label class="form-label">Nama UMKM</label>
                  <input type="text" name="nama_umkm" class="form-control" required>
                </div>

                <div class="col-md-6">
                  <label class="form-label">Nama Pemilik</label>
                  <input type="text" name="nama_pemilik" class="form-control" required>
                </div>

                <div class="col-md-6">
                  <label class="form-label">No WhatsApp</label>
                  <input type="text" name="no_whatsapp" class="form-control" placeholder="081234567890" required>
                </div>

                <div class="col-md-12">
                  <label class="form-label">Alamat</label>
                  <textarea name="alamat" class="form-control" rows="2" placeholder="Masukkan alamat UMKM" required></textarea>
                </div>

                <div class="col-md-12">
                  <label class="form-label">Deskripsi UMKM</label>
                  <textarea name="deskripsi" class="form-control" rows="3" placeholder="Masukkan deskripsi singkat usaha"></textarea>
                </div>
              </div>

              <div class="mt-4">
                <button type="submit" name="tambah_umkm" class="btn btn-success">
                  <i class="bi bi-check-circle"></i> Simpan UMKM
                </button>
              </div>
            </form>
          </section>

          <section class="panel mt-3">
            <div class="panel-header">
              <div>
                <h2 class="h5 mb-1 section-title">
                  <i class="bi bi-table" aria-hidden="true"></i>
                  <span>Daftar UMKM</span>
                </h2>
                <p class="text-muted mb-0">Data pelaku UMKM yang sudah terdaftar di sistem WARUNGKU.</p>
              </div>
            </div>

            <?php if (isset($_GET['pesan']) && $_GET['pesan'] == 'sukses') { ?>
              <div class="alert alert-success">Data UMKM berhasil disimpan.</div>
            <?php } ?>

            <?php if (isset($_GET['pesan']) && $_GET['pesan'] == 'hapus') { ?>
              <div class="alert alert-success">Data UMKM berhasil dihapus.</div>
            <?php } ?>

            <?php if (isset($_GET['pesan']) && $_GET['pesan'] == 'update') { ?>
              <div class="alert alert-success">Data UMKM berhasil diperbarui.</div>
            <?php } ?>

            <?php if (isset($_GET['pesan']) && $_GET['pesan'] == 'username_ada') { ?>
              <div class="alert alert-danger">Username sudah digunakan. Silakan gunakan username lain.</div>
            <?php } ?>

            <div class="table-responsive">
              <table class="table align-middle mb-0">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>Nama UMKM</th>
                    <th>Pemilik</th>
                    <th>Username</th>
                    <th>WhatsApp</th>
                    <th>Alamat</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                  </tr>
                </thead>

                <tbody>
                  <?php
                  $no = 1;
                  if (mysqli_num_rows($data_umkm) > 0) {
                    while ($row = mysqli_fetch_assoc($data_umkm)) {
                  ?>
                      <tr>
                        <td><?php echo $no++; ?></td>
                        <td><b><?php echo htmlspecialchars($row['nama_umkm']); ?></b></td>
                        <td><?php echo htmlspecialchars($row['nama_pemilik']); ?></td>
                        <td><?php echo htmlspecialchars($row['username']); ?></td>
                        <td><?php echo htmlspecialchars($row['no_whatsapp']); ?></td>
                        <td><?php echo htmlspecialchars($row['alamat']); ?></td>
                        <td>
                          <?php if ($row['status'] == 'aktif') { ?>
                            <span class="badge bg-success">Aktif</span>
                          <?php } else { ?>
                            <span class="badge bg-secondary">Nonaktif</span>
                          <?php } ?>
                        </td>
                        <td class="text-end">
                          <a href="edit_umkm.php?id=<?php echo $row['id_umkm']; ?>" class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil-square"></i> Edit
                          </a>

                          <a href="../proses/proses_umkm.php?hapus_umkm=<?php echo $row['id_user']; ?>"
                            class="btn btn-danger btn-sm"
                            onclick="return confirm('Yakin ingin menghapus data UMKM ini?')">
                            <i class="bi bi-trash"></i> Hapus
                          </a>
                        </td>
                      </tr>
                    <?php
                    }
                  } else {
                    ?>
                    <tr>
                      <td colspan="8" class="text-center text-muted">Belum ada data UMKM.</td>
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
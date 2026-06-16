<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php?pesan=belum_login");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: data_umkm.php");
    exit;
}

$id_umkm = $_GET['id'];

$query = mysqli_query($koneksi, "
    SELECT umkm.*, users.nama_lengkap, users.username, users.password
    FROM umkm
    JOIN users ON umkm.id_user = users.id_user
    WHERE umkm.id_umkm = '$id_umkm'
");

$data = mysqli_fetch_assoc($query);

if (!$data) {
    header("Location: data_umkm.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit UMKM | WARUNGKU</title>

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
      background: rgba(255, 255, 255, 0.18) !important;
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
      color: rgba(255, 255, 255, 0.88) !important;
      opacity: 1 !important;
    }

    .sidebar-nav .nav-link:hover {
      background: rgba(255, 255, 255, 0.14) !important;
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

    .admin-navbar {
      background: #ffffff !important;
      border-bottom: 1px solid #bbf7d0 !important;
      box-shadow: 0 8px 28px rgba(6, 78, 59, 0.08) !important;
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
      box-shadow: 0 0 0 0.2rem rgba(21, 128, 61, 0.16) !important;
    }

    h1, h2, h3, h4, h5, h6, p, span, small, label, .text-muted {
      color: var(--wk-green-dark) !important;
      opacity: 1 !important;
    }

    .text-muted {
      color: #166534 !important;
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

    .icon-button,
    .profile-button {
      background: #ffffff !important;
      color: var(--wk-green-dark) !important;
      border: 1px solid #bbf7d0 !important;
    }

    .profile-name,
    .icon-button i {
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

        <a class="nav-link active" href="data_umkm.php">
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
        <img class="avatar-img avatar-md sidebar-user-avatar" src="../template/adminhmd/assets/images/avatar/" alt="Admin">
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
            <input class="form-control search-input" type="search" placeholder="Edit data UMKM..." aria-label="Search">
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
                <i class="bi bi-pencil-square"></i>
              </span>

              <div>
                <p class="eyebrow mb-1">EDIT DATA</p>
                <h1 class="h3 mb-1">Edit Data UMKM</h1>
                <p class="text-muted mb-0">Ubah data akun penjual dan profil UMKM.</p>
              </div>
            </div>

            <div class="heading-actions">
              <a class="btn btn-outline-secondary btn-sm" href="data_umkm.php">
                <i class="bi bi-arrow-left-circle"></i> Kembali
              </a>
            </div>
          </div>

          <section class="panel mt-3">
            <div class="panel-header">
              <div>
                <h2 class="h5 mb-1 section-title">
                  <i class="bi bi-buildings"></i>
                  <span>Form Edit UMKM</span>
                </h2>
                <p class="text-muted mb-0">Silakan ubah data UMKM sesuai kebutuhan.</p>
              </div>
            </div>

            <form action="../proses/proses_umkm.php" method="POST">
              <input type="hidden" name="id_umkm" value="<?php echo $data['id_umkm']; ?>">
              <input type="hidden" name="id_user" value="<?php echo $data['id_user']; ?>">

              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label">Nama Lengkap Pemilik</label>
                  <input type="text" name="nama_lengkap" class="form-control" value="<?php echo htmlspecialchars($data['nama_lengkap']); ?>" required>
                </div>

                <div class="col-md-6">
                  <label class="form-label">Username Login</label>
                  <input type="text" name="username" class="form-control" value="<?php echo htmlspecialchars($data['username']); ?>" required>
                </div>

                <div class="col-md-6">
                  <label class="form-label">Password Login</label>
                  <input type="text" name="password" class="form-control" value="<?php echo htmlspecialchars($data['password']); ?>" required>
                </div>

                <div class="col-md-6">
                  <label class="form-label">Nama UMKM</label>
                  <input type="text" name="nama_umkm" class="form-control" value="<?php echo htmlspecialchars($data['nama_umkm']); ?>" required>
                </div>

                <div class="col-md-6">
                  <label class="form-label">Nama Pemilik</label>
                  <input type="text" name="nama_pemilik" class="form-control" value="<?php echo htmlspecialchars($data['nama_pemilik']); ?>" required>
                </div>

                <div class="col-md-6">
                  <label class="form-label">No WhatsApp</label>
                  <input type="text" name="no_whatsapp" class="form-control" value="<?php echo htmlspecialchars($data['no_whatsapp']); ?>" required>
                </div>

                <div class="col-md-12">
                  <label class="form-label">Alamat</label>
                  <textarea name="alamat" class="form-control" rows="2" required><?php echo htmlspecialchars($data['alamat']); ?></textarea>
                </div>

                <div class="col-md-12">
                  <label class="form-label">Deskripsi UMKM</label>
                  <textarea name="deskripsi" class="form-control" rows="3"><?php echo htmlspecialchars($data['deskripsi']); ?></textarea>
                </div>

                <div class="col-md-6">
                  <label class="form-label">Status UMKM</label>
                  <select name="status" class="form-select" required>
                    <option value="aktif" <?php if ($data['status'] == 'aktif') echo 'selected'; ?>>Aktif</option>
                    <option value="nonaktif" <?php if ($data['status'] == 'nonaktif') echo 'selected'; ?>>Nonaktif</option>
                  </select>
                </div>
              </div>

              <div class="mt-4">
                <button type="submit" name="update_umkm" class="btn btn-success">
                  <i class="bi bi-check-circle"></i> Update UMKM
                </button>

                <a href="data_umkm.php" class="btn btn-outline-secondary">
                  Batal
                </a>
              </div>
            </form>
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
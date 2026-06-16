<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php?pesan=belum_login");
    exit;
}

$edit_mode = false;
$data_edit = null;

if (isset($_GET['edit'])) {
    $edit_mode = true;
    $id_edit = mysqli_real_escape_string($koneksi, $_GET['edit']);

    $query_edit = mysqli_query($koneksi, "SELECT * FROM kategori WHERE id_kategori='$id_edit'");
    $data_edit = mysqli_fetch_assoc($query_edit);

    if (!$data_edit) {
        header("Location: kategori.php");
        exit;
    }
}

$data_kategori = mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY id_kategori DESC");
?>

<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kategori Produk | WARUNGKU</title>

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
    .form-control:focus {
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

    .panel {
      background: #ffffff !important;
      border: 1px solid var(--wk-green-border) !important;
      box-shadow: 0 14px 35px rgba(6,78,59,0.10) !important;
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

    .table thead th {
      background: #dcfce7 !important;
      color: var(--wk-green-dark) !important;
      font-weight: 800 !important;
      border-color: var(--wk-green-border) !important;
    }

    .table tbody td {
      color: var(--wk-green-dark) !important;
      border-color: #e5f7eb !important;
      vertical-align: middle !important;
    }

    .table tbody tr:hover {
      background: #f0fdf4 !important;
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

        <a class="nav-link active" href="kategori.php">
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
            <input class="form-control search-input" type="search" placeholder="Cari kategori produk..." aria-label="Search">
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
                <i class="bi bi-tags"></i>
              </span>

              <div>
                <p class="eyebrow mb-1">DATA MASTER</p>
                <h1 class="h3 mb-1">Kategori Produk</h1>
                <p class="text-muted mb-0">
                  Admin dapat menambahkan, mengedit, dan menghapus kategori produk UMKM.
                </p>
              </div>
            </div>

            <div class="heading-actions">
              <a class="btn btn-outline-secondary btn-sm" href="dashboard.php">
                <i class="bi bi-arrow-left-circle"></i> Dashboard
              </a>
            </div>
          </div>

          <section class="panel mt-3" id="formKategori">
            <div class="panel-header">
              <div>
                <h2 class="h5 mb-1 section-title">
                  <i class="<?php echo $edit_mode ? 'bi bi-pencil-square' : 'bi bi-plus-circle'; ?>"></i>
                  <span><?php echo $edit_mode ? 'Edit Kategori Produk' : 'Tambah Kategori Produk'; ?></span>
                </h2>
                <p class="text-muted mb-0">
                  <?php echo $edit_mode ? 'Ubah data kategori produk yang sudah terdaftar.' : 'Tambahkan kategori agar produk UMKM lebih mudah dikelompokkan.'; ?>
                </p>
              </div>
            </div>

            <form action="../proses/proses_kategori.php" method="POST">
              <?php if ($edit_mode) { ?>
                <input type="hidden" name="id_kategori" value="<?php echo $data_edit['id_kategori']; ?>">
              <?php } ?>

              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label">Nama Kategori</label>
                  <input 
                    type="text" 
                    name="nama_kategori" 
                    class="form-control" 
                    placeholder="Contoh: Makanan"
                    value="<?php echo $edit_mode ? htmlspecialchars($data_edit['nama_kategori']) : ''; ?>" 
                    required>
                </div>

                <div class="col-md-12">
                  <label class="form-label">Deskripsi Kategori</label>
                  <textarea 
                    name="deskripsi" 
                    class="form-control" 
                    rows="3" 
                    placeholder="Masukkan deskripsi kategori"><?php echo $edit_mode ? htmlspecialchars($data_edit['deskripsi']) : ''; ?></textarea>
                </div>
              </div>

              <div class="mt-4">
                <?php if ($edit_mode) { ?>
                  <button type="submit" name="update_kategori" class="btn btn-success">
                    <i class="bi bi-check-circle"></i> Update Kategori
                  </button>

                  <a href="kategori.php" class="btn btn-outline-secondary">
                    Batal
                  </a>
                <?php } else { ?>
                  <button type="submit" name="tambah_kategori" class="btn btn-success">
                    <i class="bi bi-plus-circle"></i> Simpan Kategori
                  </button>
                <?php } ?>
              </div>
            </form>
          </section>

          <section class="panel mt-3">
            <div class="panel-header">
              <div>
                <h2 class="h5 mb-1 section-title">
                  <i class="bi bi-table"></i>
                  <span>Daftar Kategori</span>
                </h2>
                <p class="text-muted mb-0">Data kategori produk yang tersedia di sistem WARUNGKU.</p>
              </div>
            </div>

            <?php if (isset($_GET['pesan']) && $_GET['pesan'] == 'sukses') { ?>
              <div class="alert alert-success">Kategori produk berhasil disimpan.</div>
            <?php } ?>

            <?php if (isset($_GET['pesan']) && $_GET['pesan'] == 'update') { ?>
              <div class="alert alert-success">Kategori produk berhasil diperbarui.</div>
            <?php } ?>

            <?php if (isset($_GET['pesan']) && $_GET['pesan'] == 'hapus') { ?>
              <div class="alert alert-success">Kategori produk berhasil dihapus.</div>
            <?php } ?>

            <?php if (isset($_GET['pesan']) && $_GET['pesan'] == 'nama_ada') { ?>
              <div class="alert alert-danger">Nama kategori sudah digunakan.</div>
            <?php } ?>

            <?php if (isset($_GET['pesan']) && $_GET['pesan'] == 'kategori_dipakai') { ?>
              <div class="alert alert-warning">Kategori tidak bisa dihapus karena masih digunakan oleh produk.</div>
            <?php } ?>

            <div class="table-responsive">
              <table class="table align-middle mb-0">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th>Tanggal Dibuat</th>
                    <th class="text-end">Aksi</th>
                  </tr>
                </thead>

                <tbody>
                  <?php 
                  $no = 1;
                  if (mysqli_num_rows($data_kategori) > 0) {
                    while ($row = mysqli_fetch_assoc($data_kategori)) { 
                  ?>
                    <tr>
                      <td><?php echo $no++; ?></td>
                      <td><b><?php echo htmlspecialchars($row['nama_kategori']); ?></b></td>
                      <td><?php echo htmlspecialchars($row['deskripsi']); ?></td>
                      <td><?php echo date('d-m-Y', strtotime($row['created_at'])); ?></td>
                      <td class="text-end">
                        <a href="kategori.php?edit=<?php echo $row['id_kategori']; ?>#formKategori" class="btn btn-warning btn-sm">
                          <i class="bi bi-pencil-square"></i> Edit
                        </a>

                        <a href="../proses/proses_kategori.php?hapus_kategori=<?php echo $row['id_kategori']; ?>" 
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Yakin ingin menghapus kategori ini?')">
                          <i class="bi bi-trash"></i> Hapus
                        </a>
                      </td>
                    </tr>
                  <?php 
                    }
                  } else { 
                  ?>
                    <tr>
                      <td colspan="5" class="text-center text-muted">Belum ada data kategori.</td>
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
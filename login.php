<?php
session_start();

if (isset($_SESSION['login'])) {
    if ($_SESSION['role'] == 'admin') {
        header("Location: admin/dashboard.php");
        exit;
    } elseif ($_SESSION['role'] == 'umkm') {
        header("Location: umkm/dashboard.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Login WARUNGKU">
  <title>Login | WARUNGKU</title>

  <link rel="stylesheet" href="template/adminhmd/assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="template/adminhmd/assets/vendors/bootstrap-icons/bootstrap-icons.css">
  <link rel="stylesheet" href="template/adminhmd/assets/css/style.css">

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

    html,
    body {
      background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 45%, #ffffff 100%) !important;
      color: var(--wk-green-dark) !important;
      min-height: 100vh;
    }

    .auth-body {
      background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 45%, #ffffff 100%) !important;
      color: var(--wk-green-dark) !important;
    }

    .auth-page {
      background:
        radial-gradient(circle at top left, rgba(34, 197, 94, 0.18), transparent 35%),
        radial-gradient(circle at bottom right, rgba(21, 128, 61, 0.13), transparent 35%),
        linear-gradient(135deg, #f0fdf4 0%, #dcfce7 50%, #ffffff 100%) !important;
      min-height: 100vh;
      padding: 32px 16px;
    }

    .auth-card {
      background: #ffffff !important;
      border: 1px solid var(--wk-green-border) !important;
      box-shadow: 0 24px 60px rgba(6, 78, 59, 0.16) !important;
      color: var(--wk-green-dark) !important;
    }

    .auth-brand {
      color: var(--wk-green-dark) !important;
      text-decoration: none !important;
    }

    .auth-brand strong {
      color: var(--wk-green-dark) !important;
      font-weight: 900 !important;
      letter-spacing: 0.03em;
    }

    .auth-brand small {
      color: var(--wk-green-main) !important;
      opacity: 1 !important;
      font-weight: 600 !important;
    }

    .brand-icon {
      background: linear-gradient(135deg, #15803d 0%, #22c55e 100%) !important;
      color: #ffffff !important;
      box-shadow: 0 10px 24px rgba(21, 128, 61, 0.28) !important;
    }

    .brand-icon i {
      color: #ffffff !important;
    }

    .auth-visual {
      background: #f0fdf4 !important;
      border: 1px solid #bbf7d0 !important;
      border-radius: 16px !important;
      overflow: hidden !important;
      box-shadow: 0 12px 30px rgba(6, 78, 59, 0.08) !important;
    }

    .auth-visual img {
      opacity: 0.95 !important;
      filter: saturate(1.05) contrast(1.02);
    }

    .eyebrow {
      color: var(--wk-green-main) !important;
      font-weight: 900 !important;
      letter-spacing: 0.06em !important;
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
    .text-muted {
      color: var(--wk-green-dark) !important;
      opacity: 1 !important;
    }

    .text-muted {
      color: var(--wk-green-main) !important;
      opacity: 1 !important;
    }

    .form-label {
      color: var(--wk-green-dark) !important;
      font-weight: 700 !important;
    }

    .form-control {
      background: #ffffff !important;
      border: 1px solid var(--wk-green-border) !important;
      color: var(--wk-green-dark) !important;
      font-weight: 500 !important;
    }

    .form-control::placeholder {
      color: #166534 !important;
      opacity: 0.65 !important;
    }

    .form-control:focus {
      background: #ffffff !important;
      border-color: var(--wk-green-main) !important;
      color: var(--wk-green-dark) !important;
      box-shadow: 0 0 0 0.2rem rgba(21, 128, 61, 0.16) !important;
    }

    .form-check-input {
      border-color: var(--wk-green-main) !important;
      background-color: #ffffff !important;
    }

    .form-check-input:checked {
      background-color: var(--wk-green-main) !important;
      border-color: var(--wk-green-main) !important;
    }

    .form-check-label {
      color: var(--wk-green-dark) !important;
      font-weight: 600 !important;
    }

    .btn-primary {
      background: var(--wk-green-main) !important;
      border-color: var(--wk-green-main) !important;
      color: #ffffff !important;
      font-weight: 800 !important;
      box-shadow: 0 12px 24px rgba(21, 128, 61, 0.24) !important;
    }

    .btn-primary:hover {
      background: var(--wk-green-hover) !important;
      border-color: var(--wk-green-hover) !important;
      color: #ffffff !important;
    }

    .btn-primary i {
      color: #ffffff !important;
    }

    .alert-danger {
      background: #fee2e2 !important;
      border-color: #fecaca !important;
      color: #7f1d1d !important;
      font-weight: 600 !important;
    }

    .alert-warning {
      background: #fef9c3 !important;
      border-color: #fde68a !important;
      color: #713f12 !important;
      font-weight: 600 !important;
    }

    .alert-success {
      background: #dcfce7 !important;
      border-color: #bbf7d0 !important;
      color: #064e3b !important;
      font-weight: 700 !important;
    }

    .auth-footer {
      color: var(--wk-green-dark) !important;
      font-weight: 600 !important;
    }

    .auth-footer a {
      color: var(--wk-green-main) !important;
      font-weight: 800 !important;
      text-decoration: none !important;
    }

    .auth-footer a:hover {
      color: var(--wk-green-hover) !important;
      text-decoration: underline !important;
    }

    .icon-button,
    .theme-toggle {
      background: #ffffff !important;
      color: var(--wk-green-dark) !important;
      border: 1px solid var(--wk-green-border) !important;
      box-shadow: 0 10px 24px rgba(6, 78, 59, 0.08) !important;
    }

    .icon-button i,
    .theme-toggle i {
      color: var(--wk-green-dark) !important;
    }

    .icon-button:hover,
    .theme-toggle:hover {
      background: var(--wk-green-light) !important;
      color: var(--wk-green-dark) !important;
    }

    .invalid-feedback {
      color: #b91c1c !important;
      font-weight: 600 !important;
    }

    .login-demo-box {
      background: #f0fdf4;
      border: 1px dashed #86efac;
      border-radius: 12px;
      padding: 12px 14px;
      margin-top: 16px;
      color: var(--wk-green-dark);
      font-size: 13px;
    }

    .login-demo-box b {
      color: var(--wk-green-dark);
    }
  </style>
</head>

<body class="auth-body">

  <button class="icon-button theme-toggle auth-theme-toggle" type="button" data-theme-toggle aria-label="Switch color theme" title="Switch color theme">
    <i class="bi bi-sun" data-theme-icon aria-hidden="true"></i>
  </button>

  <main class="auth-page">
    <section class="auth-card">

      <a class="auth-brand" href="public/index.php">
        <span class="brand-icon">
          <i class="bi bi-shop" aria-hidden="true"></i>
        </span>
        <span>
          <strong>WARUNGKU</strong>
          <small>Sistem Katalog Produk UMKM Warga</small>
        </span>
      </a>

      <div class="auth-visual">
        <img src="template/adminhmd/assets/images/png/dasher-ui-bootstrap-5.jpg" alt="WARUNGKU Dashboard">
      </div>

      <form action="proses/proses_login.php" method="POST" class="needs-validation" novalidate>
        <div class="mb-4">
          <p class="eyebrow mb-1">AKSES SISTEM</p>
          <h1 class="h3 mb-1">Login WARUNGKU</h1>
          <p class="text-muted mb-0">Masuk sebagai Admin atau Pelaku UMKM.</p>
        </div>

        <?php if (isset($_GET['pesan']) && $_GET['pesan'] == 'gagal') { ?>
          <div class="alert alert-danger">
            Username atau password salah!
          </div>
        <?php } ?>

        <?php if (isset($_GET['pesan']) && $_GET['pesan'] == 'belum_login') { ?>
          <div class="alert alert-warning">
            Silakan login terlebih dahulu.
          </div>
        <?php } ?>

        <?php if (isset($_GET['pesan']) && $_GET['pesan'] == 'logout') { ?>
          <div class="alert alert-success">
            Anda berhasil logout.
          </div>
        <?php } ?>

        <div class="mb-3">
          <label class="form-label" for="username">Username</label>
          <input class="form-control" id="username" name="username" type="text" placeholder="Masukkan username" required>
          <div class="invalid-feedback">Username wajib diisi.</div>
        </div>

        <div class="mb-3">
          <label class="form-label" for="password">Password</label>
          <input class="form-control" id="password" name="password" type="password" placeholder="Masukkan password" required>
          <div class="invalid-feedback">Password wajib diisi.</div>
        </div>

        <div class="form-check mb-4">
          <input class="form-check-input" type="checkbox" id="rememberMe">
          <label class="form-check-label" for="rememberMe">Ingat saya</label>
        </div>

        <button class="btn btn-primary w-100" type="submit">
          <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i> Login
        </button>
      </form>

      <div class="auth-footer">
        Pembeli tidak perlu login. 
        <a href="public/index.php">Masuk ke Katalog</a>
      </div>

      <div class="login-demo-box">
        <div>Admin: <b>admin</b> / <b>123</b></div>
        <div>Penjual: <b>penjual</b> / <b>123</b></div>
      </div>

    </section>
  </main>

  <script>
    document.documentElement.setAttribute("data-bs-theme", "light");
    document.documentElement.setAttribute("data-theme", "light");
  </script>

  <script src="template/adminhmd/assets/js/bootstrap.bundle.min.js"></script>
  <script src="template/adminhmd/assets/js/main.js"></script>
</body>
</html>
<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['login']) || $_SESSION['role'] != 'umkm') {
    header("Location: ../login.php?pesan=belum_login");
    exit;
}

$id_user = $_SESSION['id_user'];

$query = mysqli_query($koneksi, "
    SELECT umkm.*, users.nama_lengkap, users.username 
    FROM umkm 
    JOIN users ON umkm.id_user = users.id_user
    WHERE umkm.id_user = '$id_user'
");

$umkm = mysqli_fetch_assoc($query);

if (!$umkm) {
    echo "Data UMKM tidak ditemukan.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil UMKM - WARUNGKU</title>
    <link href="../template/adminhmd/assets/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#f8f9fa;">

<nav class="navbar navbar-dark" style="background:#2f855a;">
    <div class="container-fluid">
        <span class="navbar-brand">WARUNGKU - Penjual</span>
        <a href="../logout.php" class="btn btn-light">Logout</a>
    </div>
</nav>

<div class="container mt-5">
    <h2>Profil UMKM</h2>
    <p>Informasi usaha yang terdaftar pada sistem WARUNGKU.</p>

    <div class="card shadow-sm mt-4">
        <div class="card-body">
            <p><strong>Nama Akun:</strong> <?php echo htmlspecialchars($umkm['nama_lengkap']); ?></p>
            <p><strong>Username:</strong> <?php echo htmlspecialchars($umkm['username']); ?></p>
            <p><strong>Nama UMKM:</strong> <?php echo htmlspecialchars($umkm['nama_umkm']); ?></p>
            <p><strong>Nama Pemilik:</strong> <?php echo htmlspecialchars($umkm['nama_pemilik']); ?></p>
            <p><strong>No WhatsApp:</strong> <?php echo htmlspecialchars($umkm['no_whatsapp']); ?></p>
            <p><strong>Alamat:</strong> <?php echo htmlspecialchars($umkm['alamat']); ?></p>
            <p><strong>Deskripsi:</strong> <?php echo htmlspecialchars($umkm['deskripsi']); ?></p>
            <p><strong>Status:</strong> 
                <span class="badge bg-success"><?php echo htmlspecialchars($umkm['status']); ?></span>
            </p>
        </div>
    </div>

    <a href="dashboard.php" class="btn btn-success mt-4">Kembali ke Dashboard</a>
</div>

</body>
</html>
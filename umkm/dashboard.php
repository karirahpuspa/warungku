<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['login']) || $_SESSION['role'] != 'umkm') {
    header("Location: ../login.php?pesan=belum_login");
    exit;
}

$id_user = $_SESSION['id_user'];

$query_umkm = mysqli_query($koneksi, "SELECT * FROM umkm WHERE id_user='$id_user'");
$data_umkm = mysqli_fetch_assoc($query_umkm);

$id_umkm = $data_umkm['id_umkm'];

$total_produk = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM produk WHERE id_umkm='$id_umkm'"));
$produk_aktif = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM produk WHERE id_umkm='$id_umkm' AND status='aktif'"));
$produk_menunggu = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM produk WHERE id_umkm='$id_umkm' AND status='menunggu'"));
$produk_ditolak = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM produk WHERE id_umkm='$id_umkm' AND status='ditolak'"));
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard Penjual - WARUNGKU</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CDN sementara -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <nav class="navbar navbar-dark bg-success">
        <div class="container-fluid">
            <span class="navbar-brand">WARUNGKU - Penjual</span>
            <a href="../logout.php" class="btn btn-light btn-sm">Logout</a>
        </div>
    </nav>

    <div class="container mt-4">
        <h3>Dashboard Penjual</h3>
        <p>Selamat datang, <b><?php echo $_SESSION['nama_lengkap']; ?></b></p>

        <div class="alert alert-info">
            UMKM: <b><?php echo $data_umkm['nama_umkm']; ?></b>
        </div>

        <div class="row mt-4">
            <div class="col-md-3 mb-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6>Total Produk</h6>
                        <h3><?php echo $total_produk; ?></h3>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6>Produk Aktif</h6>
                        <h3><?php echo $produk_aktif; ?></h3>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6>Menunggu</h6>
                        <h3><?php echo $produk_menunggu; ?></h3>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6>Ditolak</h6>
                        <h3><?php echo $produk_ditolak; ?></h3>
                    </div>
                </div>
            </div>
        </div>

        <hr>

        <h5>Menu Penjual</h5>
        <a href="profil_umkm.php" class="btn btn-outline-success">Profil UMKM</a>
        <a href="produk_saya.php" class="btn btn-outline-success">Produk Saya</a>
        <a href="tambah_produk.php" class="btn btn-outline-success">Tambah Produk</a>

    </div>

</body>

</html>
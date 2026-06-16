<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['login']) || $_SESSION['role'] != 'umkm') {
    header("Location: ../login.php?pesan=belum_login");
    exit;
}

$id_user = $_SESSION['id_user'];

$query_umkm = mysqli_query($koneksi, "
    SELECT * FROM umkm 
    WHERE id_user = '$id_user'
");

$umkm = mysqli_fetch_assoc($query_umkm);

if (!$umkm) {
    echo "Data UMKM tidak ditemukan.";
    exit;
}

$id_umkm = $umkm['id_umkm'];

$query_produk = mysqli_query($koneksi, "
    SELECT produk.*, kategori.nama_kategori
    FROM produk
    JOIN kategori ON produk.id_kategori = kategori.id_kategori
    WHERE produk.id_umkm = '$id_umkm'
    ORDER BY produk.id_produk DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Produk Saya - WARUNGKU</title>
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
    <h2>Produk Saya</h2>
    <p>Daftar produk milik UMKM: <strong><?php echo htmlspecialchars($umkm['nama_umkm']); ?></strong></p>

    <?php if (isset($_GET['pesan']) && $_GET['pesan'] == 'sukses') { ?>
        <div class="alert alert-success">Produk berhasil ditambahkan dan menunggu verifikasi admin.</div>
    <?php } ?>

    <a href="tambah_produk.php" class="btn btn-success mb-3">Tambah Produk</a>
    <a href="dashboard.php" class="btn btn-outline-success mb-3">Kembali</a>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-success">
                    <tr>
                        <th>No</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th>Catatan Admin</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    if (mysqli_num_rows($query_produk) > 0) {
                        while ($row = mysqli_fetch_assoc($query_produk)) {
                    ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo htmlspecialchars($row['nama_produk']); ?></td>
                            <td><?php echo htmlspecialchars($row['nama_kategori']); ?></td>
                            <td>Rp<?php echo number_format($row['harga'], 0, ',', '.'); ?></td>
                            <td><?php echo htmlspecialchars($row['stok']); ?></td>
                            <td>
                                <?php if ($row['status'] == 'aktif') { ?>
                                    <span class="badge bg-success">Aktif</span>
                                <?php } elseif ($row['status'] == 'menunggu') { ?>
                                    <span class="badge bg-warning text-dark">Menunggu</span>
                                <?php } elseif ($row['status'] == 'ditolak') { ?>
                                    <span class="badge bg-danger">Ditolak</span>
                                <?php } else { ?>
                                    <span class="badge bg-secondary">Nonaktif</span>
                                <?php } ?>
                            </td>
                            <td>
                                <?php echo $row['catatan_admin'] ? htmlspecialchars($row['catatan_admin']) : '-'; ?>
                            </td>
                        </tr>
                    <?php 
                        }
                    } else {
                    ?>
                        <tr>
                            <td colspan="7" class="text-center">Belum ada produk.</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
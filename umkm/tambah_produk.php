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

if (isset($_POST['simpan_produk'])) {
    $id_kategori = mysqli_real_escape_string($koneksi, $_POST['id_kategori']);
    $nama_produk = mysqli_real_escape_string($koneksi, $_POST['nama_produk']);
    $harga = mysqli_real_escape_string($koneksi, $_POST['harga']);
    $stok = mysqli_real_escape_string($koneksi, $_POST['stok']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);

    $foto_produk = NULL;

    if (!empty($_FILES['foto_produk']['name'])) {
        $upload_dir = "../uploads/produk/";

        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $nama_file = $_FILES['foto_produk']['name'];
        $tmp_file = $_FILES['foto_produk']['tmp_name'];
        $ext = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));

        $allowed = ['jpg', 'jpeg', 'png', 'webp'];

        if (in_array($ext, $allowed)) {
            $foto_produk = "produk_" . time() . "." . $ext;
            move_uploaded_file($tmp_file, $upload_dir . $foto_produk);
        }
    }

    mysqli_query($koneksi, "
        INSERT INTO produk 
        (id_umkm, id_kategori, nama_produk, harga, stok, deskripsi, foto_produk, status, catatan_admin)
        VALUES
        ('$id_umkm', '$id_kategori', '$nama_produk', '$harga', '$stok', '$deskripsi', '$foto_produk', 'menunggu', NULL)
    ");

    header("Location: produk_saya.php?pesan=sukses");
    exit;
}

$query_kategori = mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY nama_kategori ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Produk - WARUNGKU</title>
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
    <h2>Tambah Produk</h2>
    <p>Tambahkan produk baru untuk UMKM: <strong><?php echo htmlspecialchars($umkm['nama_umkm']); ?></strong></p>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">

                <div class="mb-3">
                    <label class="form-label">Nama Produk</label>
                    <input type="text" name="nama_produk" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori Produk</label>
                    <select name="id_kategori" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php while ($kat = mysqli_fetch_assoc($query_kategori)) { ?>
                            <option value="<?php echo $kat['id_kategori']; ?>">
                                <?php echo htmlspecialchars($kat['nama_kategori']); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Harga</label>
                    <input type="number" name="harga" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Stok</label>
                    <input type="number" name="stok" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi Produk</label>
                    <textarea name="deskripsi" class="form-control" rows="4" required></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Foto Produk</label>
                    <input type="file" name="foto_produk" class="form-control" accept="image/*">
                    <small class="text-muted">Format yang diperbolehkan: JPG, JPEG, PNG, WEBP.</small>
                </div>

                <button type="submit" name="simpan_produk" class="btn btn-success">Simpan Produk</button>
                <a href="dashboard.php" class="btn btn-outline-success">Kembali</a>

            </form>
        </div>
    </div>
</div>

</body>
</html>
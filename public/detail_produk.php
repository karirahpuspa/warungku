<?php
include "../config/koneksi.php";

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id_produk = mysqli_real_escape_string($koneksi, $_GET['id']);

$query = mysqli_query($koneksi, "
    SELECT 
        produk.*,
        umkm.nama_umkm,
        umkm.nama_pemilik,
        umkm.no_whatsapp,
        umkm.alamat,
        kategori.nama_kategori
    FROM produk
    JOIN umkm ON produk.id_umkm = umkm.id_umkm
    JOIN kategori ON produk.id_kategori = kategori.id_kategori
    WHERE produk.id_produk = '$id_produk'
    AND produk.status = 'aktif'
    AND umkm.status = 'aktif'
");

$produk = mysqli_fetch_assoc($query);

if (!$produk) {
    echo "<script>
        alert('Produk tidak ditemukan atau belum aktif.');
        window.location='index.php';
    </script>";
    exit;
}

$nomor_wa = preg_replace('/[^0-9]/', '', $produk['no_whatsapp']);

if (substr($nomor_wa, 0, 1) == '0') {
    $nomor_wa = '62' . substr($nomor_wa, 1);
}

$pesan = "Halo, saya tertarik dengan produk " . $produk['nama_produk'] . " dari " . $produk['nama_umkm'];
$link_wa = "https://wa.me/" . $nomor_wa . "?text=" . urlencode($pesan);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Produk - WARUNGKU</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="../template/adminhmd/assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="../template/adminhmd/assets/vendors/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #f0fdf4;
            font-family: Arial, sans-serif;
            color: #064e3b;
        }

        .navbar-warungku {
            background: linear-gradient(135deg, #064e3b, #15803d);
            padding: 18px 0;
        }

        .navbar-brand {
            color: white !important;
            font-weight: 800;
            font-size: 26px;
        }

        .detail-card {
            background: white;
            border: 1px solid #bbf7d0;
            border-radius: 24px;
            padding: 30px;
            margin-top: 40px;
        }

        .produk-img {
            width: 100%;
            height: 420px;
            object-fit: cover;
            border-radius: 18px;
            background: #dcfce7;
        }

        .produk-placeholder {
            width: 100%;
            height: 420px;
            border-radius: 18px;
            background: linear-gradient(135deg, #bbf7d0, #dcfce7);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #15803d;
            font-size: 80px;
        }

        .badge-kategori {
            background: #dcfce7;
            color: #166534;
            padding: 8px 14px;
            border-radius: 30px;
            font-weight: 700;
        }

        .harga {
            color: #15803d;
            font-weight: 900;
            font-size: 32px;
        }

        .btn-wa {
            background: #25D366;
            color: white;
            font-weight: 800;
            border-radius: 12px;
            padding: 13px 20px;
            text-decoration: none;
            display: inline-block;
        }

        .btn-wa:hover {
            background: #128C7E;
            color: white;
        }

        .btn-back {
            border: 1px solid #15803d;
            color: #15803d;
            font-weight: 700;
            border-radius: 12px;
            padding: 13px 20px;
            text-decoration: none;
            display: inline-block;
        }

        .btn-back:hover {
            background: #15803d;
            color: white;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-warungku">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <i class="bi bi-shop"></i> WARUNGKU
        </a>
    </div>
</nav>

<div class="container">
    <div class="detail-card">
        <div class="row g-4 align-items-start">
            <div class="col-md-6">
                <?php if (!empty($produk['foto_produk'])) { ?>
                    <img src="../uploads/produk/<?php echo htmlspecialchars($produk['foto_produk']); ?>" 
                         class="produk-img" 
                         alt="<?php echo htmlspecialchars($produk['nama_produk']); ?>">
                <?php } else { ?>
                    <div class="produk-placeholder">
                        <i class="bi bi-image"></i>
                    </div>
                <?php } ?>
            </div>

            <div class="col-md-6">
                <span class="badge-kategori">
                    <?php echo htmlspecialchars($produk['nama_kategori']); ?>
                </span>

                <h1 class="mt-3 fw-bold">
                    <?php echo htmlspecialchars($produk['nama_produk']); ?>
                </h1>

                <div class="harga my-3">
                    Rp <?php echo number_format($produk['harga'], 0, ',', '.'); ?>
                </div>

                <p>
                    <strong>Stok:</strong>
                    <?php echo htmlspecialchars($produk['stok']); ?>
                </p>

                <p>
                    <strong>Nama UMKM:</strong>
                    <?php echo htmlspecialchars($produk['nama_umkm']); ?>
                </p>

                <p>
                    <strong>Pemilik:</strong>
                    <?php echo htmlspecialchars($produk['nama_pemilik']); ?>
                </p>

                <p>
                    <strong>Alamat:</strong>
                    <?php echo htmlspecialchars($produk['alamat']); ?>
                </p>

                <hr>

                <h5 class="fw-bold">Deskripsi Produk</h5>
                <p>
                    <?php echo nl2br(htmlspecialchars($produk['deskripsi'])); ?>
                </p>

                <div class="mt-4 d-flex gap-2 flex-wrap">
                    <a href="<?php echo $link_wa; ?>" target="_blank" class="btn-wa">
                        <i class="bi bi-whatsapp"></i> Hubungi Penjual
                    </a>

                    <a href="index.php" class="btn-back">
                        <i class="bi bi-arrow-left"></i> Kembali ke Katalog
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="../template/adminhmd/assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>
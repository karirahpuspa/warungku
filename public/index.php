<?php
include "../config/koneksi.php";

$keyword = isset($_GET['keyword']) ? mysqli_real_escape_string($koneksi, $_GET['keyword']) : '';
$kategori_filter = isset($_GET['kategori']) ? mysqli_real_escape_string($koneksi, $_GET['kategori']) : '';

$where = "WHERE produk.status = 'aktif' AND umkm.status = 'aktif'";

if ($keyword != '') {
    $where .= " AND (produk.nama_produk LIKE '%$keyword%' 
                OR umkm.nama_umkm LIKE '%$keyword%' 
                OR kategori.nama_kategori LIKE '%$keyword%')";
}

if ($kategori_filter != '') {
    $where .= " AND produk.id_kategori = '$kategori_filter'";
}

$query_produk = mysqli_query($koneksi, "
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

$query_kategori = mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY nama_kategori ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>WARUNGKU - Katalog Produk UMKM</title>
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

        .nav-link {
            color: white !important;
            font-weight: 600;
        }

        .hero {
            background: linear-gradient(135deg, #dcfce7, #ffffff);
            border-radius: 24px;
            padding: 50px;
            margin-top: 30px;
            border: 1px solid #bbf7d0;
        }

        .hero h1 {
            font-weight: 900;
            color: #064e3b;
        }

        .hero p {
            font-size: 18px;
            color: #166534;
        }

        .section-title {
            font-weight: 800;
            color: #064e3b;
        }

        .card-produk {
            border: 1px solid #bbf7d0;
            border-radius: 18px;
            overflow: hidden;
            transition: 0.3s;
            background: white;
            height: 100%;
        }

        .card-produk:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 24px rgba(21, 128, 61, 0.15);
        }

        .produk-img {
            width: 100%;
            height: 210px;
            object-fit: cover;
            background: #dcfce7;
        }

        .produk-placeholder {
            height: 210px;
            background: linear-gradient(135deg, #bbf7d0, #dcfce7);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #15803d;
            font-size: 55px;
        }

        .badge-kategori {
            background: #dcfce7;
            color: #166534;
            padding: 7px 12px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 700;
        }

        .harga {
            color: #15803d;
            font-weight: 900;
            font-size: 22px;
        }

        .btn-detail {
            background: #15803d;
            color: white;
            border-radius: 10px;
            font-weight: 700;
            padding: 10px 15px;
            text-decoration: none;
            display: inline-block;
        }

        .btn-detail:hover {
            background: #166534;
            color: white;
        }

        .btn-search {
            background: #15803d;
            color: white;
            font-weight: 700;
        }

        .btn-search:hover {
            background: #166534;
            color: white;
        }

        .filter-box {
            background: white;
            border: 1px solid #bbf7d0;
            padding: 20px;
            border-radius: 18px;
        }

        footer {
            background: #064e3b;
            color: white;
            padding: 20px 0;
            margin-top: 60px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-warungku">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <i class="bi bi-shop"></i> WARUNGKU
        </a>

        <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#katalog">Katalog Produk</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../login.php">Login Admin/UMKM</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container">

    <section class="hero">
        <div class="row align-items-center">
            <div class="col-md-7">
                <h1>WARUNGKU</h1>
                <h4>Wadah Promosi UMKM Ku</h4>
                <p>
                    WARUNGKU adalah sistem katalog produk UMKM warga berbasis web
                    yang membantu pelaku usaha lokal mempromosikan produknya secara digital.
                </p>
                <a href="#katalog" class="btn btn-success btn-lg mt-2">
                    <i class="bi bi-bag-check"></i> Lihat Katalog
                </a>
            </div>

            <div class="col-md-5 text-center mt-4 mt-md-0">
                <i class="bi bi-shop-window" style="font-size: 160px; color:#15803d;"></i>
            </div>
        </div>
    </section>

    <section id="katalog" class="mt-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h2 class="section-title">Katalog Produk UMKM</h2>
                <p class="text-muted mb-0">
                    Produk yang tampil adalah produk yang sudah diverifikasi dan disetujui oleh admin.
                </p>
            </div>
        </div>

        <div class="filter-box mb-4">
            <form method="GET" action="">
                <div class="row g-3">
                    <div class="col-md-5">
                        <input type="text" name="keyword" class="form-control"
                               placeholder="Cari produk, UMKM, atau kategori..."
                               value="<?php echo htmlspecialchars($keyword); ?>">
                    </div>

                    <div class="col-md-4">
                        <select name="kategori" class="form-select">
                            <option value="">Semua Kategori</option>
                            <?php while ($kat = mysqli_fetch_assoc($query_kategori)) { ?>
                                <option value="<?php echo $kat['id_kategori']; ?>"
                                    <?php echo ($kategori_filter == $kat['id_kategori']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($kat['nama_kategori']); ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <button type="submit" class="btn btn-search w-100">
                            <i class="bi bi-search"></i> Cari Produk
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <div class="row g-4">
            <?php if (mysqli_num_rows($query_produk) > 0) { ?>
                <?php while ($produk = mysqli_fetch_assoc($query_produk)) { ?>
                    <div class="col-md-4">
                        <div class="card-produk">
                            <?php if (!empty($produk['foto_produk'])) { ?>
                                <img src="../uploads/produk/<?php echo htmlspecialchars($produk['foto_produk']); ?>" 
                                     class="produk-img" 
                                     alt="<?php echo htmlspecialchars($produk['nama_produk']); ?>">
                            <?php } else { ?>
                                <div class="produk-placeholder">
                                    <i class="bi bi-image"></i>
                                </div>
                            <?php } ?>

                            <div class="p-4">
                                <span class="badge-kategori">
                                    <?php echo htmlspecialchars($produk['nama_kategori']); ?>
                                </span>

                                <h4 class="mt-3 mb-2">
                                    <?php echo htmlspecialchars($produk['nama_produk']); ?>
                                </h4>

                                <p class="text-muted mb-2">
                                    <i class="bi bi-shop"></i>
                                    <?php echo htmlspecialchars($produk['nama_umkm']); ?>
                                </p>

                                <div class="harga mb-3">
                                    Rp <?php echo number_format($produk['harga'], 0, ',', '.'); ?>
                                </div>

                                <p class="text-muted">
                                    <?php 
                                    $deskripsi = strip_tags($produk['deskripsi']);
                                    echo htmlspecialchars(substr($deskripsi, 0, 90)); 
                                    ?>...
                                </p>

                                <a href="detail_produk.php?id=<?php echo $produk['id_produk']; ?>" class="btn-detail w-100 text-center">
                                    <i class="bi bi-eye"></i> Lihat Detail
                                </a>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            <?php } else { ?>
                <div class="col-12">
                    <div class="alert alert-success text-center p-5">
                        <i class="bi bi-info-circle" style="font-size: 45px;"></i>
                        <h4 class="mt-3">Produk belum tersedia</h4>
                        <p class="mb-0">
                            Belum ada produk aktif yang dapat ditampilkan pada katalog.
                        </p>
                    </div>
                </div>
            <?php } ?>
        </div>
    </section>

</div>

<footer>
    <div class="container text-center">
        <strong>WARUNGKU</strong> - Sistem Katalog Produk UMKM Warga Berbasis Web
    </div>
</footer>

<script src="../template/adminhmd/assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php?pesan=belum_login");
    exit;
}

/* =====================================================
   TAMBAH KATEGORI
===================================================== */
if (isset($_POST['tambah_kategori'])) {
    $nama_kategori = mysqli_real_escape_string($koneksi, $_POST['nama_kategori']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);

    $cek = mysqli_query($koneksi, "SELECT * FROM kategori WHERE nama_kategori='$nama_kategori'");

    if (mysqli_num_rows($cek) > 0) {
        header("Location: ../admin/kategori.php?pesan=nama_ada");
        exit;
    }

    mysqli_query($koneksi, "
        INSERT INTO kategori (nama_kategori, deskripsi)
        VALUES ('$nama_kategori', '$deskripsi')
    ");

    header("Location: ../admin/kategori.php?pesan=sukses");
    exit;
}

/* =====================================================
   UPDATE KATEGORI
===================================================== */
if (isset($_POST['update_kategori'])) {
    $id_kategori = mysqli_real_escape_string($koneksi, $_POST['id_kategori']);
    $nama_kategori = mysqli_real_escape_string($koneksi, $_POST['nama_kategori']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);

    $cek = mysqli_query($koneksi, "
        SELECT * FROM kategori 
        WHERE nama_kategori='$nama_kategori' 
        AND id_kategori != '$id_kategori'
    ");

    if (mysqli_num_rows($cek) > 0) {
        header("Location: ../admin/kategori.php?edit=$id_kategori&pesan=nama_ada");
        exit;
    }

    mysqli_query($koneksi, "
        UPDATE kategori SET
            nama_kategori = '$nama_kategori',
            deskripsi = '$deskripsi'
        WHERE id_kategori = '$id_kategori'
    ");

    header("Location: ../admin/kategori.php?pesan=update");
    exit;
}

/* =====================================================
   HAPUS KATEGORI
   Kategori tidak boleh dihapus jika masih dipakai produk.
===================================================== */
if (isset($_GET['hapus_kategori'])) {
    $id_kategori = mysqli_real_escape_string($koneksi, $_GET['hapus_kategori']);

    $cek_produk = mysqli_query($koneksi, "SELECT * FROM produk WHERE id_kategori='$id_kategori'");

    if (mysqli_num_rows($cek_produk) > 0) {
        header("Location: ../admin/kategori.php?pesan=kategori_dipakai");
        exit;
    }

    mysqli_query($koneksi, "DELETE FROM kategori WHERE id_kategori='$id_kategori'");

    header("Location: ../admin/kategori.php?pesan=hapus");
    exit;
}

header("Location: ../admin/kategori.php");
exit;
?>
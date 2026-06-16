<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: ../login.php?pesan=belum_login");
    exit;
}

/* =====================================================
   ADMIN: SETUJUI PRODUK
===================================================== */
if (isset($_GET['setujui_produk'])) {
    if ($_SESSION['role'] != 'admin') {
        header("Location: ../login.php?pesan=belum_login");
        exit;
    }

    $id_produk = mysqli_real_escape_string($koneksi, $_GET['setujui_produk']);

    mysqli_query($koneksi, "
        UPDATE produk SET 
            status='aktif',
            catatan_admin=NULL
        WHERE id_produk='$id_produk'
    ");

    header("Location: ../admin/verifikasi_produk.php?pesan=setujui");
    exit;
}

/* =====================================================
   ADMIN: TOLAK PRODUK
===================================================== */
if (isset($_GET['tolak_produk'])) {
    if ($_SESSION['role'] != 'admin') {
        header("Location: ../login.php?pesan=belum_login");
        exit;
    }

    $id_produk = mysqli_real_escape_string($koneksi, $_GET['tolak_produk']);

    mysqli_query($koneksi, "
        UPDATE produk SET 
            status='ditolak',
            catatan_admin='Produk ditolak oleh admin. Silakan perbaiki data produk.'
        WHERE id_produk='$id_produk'
    ");

    header("Location: ../admin/verifikasi_produk.php?pesan=tolak");
    exit;
}

/* =====================================================
   ADMIN: NONAKTIFKAN PRODUK
===================================================== */
if (isset($_GET['nonaktif_produk'])) {
    if ($_SESSION['role'] != 'admin') {
        header("Location: ../login.php?pesan=belum_login");
        exit;
    }

    $id_produk = mysqli_real_escape_string($koneksi, $_GET['nonaktif_produk']);

    mysqli_query($koneksi, "
        UPDATE produk SET 
            status='nonaktif',
            catatan_admin='Produk dinonaktifkan oleh admin.'
        WHERE id_produk='$id_produk'
    ");

    header("Location: ../admin/verifikasi_produk.php?pesan=nonaktif");
    exit;
}

/* =====================================================
   ADMIN: KEMBALIKAN KE MENUNGGU
===================================================== */
if (isset($_GET['menunggu_produk'])) {
    if ($_SESSION['role'] != 'admin') {
        header("Location: ../login.php?pesan=belum_login");
        exit;
    }

    $id_produk = mysqli_real_escape_string($koneksi, $_GET['menunggu_produk']);

    mysqli_query($koneksi, "
        UPDATE produk SET 
            status='menunggu',
            catatan_admin=NULL
        WHERE id_produk='$id_produk'
    ");

    header("Location: ../admin/verifikasi_produk.php?pesan=menunggu");
    exit;
}

header("Location: ../admin/verifikasi_produk.php");
exit;
?>
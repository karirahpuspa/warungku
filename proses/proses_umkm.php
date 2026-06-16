<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php?pesan=belum_login");
    exit;
}

/* =====================================================
   TAMBAH DATA UMKM
===================================================== */
if (isset($_POST['tambah_umkm'])) {
    $nama_lengkap = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);
    $nama_umkm = mysqli_real_escape_string($koneksi, $_POST['nama_umkm']);
    $nama_pemilik = mysqli_real_escape_string($koneksi, $_POST['nama_pemilik']);
    $no_whatsapp = mysqli_real_escape_string($koneksi, $_POST['no_whatsapp']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);

    $cek_username = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'");

    if (mysqli_num_rows($cek_username) > 0) {
        header("Location: ../admin/data_umkm.php?pesan=username_ada");
        exit;
    }

    mysqli_query($koneksi, "
        INSERT INTO users (nama_lengkap, username, password, role, status)
        VALUES ('$nama_lengkap', '$username', '$password', 'umkm', 'aktif')
    ");

    $id_user = mysqli_insert_id($koneksi);

    mysqli_query($koneksi, "
        INSERT INTO umkm 
        (id_user, nama_umkm, nama_pemilik, no_whatsapp, alamat, deskripsi, status)
        VALUES 
        ('$id_user', '$nama_umkm', '$nama_pemilik', '$no_whatsapp', '$alamat', '$deskripsi', 'aktif')
    ");

    header("Location: ../admin/data_umkm.php?pesan=sukses");
    exit;
}

/* =====================================================
   UPDATE DATA UMKM
===================================================== */
if (isset($_POST['update_umkm'])) {
    $id_umkm = mysqli_real_escape_string($koneksi, $_POST['id_umkm']);
    $id_user = mysqli_real_escape_string($koneksi, $_POST['id_user']);

    $nama_lengkap = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);
    $nama_umkm = mysqli_real_escape_string($koneksi, $_POST['nama_umkm']);
    $nama_pemilik = mysqli_real_escape_string($koneksi, $_POST['nama_pemilik']);
    $no_whatsapp = mysqli_real_escape_string($koneksi, $_POST['no_whatsapp']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    $status = mysqli_real_escape_string($koneksi, $_POST['status']);

    $cek_username = mysqli_query($koneksi, "
        SELECT * FROM users 
        WHERE username='$username' 
        AND id_user != '$id_user'
    ");

    if (mysqli_num_rows($cek_username) > 0) {
        header("Location: ../admin/edit_umkm.php?id=$id_umkm&pesan=username_ada");
        exit;
    }

    mysqli_query($koneksi, "
        UPDATE users SET
            nama_lengkap = '$nama_lengkap',
            username = '$username',
            password = '$password',
            status = '$status'
        WHERE id_user = '$id_user'
    ");

    mysqli_query($koneksi, "
        UPDATE umkm SET
            nama_umkm = '$nama_umkm',
            nama_pemilik = '$nama_pemilik',
            no_whatsapp = '$no_whatsapp',
            alamat = '$alamat',
            deskripsi = '$deskripsi',
            status = '$status'
        WHERE id_umkm = '$id_umkm'
    ");

    header("Location: ../admin/data_umkm.php?pesan=update");
    exit;
}

/* =====================================================
   HAPUS DATA UMKM
   Menghapus dari tabel users.
   Data UMKM ikut terhapus karena foreign key ON DELETE CASCADE.
===================================================== */
if (isset($_GET['hapus_umkm'])) {
    $id_user = mysqli_real_escape_string($koneksi, $_GET['hapus_umkm']);

    mysqli_query($koneksi, "DELETE FROM users WHERE id_user='$id_user' AND role='umkm'");

    header("Location: ../admin/data_umkm.php?pesan=hapus");
    exit;
}

header("Location: ../admin/data_umkm.php");
exit;
?>
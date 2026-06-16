<?php
session_start();
include "../config/koneksi.php";

$username = mysqli_real_escape_string($koneksi, $_POST['username']);
$password = mysqli_real_escape_string($koneksi, $_POST['password']);

$query = mysqli_query($koneksi, "SELECT * FROM users 
                                WHERE username='$username' 
                                AND password='$password' 
                                AND status='aktif'");

$data = mysqli_fetch_assoc($query);

if ($data) {
    $_SESSION['login'] = true;
    $_SESSION['id_user'] = $data['id_user'];
    $_SESSION['nama_lengkap'] = $data['nama_lengkap'];
    $_SESSION['username'] = $data['username'];
    $_SESSION['role'] = $data['role'];

    if ($data['role'] == 'admin') {
        header("Location: ../admin/dashboard.php");
        exit;
    } elseif ($data['role'] == 'umkm') {
        header("Location: ../umkm/dashboard.php");
        exit;
    } else {
        header("Location: ../login.php?pesan=gagal");
        exit;
    }
} else {
    header("Location: ../login.php?pesan=gagal");
    exit;
}
?>
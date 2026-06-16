-- =====================================================
-- DATABASE PROJECT WARUNGKU
-- Sistem Katalog Produk UMKM Warga Berbasis Web
-- =====================================================

DROP DATABASE IF EXISTS db_warungku;
CREATE DATABASE db_warungku;
USE db_warungku;

-- =====================================================
-- TABEL USERS
-- Digunakan untuk login admin dan pelaku UMKM
-- =====================================================

CREATE TABLE users (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    nama_lengkap VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(100) NOT NULL,
    role ENUM('admin', 'umkm') NOT NULL,
    status ENUM('aktif', 'nonaktif') DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================================================
-- TABEL UMKM
-- Menyimpan data usaha milik pelaku UMKM
-- Satu akun UMKM terhubung dengan satu data UMKM
-- =====================================================

CREATE TABLE umkm (
    id_umkm INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT NOT NULL,
    nama_umkm VARCHAR(100) NOT NULL,
    nama_pemilik VARCHAR(100) NOT NULL,
    no_whatsapp VARCHAR(20) NOT NULL,
    alamat TEXT NOT NULL,
    deskripsi TEXT,
    logo VARCHAR(255) DEFAULT NULL,
    status ENUM('aktif', 'nonaktif') DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_umkm_user
    FOREIGN KEY (id_user) REFERENCES users(id_user)
    ON DELETE CASCADE
    ON UPDATE CASCADE
);

-- =====================================================
-- TABEL KATEGORI
-- Menyimpan kategori produk
-- Contoh: makanan, minuman, fashion, jasa
-- =====================================================

CREATE TABLE kategori (
    id_kategori INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================================================
-- TABEL PRODUK
-- Menyimpan produk yang ditambahkan oleh pelaku UMKM
-- Produk baru otomatis berstatus "menunggu"
-- Setelah admin setujui, status berubah menjadi "aktif"
-- =====================================================

CREATE TABLE produk (
    id_produk INT AUTO_INCREMENT PRIMARY KEY,
    id_umkm INT NOT NULL,
    id_kategori INT NOT NULL,
    nama_produk VARCHAR(150) NOT NULL,
    harga INT NOT NULL,
    stok INT DEFAULT 0,
    deskripsi TEXT,
    foto_produk VARCHAR(255) DEFAULT NULL,
    status ENUM('menunggu', 'aktif', 'ditolak', 'nonaktif') DEFAULT 'menunggu',
    catatan_admin TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_produk_umkm
    FOREIGN KEY (id_umkm) REFERENCES umkm(id_umkm)
    ON DELETE CASCADE
    ON UPDATE CASCADE,

    CONSTRAINT fk_produk_kategori
    FOREIGN KEY (id_kategori) REFERENCES kategori(id_kategori)
    ON DELETE CASCADE
    ON UPDATE CASCADE
);

-- =====================================================
-- DATA AWAL USERS
-- Akun login awal untuk demo project
-- =====================================================

INSERT INTO users 
(nama_lengkap, username, password, role, status) 
VALUES
('Administrator WARUNGKU', 'admin', '123', 'admin', 'aktif'),
('Penjual UMKM', 'penjual', '123', 'umkm', 'aktif');

-- =====================================================
-- DATA AWAL UMKM
-- Akun penjual terhubung ke data UMKM ini
-- id_user = 2 karena user penjual dibuat setelah admin
-- =====================================================

INSERT INTO umkm 
(id_user, nama_umkm, nama_pemilik, no_whatsapp, alamat, deskripsi, logo, status)
VALUES
(
    2,
    'Dapur Bu Sari',
    'Sari Wijaya',
    '081234567890',
    'Jl. Mawar No. 10, Surabaya',
    'UMKM makanan rumahan yang menjual aneka kue basah, jajanan, dan makanan siap saji.',
    NULL,
    'aktif'
);

-- =====================================================
-- DATA AWAL KATEGORI PRODUK
-- =====================================================

INSERT INTO kategori 
(nama_kategori, deskripsi)
VALUES
('Makanan', 'Produk makanan rumahan, kue, jajanan, dan makanan siap saji'),
('Minuman', 'Produk minuman segar, kopi, jus, dan minuman kemasan'),
('Kerajinan', 'Produk kerajinan tangan atau produk handmade'),
('Fashion', 'Produk pakaian, tas, sepatu, dan aksesoris'),
('Jasa', 'Layanan jasa dari pelaku UMKM'),
('Lainnya', 'Kategori produk lainnya');

-- =====================================================
-- DATA AWAL PRODUK
-- Data contoh untuk testing halaman katalog
-- =====================================================

INSERT INTO produk 
(id_umkm, id_kategori, nama_produk, harga, stok, deskripsi, foto_produk, status, catatan_admin)
VALUES
(
    1,
    1,
    'Brownies Lumer',
    25000,
    20,
    'Brownies coklat lumer dengan topping melimpah, cocok untuk camilan keluarga.',
    NULL,
    'aktif',
    NULL
),
(
    1,
    1,
    'Kue Lumpur Pandan',
    3000,
    50,
    'Kue lumpur pandan lembut dengan aroma pandan yang khas.',
    NULL,
    'aktif',
    NULL
),
(
    1,
    2,
    'Es Coklat Premium',
    8000,
    30,
    'Minuman es coklat segar dengan rasa manis dan creamy.',
    NULL,
    'menunggu',
    NULL
),
(
    1,
    1,
    'Nasi Box Rumahan',
    18000,
    15,
    'Nasi box lengkap dengan lauk rumahan, cocok untuk acara kecil.',
    NULL,
    'ditolak',
    'Foto produk kurang jelas, silakan upload ulang.'
);
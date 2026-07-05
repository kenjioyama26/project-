-- =====================================================
--  DATABASE TOKO ONLINE SEDERHANA
--  Mata Kuliah Pemrograman Web
-- =====================================================
--  Cara import:
--  1. Buka phpMyAdmin (http://localhost/phpmyadmin)
--  2. Klik tab "Import"
--  3. Pilih file ini (db_toko_online.sql) lalu klik "Go"
--
--  Atau lewat terminal:
--  mysql -u root -p < db_toko_online.sql
-- =====================================================

-- Buat database jika belum ada, lalu gunakan
CREATE DATABASE IF NOT EXISTS db_toko_online
    CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE db_toko_online;

-- Hapus tabel lama (urut dari anak ke induk) agar import bisa diulang
DROP TABLE IF EXISTS detail_pesanan;
DROP TABLE IF EXISTS pesanan;
DROP TABLE IF EXISTS produk;
DROP TABLE IF EXISTS pelanggan;
DROP TABLE IF EXISTS admin;

-- =====================================================
--  TABEL ADMIN
-- =====================================================
CREATE TABLE admin (
    id_admin INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL
);

-- Akun admin default => username: admin | password: admin123
-- Password disimpan dalam bentuk hash (password_hash bcrypt).
INSERT INTO admin (username, password) VALUES
('admin', '$2y$10$ZIlQr9p/a8VjTeTkJSOX4elLTbE7pmLRB1//zVXTon65axQ6Grruu');

-- =====================================================
--  TABEL PELANGGAN (akun pembeli)
-- =====================================================
CREATE TABLE pelanggan (
    id_pelanggan INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    no_hp VARCHAR(20),
    alamat TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Akun pelanggan contoh => email: pelanggan@email.com | password: pelanggan123
INSERT INTO pelanggan (nama, email, password, no_hp, alamat) VALUES
('Pelanggan Contoh', 'pelanggan@email.com', '$2y$10$/87ueCc1dbwKLkb45m0CcexS9cV4UeZL6cgfYALt00oX0OfE3rYZa', '081234567890', 'Jl. Contoh No. 1, Pekanbaru, Riau');

-- =====================================================
--  TABEL PRODUK
-- =====================================================
CREATE TABLE produk (
    id_produk INT AUTO_INCREMENT PRIMARY KEY,
    nama_produk VARCHAR(100) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    harga INT NOT NULL,
    stok INT NOT NULL,
    deskripsi TEXT,
    gambar VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO produk (nama_produk, kategori, harga, stok, deskripsi, gambar) VALUES
('Headphone Wireless Pro', 'Elektronik', 350000, 15, 'Headphone bluetooth dengan kualitas suara jernih, noise cancelling, dan baterai tahan hingga 30 jam. Cocok untuk mendengarkan musik maupun meeting online.', 'produk1.png'),
('Smartwatch Sport X', 'Elektronik', 525000, 10, 'Jam tangan pintar dengan fitur pemantau detak jantung, langkah kaki, notifikasi pesan, dan tahan air. Layar AMOLED cerah dan baterai awet.', 'produk2.png'),
('Speaker Bluetooth Mini', 'Elektronik', 199000, 25, 'Speaker portabel ukuran mini dengan suara bass yang menggelegar. Ringan, mudah dibawa, dan tahan percikan air.', 'produk3.png'),
('Power Bank 20000mAh', 'Elektronik', 245000, 18, 'Power bank kapasitas besar 20000mAh dengan dua port USB dan fast charging. Mampu mengisi smartphone hingga 4-5 kali.', 'produk4.png'),
('Kaos Polos Premium', 'Fashion', 89000, 40, 'Kaos polos bahan katun combed 30s yang adem dan nyaman dipakai sehari-hari. Tersedia berbagai warna netral.', 'produk5.png'),
('Jaket Hoodie Unisex', 'Fashion', 175000, 22, 'Jaket hoodie berbahan fleece tebal dan hangat. Desain unisex yang cocok untuk pria maupun wanita. Lengkap dengan kantong depan.', 'produk6.png'),
('Topi Baseball Classic', 'Fashion', 65000, 35, 'Topi baseball klasik dengan bahan berkualitas dan strap belakang yang bisa disesuaikan. Gaya kasual untuk segala suasana.', 'produk7.png'),
('Dompet Kulit Pria', 'Aksesoris', 145000, 20, 'Dompet kulit asli berwarna cokelat dengan banyak slot kartu dan kompartemen uang. Desain elegan dan tahan lama.', 'produk11.png'),
('Tas Selempang Kanvas', 'Aksesoris', 165000, 16, 'Tas selempang berbahan kanvas tebal dengan banyak ruang penyimpanan. Cocok untuk membawa laptop, buku, dan barang harian.', 'produk12.png');

-- =====================================================
--  TABEL PESANAN
-- =====================================================
CREATE TABLE pesanan (
    id_pesanan INT AUTO_INCREMENT PRIMARY KEY,
    id_pelanggan INT DEFAULT NULL,
    nama_pembeli VARCHAR(100) NOT NULL,
    no_hp VARCHAR(20) NOT NULL,
    alamat TEXT NOT NULL,
    metode_pembayaran VARCHAR(50) NOT NULL,
    catatan TEXT,
    total_harga INT NOT NULL,
    status VARCHAR(50) DEFAULT 'Menunggu Konfirmasi',
    tanggal_pesanan TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_pelanggan) REFERENCES pelanggan(id_pelanggan) ON DELETE SET NULL
);

-- =====================================================
--  TABEL DETAIL PESANAN
-- =====================================================
CREATE TABLE detail_pesanan (
    id_detail INT AUTO_INCREMENT PRIMARY KEY,
    id_pesanan INT NOT NULL,
    id_produk INT NOT NULL,
    nama_produk VARCHAR(100) NOT NULL,
    harga INT NOT NULL,
    jumlah INT NOT NULL,
    subtotal INT NOT NULL,
    FOREIGN KEY (id_pesanan) REFERENCES pesanan(id_pesanan) ON DELETE CASCADE,
    FOREIGN KEY (id_produk) REFERENCES produk(id_produk)
);

-- Selesai. Database siap digunakan.

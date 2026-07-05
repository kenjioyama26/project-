<?php
/**
 * File Koneksi Database
 * -----------------------------------------------
 * Sesuaikan nilai di bawah ini dengan konfigurasi
 * server MySQL Anda (XAMPP/Laragon biasanya pakai
 * user "root" dan password kosong "").
 */

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'db_toko_online');

// Membuat koneksi ke MySQL menggunakan mysqli
$koneksi = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Cek apakah koneksi berhasil
if ($koneksi->connect_error) {
    die('Koneksi ke database gagal: ' . $koneksi->connect_error);
}

// Set charset agar karakter (rupiah, dll) tampil benar
$koneksi->set_charset('utf8mb4');

/**
 * Fungsi bantu untuk membersihkan output agar aman dari XSS.
 * Dipakai setiap kali menampilkan data dari database/user.
 */
function e($teks)
{
    return htmlspecialchars($teks ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Fungsi bantu untuk format harga ke format Rupiah.
 * Contoh: 150000 -> Rp 150.000
 */
function rupiah($angka)
{
    return 'Rp ' . number_format((int) $angka, 0, ',', '.');
}

/**
 * Daftar status pesanan yang tersedia.
 */
function daftar_status()
{
    return ['Menunggu Konfirmasi', 'Diproses', 'Dikirim', 'Selesai', 'Dibatalkan'];
}

/**
 * Mengembalikan nama class CSS untuk warna status pesanan.
 */
function status_class($status)
{
    $map = [
        'Menunggu Konfirmasi' => 'st-menunggu',
        'Diproses'            => 'st-diproses',
        'Dikirim'             => 'st-dikirim',
        'Selesai'             => 'st-selesai',
        'Dibatalkan'          => 'st-dibatalkan',
    ];
    return $map[$status] ?? 'st-menunggu';
}

/**
 * Mencetak badge/pill status pesanan beserta warnanya.
 */
function status_pill($status)
{
    return '<span class="status-pill ' . status_class($status) . '"><span class="dot"></span>' . e($status) . '</span>';
}

/**
 * Mengecek apakah pengunjung sudah login sebagai pelanggan.
 */
function pelanggan_login()
{
    return !empty($_SESSION['pelanggan_login']);
}

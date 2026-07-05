<?php
/**
 * Logout Pelanggan
 * Menghapus data login pelanggan & mengosongkan keranjang,
 * lalu kembali ke beranda.
 */
session_start();

unset($_SESSION['pelanggan_login'], $_SESSION['pelanggan_id'], $_SESSION['pelanggan_nama']);
$_SESSION['keranjang'] = []; // kosongkan keranjang agar tidak terbawa ke akun lain

$_SESSION['flash'] = ['tipe' => 'info', 'pesan' => 'Anda telah keluar dari akun.'];
header('Location: index.php');
exit;

<?php
/**
 * Pemeriksa Login Admin
 * Disertakan di setiap halaman admin (kecuali login.php).
 * Jika belum login, akan diarahkan ke halaman login.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/koneksi.php';

if (empty($_SESSION['admin_login'])) {
    $_SESSION['flash'] = ['tipe' => 'danger', 'pesan' => 'Silakan login terlebih dahulu untuk mengakses halaman admin.'];
    header('Location: login.php');
    exit;
}

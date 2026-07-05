<?php
/**
 * Header & Navbar (dipakai di semua halaman pengguna)
 * --------------------------------------------------
 * Cara pakai di tiap halaman:
 *   $page_title = 'Judul Halaman';   // opsional
 *   $active = 'home';                // home | produk | keranjang | checkout
 *   require_once 'config/header.php';
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/koneksi.php';

// Hitung jumlah item di keranjang (untuk badge navbar)
$jml_keranjang = 0;
if (!empty($_SESSION['keranjang'])) {
    foreach ($_SESSION['keranjang'] as $item) {
        $jml_keranjang += (int) $item['jumlah'];
    }
}

// Status login pelanggan (untuk menu navbar)
$sudah_login = pelanggan_login();
$nama_pelanggan = $_SESSION['pelanggan_nama'] ?? '';
$nama_depan = $nama_pelanggan !== '' ? explode(' ', trim($nama_pelanggan))[0] : '';

$active = $active ?? '';
$page_title = $page_title ?? 'Beranda';
$nama_toko = 'Toko Pan';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($page_title) ?> &middot; <?= $nama_toko ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="navbar">
        <div class="container navbar-inner">
            <a href="index.php" class="brand">
                <span class="logo">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                </span>
                Toko <b>Pan</b>
            </a>

            <button class="nav-toggle" id="navToggle" aria-label="Menu">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><line x1="4" y1="7" x2="20" y2="7"/><line x1="4" y1="12" x2="20" y2="12"/><line x1="4" y1="17" x2="20" y2="17"/></svg>
            </button>

            <nav class="nav-menu" id="navMenu">
                <a href="index.php" class="<?= $active === 'home' ? 'active' : '' ?>">Home</a>
                <a href="produk.php" class="<?= $active === 'produk' ? 'active' : '' ?>">Produk</a>
                <a href="keranjang.php" class="cart-link <?= $active === 'keranjang' ? 'active' : '' ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/></svg>
                    Keranjang
                    <?php if ($jml_keranjang > 0): ?><span class="cart-count"><?= $jml_keranjang ?></span><?php endif; ?>
                </a>
                <?php if ($sudah_login): ?>
                    <a href="pesanan_saya.php" class="<?= $active === 'pesanan' ? 'active' : '' ?>">Pesanan Saya</a>
                    <span class="nav-hi">Halo, <?= e($nama_depan) ?></span>
                    <a href="logout.php" class="btn-login">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="<?= $active === 'login' ? 'active' : '' ?>">Masuk</a>
                    <a href="daftar.php" class="btn-login">Daftar</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <main class="main">

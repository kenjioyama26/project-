<?php
/**
 * Header Admin (sidebar + topbar)
 * --------------------------------------------------
 * Cara pakai:
 *   $page_title  = 'Dashboard';
 *   $active_menu = 'dashboard'; // dashboard | produk | tambah | pesanan
 *   require_once 'cek_login.php';
 *   require_once '_header.php';
 */
$page_title  = $page_title ?? 'Admin';
$active_menu = $active_menu ?? '';
$admin_user  = $_SESSION['admin_username'] ?? 'Admin';
$inisial     = strtoupper(substr($admin_user, 0, 1));

function menu_active($m, $current) { return $m === $current ? 'active' : ''; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($page_title) ?> &middot; Admin Toko Pan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin-body">
<div class="admin-shell">

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <span class="logo">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
            </span>
            Toko Pan
        </div>
        <nav class="sidebar-nav">
            <div class="sn-label">Menu Utama</div>
            <a href="dashboard.php" class="<?= menu_active('dashboard', $active_menu) ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="9"/><rect x="14" y="3" width="7" height="5"/><rect x="14" y="12" width="7" height="9"/><rect x="3" y="16" width="7" height="5"/></svg>
                Dashboard
            </a>
            <a href="produk.php" class="<?= menu_active('produk', $active_menu) ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                Data Produk
            </a>
            <a href="tambah_produk.php" class="<?= menu_active('tambah', $active_menu) ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Tambah Produk
            </a>
            <a href="pesanan.php" class="<?= menu_active('pesanan', $active_menu) ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 2h6a2 2 0 0 1 2 2v2h2a1 1 0 0 1 1 1v13a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a1 1 0 0 1 1-1h2V4a2 2 0 0 1 2-2Z"/><path d="M9 6V4h6v2"/><path d="m9 14 2 2 4-4"/></svg>
                Data Pesanan
            </a>
            <div class="sn-label">Lainnya</div>
            <a href="../index.php" target="_blank">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                Lihat Toko
            </a>
            <a href="logout.php" onclick="return konfirmasi('Yakin ingin keluar dari akun admin?')">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                Logout
            </a>
        </nav>
        <div class="sidebar-foot">
            <a href="logout.php" class="btn btn-outline btn-sm btn-block" style="background:transparent;color:#aebbb5;border-color:rgba(255,255,255,.15)" onclick="return konfirmasi('Yakin ingin keluar dari akun admin?')">Keluar</a>
        </div>
    </aside>
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <!-- Konten utama -->
    <div class="admin-main">
        <div class="admin-topbar">
            <div style="display:flex;align-items:center;gap:12px">
                <button class="admin-toggle" id="adminToggle" aria-label="Menu">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><line x1="4" y1="7" x2="20" y2="7"/><line x1="4" y1="12" x2="20" y2="12"/><line x1="4" y1="17" x2="20" y2="17"/></svg>
                </button>
                <div class="at-title"><?= e($page_title) ?></div>
            </div>
            <div class="at-user">
                <span><?= e($admin_user) ?></span>
                <span class="at-avatar"><?= e($inisial) ?></span>
            </div>
        </div>

        <div class="admin-content">

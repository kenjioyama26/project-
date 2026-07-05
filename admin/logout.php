<?php
/**
 * Logout Admin
 * Menghapus data login admin dari session lalu kembali ke halaman login.
 */
session_start();

// Hapus penanda login admin
unset($_SESSION['admin_login'], $_SESSION['admin_id'], $_SESSION['admin_username']);

header('Location: login.php');
exit;

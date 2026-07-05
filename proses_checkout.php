<?php
/**
 * Proses Checkout
 * ----------------------------------------------------
 * - Memvalidasi data form checkout
 * - Menyimpan data ke tabel `pesanan` dan `detail_pesanan`
 * - Mengurangi stok produk sesuai jumlah yang dibeli
 * - Mengosongkan keranjang lalu mengarahkan ke invoice
 *
 * Semua proses dibungkus transaksi agar data konsisten.
 */
session_start();
require_once 'config/koneksi.php';

// Hanya untuk pelanggan yang sudah login
if (!pelanggan_login()) {
    $_SESSION['flash'] = ['tipe' => 'info', 'pesan' => 'Silakan login terlebih dahulu untuk melanjutkan.'];
    header('Location: login.php');
    exit;
}

// Hanya boleh diakses lewat POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: checkout.php');
    exit;
}

// Keranjang tidak boleh kosong
if (empty($_SESSION['keranjang'])) {
    $_SESSION['flash'] = ['tipe' => 'info', 'pesan' => 'Keranjang masih kosong.'];
    header('Location: keranjang.php');
    exit;
}

// Ambil & rapikan input
$nama   = trim($_POST['nama_pembeli'] ?? '');
$no_hp  = trim($_POST['no_hp'] ?? '');
$alamat = trim($_POST['alamat'] ?? '');
$metode = trim($_POST['metode_pembayaran'] ?? '');
$catatan = trim($_POST['catatan'] ?? '');

// Validasi sederhana
$metode_valid = ['Transfer Bank', 'COD', 'E-Wallet', 'QRIS'];
$errors = [];
if ($nama === '')   $errors[] = 'Nama lengkap wajib diisi.';
if ($no_hp === '')  $errors[] = 'Nomor HP wajib diisi.';
if ($alamat === '') $errors[] = 'Alamat lengkap wajib diisi.';
if (!in_array($metode, $metode_valid, true)) $errors[] = 'Metode pembayaran tidak valid.';

if ($errors) {
    $_SESSION['flash'] = ['tipe' => 'danger', 'pesan' => implode(' ', $errors)];
    $_SESSION['old_checkout'] = [
        'nama_pembeli' => $nama,
        'no_hp' => $no_hp,
        'alamat' => $alamat,
        'metode_pembayaran' => $metode,
        'catatan' => $catatan,
    ];
    header('Location: checkout.php');
    exit;
}

// ----------- Hitung ulang item & total dari database -----------
$items = [];
$total = 0;
foreach ($_SESSION['keranjang'] as $id => $data) {
    $stmt = $koneksi->prepare("SELECT * FROM produk WHERE id_produk = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $p = $stmt->get_result()->fetch_assoc();
    if (!$p) {
        unset($_SESSION['keranjang'][$id]);
        continue;
    }
    $jumlah = (int) $data['jumlah'];

    // Pastikan stok masih mencukupi
    if ($jumlah > $p['stok']) {
        $_SESSION['flash'] = ['tipe' => 'warning', 'pesan' => 'Stok produk "' . $p['nama_produk'] . '" tidak mencukupi. Silakan sesuaikan jumlah di keranjang.'];
        header('Location: keranjang.php');
        exit;
    }

    $subtotal = $p['harga'] * $jumlah;
    $total += $subtotal;
    $items[] = ['p' => $p, 'jumlah' => $jumlah, 'subtotal' => $subtotal];
}

if (empty($items)) {
    $_SESSION['flash'] = ['tipe' => 'info', 'pesan' => 'Keranjang masih kosong.'];
    header('Location: keranjang.php');
    exit;
}

// ----------- Simpan ke database dalam satu transaksi -----------
$koneksi->begin_transaction();
try {
    // 1) Simpan data pesanan utama
    $status = 'Menunggu Konfirmasi';
    $id_pelanggan = (int) $_SESSION['pelanggan_id'];
    $stmt = $koneksi->prepare(
        "INSERT INTO pesanan (id_pelanggan, nama_pembeli, no_hp, alamat, metode_pembayaran, catatan, total_harga, status)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
    );
    $stmt->bind_param("isssssis", $id_pelanggan, $nama, $no_hp, $alamat, $metode, $catatan, $total, $status);
    $stmt->execute();
    $id_pesanan = $koneksi->insert_id;

    // 2) Simpan tiap item ke detail_pesanan + kurangi stok
    $stmtDetail = $koneksi->prepare(
        "INSERT INTO detail_pesanan (id_pesanan, id_produk, nama_produk, harga, jumlah, subtotal)
         VALUES (?, ?, ?, ?, ?, ?)"
    );
    $stmtStok = $koneksi->prepare(
        "UPDATE produk SET stok = stok - ? WHERE id_produk = ?"
    );

    foreach ($items as $it) {
        $p = $it['p'];
        $idp = (int) $p['id_produk'];
        $namaProduk = $p['nama_produk'];
        $harga = (int) $p['harga'];
        $jumlah = (int) $it['jumlah'];
        $subtotal = (int) $it['subtotal'];

        $stmtDetail->bind_param("iisiii", $id_pesanan, $idp, $namaProduk, $harga, $jumlah, $subtotal);
        $stmtDetail->execute();

        $stmtStok->bind_param("ii", $jumlah, $idp);
        $stmtStok->execute();
    }

    $koneksi->commit();
} catch (Exception $ex) {
    $koneksi->rollback();
    $_SESSION['flash'] = ['tipe' => 'danger', 'pesan' => 'Terjadi kesalahan saat menyimpan pesanan. Silakan coba lagi.'];
    header('Location: checkout.php');
    exit;
}

// ----------- Sukses: kosongkan keranjang & ke halaman pembayaran -----------
$_SESSION['keranjang'] = [];
$_SESSION['pesanan_sukses'] = $id_pesanan; // penanda agar invoice tampil banner sukses
header('Location: pembayaran.php?id=' . $id_pesanan);
exit;

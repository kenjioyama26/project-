<?php
/**
 * Hapus Produk (Admin)
 * Konfirmasi dilakukan lewat modal JavaScript di halaman produk.
 * Produk yang sudah masuk pesanan tidak dapat dihapus (relasi FK).
 */
require_once 'cek_login.php';

$id = (int) ($_GET['id'] ?? 0);

// Ambil data produk dulu (untuk hapus file gambar)
$stmt = $koneksi->prepare("SELECT * FROM produk WHERE id_produk = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$produk = $stmt->get_result()->fetch_assoc();

if (!$produk) {
    $_SESSION['flash'] = ['tipe' => 'danger', 'pesan' => 'Produk tidak ditemukan.'];
    header('Location: produk.php');
    exit;
}

// Coba hapus dari database
$stmt = $koneksi->prepare("DELETE FROM produk WHERE id_produk = ?");
$stmt->bind_param("i", $id);

try {
    $stmt->execute();

    // Hapus file gambar bila ada (dan bukan placeholder)
    if ($produk['gambar'] && $produk['gambar'] !== 'no-image.png') {
        $path = __DIR__ . '/../assets/img/produk/' . $produk['gambar'];
        if (file_exists($path)) {
            @unlink($path);
        }
    }

    $_SESSION['flash'] = ['tipe' => 'success', 'pesan' => 'Produk "' . $produk['nama_produk'] . '" berhasil dihapus.'];
} catch (mysqli_sql_exception $ex) {
    // Biasanya error 1451: produk masih dipakai di tabel detail_pesanan
    $_SESSION['flash'] = ['tipe' => 'warning', 'pesan' => 'Produk "' . $produk['nama_produk'] . '" tidak dapat dihapus karena sudah tercatat dalam pesanan.'];
}

header('Location: produk.php');
exit;

<?php
/**
 * Update Status Pesanan (Admin)
 * Menerima id_pesanan + status baru, lalu memperbarui database.
 */
require_once 'cek_login.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: pesanan.php');
    exit;
}

$id     = (int) ($_POST['id_pesanan'] ?? 0);
$status = trim($_POST['status'] ?? '');
$kembali = $_POST['kembali'] ?? 'list';

// Validasi status
if (!in_array($status, daftar_status(), true)) {
    $_SESSION['flash'] = ['tipe' => 'danger', 'pesan' => 'Status pesanan tidak valid.'];
    header('Location: pesanan.php');
    exit;
}

$stmt = $koneksi->prepare("UPDATE pesanan SET status = ? WHERE id_pesanan = ?");
$stmt->bind_param("si", $status, $id);

if ($stmt->execute()) {
    $_SESSION['flash'] = ['tipe' => 'success', 'pesan' => 'Status pesanan ORD-' . str_pad($id, 5, '0', STR_PAD_LEFT) . ' berhasil diubah menjadi "' . $status . '".'];
} else {
    $_SESSION['flash'] = ['tipe' => 'danger', 'pesan' => 'Gagal memperbarui status pesanan.'];
}

// Kembali ke halaman asal
if ($kembali === 'detail') {
    header('Location: detail_pesanan.php?id=' . $id);
} else {
    header('Location: pesanan.php');
}
exit;

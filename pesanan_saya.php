<?php
/**
 * Pesanan Saya (sisi pelanggan)
 * Menampilkan riwayat pesanan milik pelanggan yang sedang login
 * beserta status terkininya (Menunggu Konfirmasi, Diproses, dll).
 */
session_start();
require_once 'config/koneksi.php';

// Wajib login
if (!pelanggan_login()) {
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
    $_SESSION['flash'] = ['tipe' => 'info', 'pesan' => 'Silakan login untuk melihat pesanan Anda.'];
    header('Location: login.php');
    exit;
}

// Ambil pesanan milik pelanggan ini + jumlah item per pesanan
$stmt = $koneksi->prepare(
    "SELECT p.*, COALESCE(SUM(d.jumlah), 0) AS total_item
     FROM pesanan p
     LEFT JOIN detail_pesanan d ON d.id_pesanan = p.id_pesanan
     WHERE p.id_pelanggan = ?
     GROUP BY p.id_pesanan
     ORDER BY p.id_pesanan DESC"
);
$stmt->bind_param("i", $_SESSION['pelanggan_id']);
$stmt->execute();
$pesanan = $stmt->get_result();

$page_title = 'Pesanan Saya';
$active = 'pesanan';
require_once 'config/header.php';
?>

<div class="container">
    <div class="breadcrumb">
        <a href="index.php">Home</a>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><polyline points="9 18 15 12 9 6"/></svg>
        <span>Pesanan Saya</span>
    </div>
</div>

<section class="section" style="padding-top:6px">
    <div class="container">
        <div class="section-head">
            <div>
                <h1 class="section-title">Pesanan Saya</h1>
                <p class="section-sub">Pantau status pesanan dan riwayat belanja Anda di sini.</p>
            </div>
        </div>

        <?php if (!empty($_SESSION['flash'])): $f = $_SESSION['flash']; unset($_SESSION['flash']); ?>
            <div class="alert alert-<?= e($f['tipe']) ?> auto-dismiss">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                <?= e($f['pesan']) ?>
            </div>
        <?php endif; ?>

        <?php if ($pesanan->num_rows === 0): ?>

            <div class="empty-state">
                <div class="ei"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 2h6a2 2 0 0 1 2 2v2h2a1 1 0 0 1 1 1v13a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a1 1 0 0 1 1-1h2V4a2 2 0 0 1 2-2Z"/><path d="m9 14 2 2 4-4"/></svg></div>
                <h3>Belum ada pesanan</h3>
                <p>Anda belum pernah berbelanja. Yuk, mulai jelajahi produk kami.</p>
                <a href="produk.php" class="btn btn-primary">Mulai Belanja</a>
            </div>

        <?php else: ?>

            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>No. Pesanan</th>
                            <th>Tanggal</th>
                            <th class="ta-center">Item</th>
                            <th class="ta-right">Total</th>
                            <th>Status</th>
                            <th class="ta-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($p = $pesanan->fetch_assoc()): ?>
                            <tr>
                                <td><b>ORD-<?= str_pad($p['id_pesanan'], 5, '0', STR_PAD_LEFT) ?></b></td>
                                <td><?= date('d M Y, H:i', strtotime($p['tanggal_pesanan'])) ?></td>
                                <td class="ta-center"><?= (int) $p['total_item'] ?></td>
                                <td class="ta-right"><?= rupiah($p['total_harga']) ?></td>
                                <td><?= status_pill($p['status']) ?></td>
                                <td class="ta-center">
                                    <div class="admin-table-actions" style="justify-content:center">
                                        <?php if ($p['status'] === 'Menunggu Konfirmasi'): ?>
                                            <a href="pembayaran.php?id=<?= $p['id_pesanan'] ?>" class="btn btn-primary btn-sm">Bayar</a>
                                        <?php endif; ?>
                                        <a href="invoice.php?id=<?= $p['id_pesanan'] ?>" class="btn btn-outline btn-sm">Detail</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <p class="form-hint" style="margin-top:14px">Status pesanan diperbarui oleh admin: <b>Menunggu Konfirmasi</b> &rarr; <b>Diproses</b> &rarr; <b>Dikirim</b> &rarr; <b>Selesai</b>.</p>

        <?php endif; ?>
    </div>
</section>

<?php require_once 'config/footer.php'; ?>

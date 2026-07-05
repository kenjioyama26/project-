<?php
/**
 * Halaman Invoice / Detail Pesanan (sisi pembeli)
 * Menampilkan rincian pesanan setelah checkout berhasil.
 * Tombol "Cetak Invoice" memakai window.print() (lihat script.js).
 */
session_start();
require_once 'config/koneksi.php';

$id = (int) ($_GET['id'] ?? 0);

// Ambil data pesanan
$stmt = $koneksi->prepare("SELECT * FROM pesanan WHERE id_pesanan = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$pesanan = $stmt->get_result()->fetch_assoc();

// Batasi akses: hanya pemilik pesanan atau admin yang boleh melihat invoice
if ($pesanan) {
    $is_admin = !empty($_SESSION['admin_login']);
    $is_pemilik = pelanggan_login() && (int) $pesanan['id_pelanggan'] === (int) $_SESSION['pelanggan_id'];
    if (!$is_admin && !$is_pemilik) {
        if (pelanggan_login()) {
            $_SESSION['flash'] = ['tipe' => 'danger', 'pesan' => 'Anda tidak memiliki akses ke invoice tersebut.'];
            header('Location: pesanan_saya.php');
        } else {
            $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
            $_SESSION['flash'] = ['tipe' => 'info', 'pesan' => 'Silakan login untuk melihat invoice.'];
            header('Location: login.php');
        }
        exit;
    }
}

// Tampilkan banner sukses hanya jika datang dari proses checkout
$is_sukses = isset($_SESSION['pesanan_sukses']) && (int) $_SESSION['pesanan_sukses'] === $id;
unset($_SESSION['pesanan_sukses']);

$page_title = 'Invoice Pesanan';
$active = '';
require_once 'config/header.php';
?>

<?php if (!$pesanan): ?>

    <section class="section">
        <div class="container">
            <div class="empty-state">
                <div class="ei"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg></div>
                <h3>Pesanan tidak ditemukan</h3>
                <p>Maaf, data pesanan yang kamu cari tidak tersedia.</p>
                <a href="index.php" class="btn btn-primary">Kembali ke Beranda</a>
            </div>
        </div>
    </section>

<?php else:
    // Ambil item pesanan
    $stmt = $koneksi->prepare("SELECT * FROM detail_pesanan WHERE id_pesanan = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $detail = $stmt->get_result();
    $no_invoice = 'ORD-' . str_pad($pesanan['id_pesanan'], 5, '0', STR_PAD_LEFT);
?>

    <div class="invoice-page">
        <div class="container">

            <?php if ($is_sukses): ?>
                <div class="success-banner">
                    <div class="sb-ico">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    </div>
                    <h1>Pesanan Berhasil Dibuat!</h1>
                    <p>Terima kasih telah berbelanja. Simpan nomor pesanan <b><?= e($no_invoice) ?></b> sebagai bukti pemesanan.</p>
                </div>
            <?php else: ?>
                <div class="container" style="padding:0">
                    <div class="breadcrumb">
                        <a href="index.php">Home</a>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><polyline points="9 18 15 12 9 6"/></svg>
                        <span>Invoice <?= e($no_invoice) ?></span>
                    </div>
                </div>
            <?php endif; ?>

            <div class="invoice" id="invoice">
                <div class="invoice-head">
                    <div class="ih-brand">
                        <span class="logo" style="width:34px;height:34px;border-radius:9px;background:var(--primary);color:#fff;display:grid;place-items:center">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="width:18px;height:18px"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                        </span>
                        Toko Pan
                    </div>
                    <div class="ih-meta">
                        <div class="inv-no"><?= e($no_invoice) ?></div>
                        <div class="inv-date"><?= date('d M Y, H:i', strtotime($pesanan['tanggal_pesanan'])) ?> WIB</div>
                        <div style="margin-top:8px"><?= status_pill($pesanan['status']) ?></div>
                    </div>
                </div>

                <div class="invoice-body">
                    <div class="inv-grid">
                        <div class="inv-block">
                            <h4>Dikirim Kepada</h4>
                            <p><?= e($pesanan['nama_pembeli']) ?></p>
                            <p><small><?= e($pesanan['no_hp']) ?></small></p>
                            <p><small><?= nl2br(e($pesanan['alamat'])) ?></small></p>
                        </div>
                        <div class="inv-block" style="text-align:right">
                            <h4>Pembayaran</h4>
                            <p><?= e($pesanan['metode_pembayaran']) ?></p>
                            <?php if (!empty($pesanan['catatan'])): ?>
                                <h4 style="margin-top:14px">Catatan</h4>
                                <p><small><?= nl2br(e($pesanan['catatan'])) ?></small></p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="table-wrap">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Produk</th>
                                    <th class="ta-right">Harga</th>
                                    <th class="ta-center">Jumlah</th>
                                    <th class="ta-right">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($d = $detail->fetch_assoc()): ?>
                                    <tr>
                                        <td><?= e($d['nama_produk']) ?></td>
                                        <td class="ta-right"><?= rupiah($d['harga']) ?></td>
                                        <td class="ta-center"><?= $d['jumlah'] ?></td>
                                        <td class="ta-right"><?= rupiah($d['subtotal']) ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="ta-right">Total Pembayaran</td>
                                    <td class="ta-right grand"><?= rupiah($pesanan['total_harga']) ?></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <div class="invoice-foot">
                    Invoice ini dibuat otomatis oleh sistem Toko Pan. Terima kasih atas kepercayaan Anda berbelanja di toko kami.
                </div>
            </div>

            <div class="invoice-actions">
                <button type="button" class="btn btn-primary" id="printInvoice">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                    Cetak Invoice
                </button>
                <a href="produk.php" class="btn btn-outline">Belanja Lagi</a>
            </div>

        </div>
    </div>

<?php endif; ?>

<?php require_once 'config/footer.php'; ?>

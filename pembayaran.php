<?php
/**
 * Halaman Pembayaran (SIMULASI / DUMMY)
 * ----------------------------------------------------
 * Menampilkan instruksi pembayaran sesuai metode yang dipilih:
 * QRIS (scan kode), Transfer Bank, E-Wallet, atau COD.
 * CATATAN: ini hanya simulasi untuk keperluan tugas, tidak ada
 * transaksi uang sungguhan. Tombol "Saya Sudah Bayar" hanya
 * mengarahkan ke invoice; verifikasi tetap dilakukan oleh admin.
 */
session_start();
require_once 'config/koneksi.php';

$id = (int) ($_GET['id'] ?? 0);
$stmt = $koneksi->prepare("SELECT * FROM pesanan WHERE id_pesanan = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$pesanan = $stmt->get_result()->fetch_assoc();

// Batasi akses: hanya pemilik pesanan atau admin
if ($pesanan) {
    $is_admin = !empty($_SESSION['admin_login']);
    $is_pemilik = pelanggan_login() && (int) $pesanan['id_pelanggan'] === (int) $_SESSION['pelanggan_id'];
    if (!$is_admin && !$is_pemilik) {
        if (pelanggan_login()) {
            $_SESSION['flash'] = ['tipe' => 'danger', 'pesan' => 'Anda tidak memiliki akses ke halaman pembayaran tersebut.'];
            header('Location: pesanan_saya.php');
        } else {
            $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
            $_SESSION['flash'] = ['tipe' => 'info', 'pesan' => 'Silakan login terlebih dahulu.'];
            header('Location: login.php');
        }
        exit;
    }
}

$page_title = 'Pembayaran';
$active = '';
require_once 'config/header.php';
?>

<?php if (!$pesanan): ?>

    <section class="section">
        <div class="container">
            <div class="empty-state">
                <div class="ei"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg></div>
                <h3>Pesanan tidak ditemukan</h3>
                <p>Data pesanan tidak tersedia.</p>
                <a href="index.php" class="btn btn-primary">Kembali ke Beranda</a>
            </div>
        </div>
    </section>

<?php else:
    $no_pesanan = 'ORD-' . str_pad($pesanan['id_pesanan'], 5, '0', STR_PAD_LEFT);
    $metode = $pesanan['metode_pembayaran'];
?>

    <div class="invoice-page">
        <div class="container" style="max-width:720px">

            <div class="success-banner" style="padding:28px">
                <div class="sb-ico" style="background:#fffbeb;color:#b45309">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                </div>
                <h1>Selesaikan Pembayaran</h1>
                <p>Pesanan <b><?= e($no_pesanan) ?></b> telah dibuat. Silakan lakukan pembayaran sejumlah:</p>
                <div style="font-size:2rem;font-weight:800;color:var(--primary-700);margin-top:8px"><?= rupiah($pesanan['total_harga']) ?></div>
            </div>

            <div class="panel">
                <div class="panel-head">
                    <h3>Metode: <?= e($metode) ?></h3>
                    <span class="status-pill st-menunggu"><span class="dot"></span>Menunggu Pembayaran</span>
                </div>
                <div class="panel-body">

                    <?php if ($metode === 'QRIS'): ?>
                        <div style="text-align:center">
                            <p style="color:var(--muted);margin-bottom:14px">Buka aplikasi e-wallet atau m-banking Anda, lalu scan kode QRIS di bawah ini.</p>
                            <div style="display:inline-block;padding:16px;border:1px solid var(--border);border-radius:16px;background:#fff">
                                <img src="assets/img/qris-dummy.png" alt="Kode QRIS" style="width:240px;height:240px;display:block">
                                <div style="margin-top:10px;font-weight:800;letter-spacing:.05em">QRIS</div>
                                <div style="color:var(--muted);font-size:.85rem">Toko Pan &middot; NMID: DEMO123456</div>
                            </div>
                            <p class="form-hint" style="margin-top:14px">*Kode QRIS ini hanya <b>simulasi</b> untuk keperluan demo, bukan QRIS asli.</p>
                        </div>

                    <?php elseif ($metode === 'Transfer Bank'): ?>
                        <p style="color:var(--muted);margin-bottom:14px">Transfer tepat sejumlah total di atas ke salah satu rekening berikut atas nama <b>Toko Pan</b>:</p>
                        <div class="table-wrap">
                            <table class="data-table">
                                <tbody>
                                    <tr><td><b>BCA</b></td><td>1234567890</td><td>a.n. Toko Pan</td></tr>
                                    <tr><td><b>BNI</b></td><td>0987654321</td><td>a.n. Toko Pan</td></tr>
                                    <tr><td><b>Mandiri</b></td><td>1122334455</td><td>a.n. Toko Pan</td></tr>
                                </tbody>
                            </table>
                        </div>
                        <p class="form-hint" style="margin-top:14px">*Nomor rekening di atas hanya <b>simulasi</b> untuk keperluan demo.</p>

                    <?php elseif ($metode === 'E-Wallet'): ?>
                        <p style="color:var(--muted);margin-bottom:14px">Kirim pembayaran ke salah satu akun e-wallet berikut atas nama <b>Toko Pan</b>:</p>
                        <div class="table-wrap">
                            <table class="data-table">
                                <tbody>
                                    <tr><td><b>GoPay</b></td><td>0812-3456-7890</td><td>a.n. Toko Pan</td></tr>
                                    <tr><td><b>OVO</b></td><td>0812-3456-7890</td><td>a.n. Toko Pan</td></tr>
                                    <tr><td><b>DANA</b></td><td>0812-3456-7890</td><td>a.n. Toko Pan</td></tr>
                                </tbody>
                            </table>
                        </div>
                        <p class="form-hint" style="margin-top:14px">*Nomor e-wallet di atas hanya <b>simulasi</b> untuk keperluan demo.</p>

                    <?php else: /* COD */ ?>
                        <div style="display:flex;gap:14px;align-items:flex-start;background:var(--primary-50);border:1px solid var(--primary-100);border-radius:12px;padding:16px">
                            <svg viewBox="0 0 24 24" fill="none" stroke="var(--primary-700)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:24px;height:24px;flex-shrink:0"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
                            <div>
                                <b>Bayar di Tempat (COD)</b>
                                <p style="color:var(--muted);margin-top:4px">Anda membayar secara tunai saat barang diterima. Mohon siapkan uang pas sejumlah <b><?= rupiah($pesanan['total_harga']) ?></b>.</p>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="alert alert-info" style="margin-top:20px;margin-bottom:0">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                        Setelah membayar, pesanan akan <b>diverifikasi oleh admin</b>. Anda bisa memantau statusnya kapan saja di halaman "Pesanan Saya".
                    </div>
                </div>
            </div>

            <div class="invoice-actions">
                <a href="invoice.php?id=<?= $pesanan['id_pesanan'] ?>" class="btn btn-primary">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                    Saya Sudah Bayar
                </a>
                <a href="pesanan_saya.php" class="btn btn-outline">Lihat Pesanan Saya</a>
            </div>

        </div>
    </div>

<?php endif; ?>

<?php require_once 'config/footer.php'; ?>

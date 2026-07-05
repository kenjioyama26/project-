<?php
/**
 * Halaman Checkout
 * Menampilkan form data pembeli + ringkasan pesanan dari keranjang (session).
 * Submit form akan diproses oleh proses_checkout.php
 */
session_start();
require_once 'config/koneksi.php';

// Checkout hanya untuk pelanggan yang sudah login
if (!pelanggan_login()) {
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
    $_SESSION['flash'] = ['tipe' => 'info', 'pesan' => 'Silakan login terlebih dahulu untuk melanjutkan ke checkout.'];
    header('Location: login.php');
    exit;
}

// Jika keranjang kosong, tidak boleh checkout -> kembali ke keranjang
if (empty($_SESSION['keranjang'])) {
    $_SESSION['flash'] = ['tipe' => 'info', 'pesan' => 'Keranjang masih kosong, tidak ada yang bisa di-checkout.'];
    header('Location: keranjang.php');
    exit;
}

// Ambil detail item dari database (harga & nama terkini)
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
    $subtotal = $p['harga'] * $jumlah;
    $total += $subtotal;
    $items[] = ['p' => $p, 'jumlah' => $jumlah, 'subtotal' => $subtotal];
}

// Ambil data akun pelanggan untuk mengisi form secara otomatis
$stmt = $koneksi->prepare("SELECT nama, no_hp, alamat FROM pelanggan WHERE id_pelanggan = ?");
$stmt->bind_param("i", $_SESSION['pelanggan_id']);
$stmt->execute();
$pel = $stmt->get_result()->fetch_assoc();

// Nilai form: pakai input lama (jika tadi gagal validasi) atau data akun pelanggan
$old = $_SESSION['old_checkout'] ?? [
    'nama_pembeli' => $pel['nama'] ?? '',
    'no_hp'        => $pel['no_hp'] ?? '',
    'alamat'       => $pel['alamat'] ?? '',
];
unset($_SESSION['old_checkout']);
function old($key, $old) { return e($old[$key] ?? ''); }

$page_title = 'Checkout';
$active = 'checkout';
require_once 'config/header.php';
?>

<div class="container">
    <div class="breadcrumb">
        <a href="index.php">Home</a>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><polyline points="9 18 15 12 9 6"/></svg>
        <a href="keranjang.php">Keranjang</a>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><polyline points="9 18 15 12 9 6"/></svg>
        <span>Checkout</span>
    </div>
</div>

<section class="section" style="padding-top:6px">
    <div class="container">
        <div class="section-head">
            <div>
                <h1 class="section-title">Checkout</h1>
                <p class="section-sub">Lengkapi data pengiriman dan pilih metode pembayaran.</p>
            </div>
        </div>

        <?php if (!empty($_SESSION['flash'])): $f = $_SESSION['flash']; unset($_SESSION['flash']); ?>
            <div class="alert alert-<?= e($f['tipe']) ?> auto-dismiss">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                <?= e($f['pesan']) ?>
            </div>
        <?php endif; ?>

        <form action="proses_checkout.php" method="POST" class="checkout-layout">
            <div class="card-form">
                <div class="panel">
                    <div class="panel-head"><h3>Data Pembeli</h3></div>
                    <div class="panel-body">
                        <div class="form-group">
                            <label>Nama Lengkap <span class="req">*</span></label>
                            <input type="text" name="nama_pembeli" class="form-control" placeholder="Masukkan nama lengkap" value="<?= old('nama_pembeli', $old) ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Nomor HP <span class="req">*</span></label>
                            <input type="text" name="no_hp" class="form-control" placeholder="Contoh: 0812xxxxxxxx" value="<?= old('no_hp', $old) ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Alamat Lengkap <span class="req">*</span></label>
                            <textarea name="alamat" class="form-control" rows="3" placeholder="Nama jalan, nomor rumah, kecamatan, kota, kode pos" required><?= old('alamat', $old) ?></textarea>
                        </div>
                        <div class="form-group">
                            <label>Catatan Pesanan</label>
                            <textarea name="catatan" class="form-control" rows="2" placeholder="Catatan untuk penjual (opsional)"><?= old('catatan', $old) ?></textarea>
                        </div>
                    </div>
                </div>

                <div class="panel">
                    <div class="panel-head"><h3>Metode Pembayaran</h3></div>
                    <div class="panel-body">
                        <div class="pay-options">
                            <div class="pay-option">
                                <input type="radio" name="metode_pembayaran" id="payTransfer" value="Transfer Bank" <?= (($old['metode_pembayaran'] ?? 'Transfer Bank') === 'Transfer Bank') ? 'checked' : '' ?>>
                                <label for="payTransfer">
                                    <span class="pic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg></span>
                                    Transfer Bank
                                    <small>BCA / BNI / Mandiri</small>
                                </label>
                            </div>
                            <div class="pay-option">
                                <input type="radio" name="metode_pembayaran" id="payCod" value="COD" <?= (($old['metode_pembayaran'] ?? '') === 'COD') ? 'checked' : '' ?>>
                                <label for="payCod">
                                    <span class="pic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg></span>
                                    COD
                                    <small>Bayar di tempat</small>
                                </label>
                            </div>
                            <div class="pay-option">
                                <input type="radio" name="metode_pembayaran" id="payEwallet" value="E-Wallet" <?= (($old['metode_pembayaran'] ?? '') === 'E-Wallet') ? 'checked' : '' ?>>
                                <label for="payEwallet">
                                    <span class="pic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="M2 10h20"/><circle cx="17" cy="15" r="1.5"/></svg></span>
                                    E-Wallet
                                    <small>OVO / DANA / GoPay</small>
                                </label>
                            </div>
                            <div class="pay-option">
                                <input type="radio" name="metode_pembayaran" id="payQris" value="QRIS" <?= (($old['metode_pembayaran'] ?? '') === 'QRIS') ? 'checked' : '' ?>>
                                <label for="payQris">
                                    <span class="pic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><path d="M14 14h3v3h-3z"/><path d="M19 19h2v2h-2z"/></svg></span>
                                    QRIS
                                    <small>Scan &amp; bayar</small>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <aside class="order-recap">
                <h3>Ringkasan Pesanan</h3>
                <?php foreach ($items as $it): $p = $it['p']; ?>
                    <div class="recap-item">
                        <span class="ri-name"><?= e($p['nama_produk']) ?><small><?= rupiah($p['harga']) ?> &times; <?= $it['jumlah'] ?></small></span>
                        <span class="ri-price"><?= rupiah($it['subtotal']) ?></span>
                    </div>
                <?php endforeach; ?>

                <div class="summary-row" style="margin-top:14px"><span>Subtotal</span><span><?= rupiah($total) ?></span></div>
                <div class="summary-row"><span>Ongkos Kirim</span><span>Gratis</span></div>
                <div class="summary-total">
                    <span>Total Bayar</span>
                    <b><?= rupiah($total) ?></b>
                </div>

                <button type="submit" class="btn btn-primary btn-block btn-lg">
                    Buat Pesanan
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                </button>
                <a href="keranjang.php" class="btn btn-outline btn-block btn-sm" style="margin-top:10px">Kembali ke Keranjang</a>
            </aside>
        </form>
    </div>
</section>

<?php require_once 'config/footer.php'; ?>

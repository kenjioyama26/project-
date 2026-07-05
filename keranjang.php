<?php
/**
 * Keranjang Belanja
 * Menggunakan session PHP untuk menyimpan item.
 * Struktur: $_SESSION['keranjang'][id_produk] = ['jumlah' => N]
 */
session_start();
require_once 'config/koneksi.php';

// Deteksi permintaan AJAX (untuk "tambah ke keranjang" tanpa reload halaman)
$is_ajax = isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

// Keranjang hanya bisa diakses oleh pelanggan yang sudah login
if (!pelanggan_login()) {
    if ($is_ajax) {
        header('Content-Type: application/json');
        echo json_encode(['ok' => false, 'login' => true, 'pesan' => 'Silakan login terlebih dahulu.']);
        exit;
    }
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
    $_SESSION['flash'] = ['tipe' => 'info', 'pesan' => 'Silakan login terlebih dahulu untuk menggunakan keranjang belanja.'];
    header('Location: login.php');
    exit;
}

if (!isset($_SESSION['keranjang'])) {
    $_SESSION['keranjang'] = [];
}

// ----------- PROSES AKSI KERANJANG (sebelum output HTML) -----------
$aksi = $_GET['aksi'] ?? '';

if ($aksi === 'tambah') {
    $id = (int) ($_GET['id'] ?? 0);
    $jumlah = max(1, (int) ($_GET['jumlah'] ?? 1));

    $stmt = $koneksi->prepare("SELECT id_produk, stok FROM produk WHERE id_produk = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $p = $stmt->get_result()->fetch_assoc();

    if ($p && $p['stok'] > 0) {
        $sudah = $_SESSION['keranjang'][$id]['jumlah'] ?? 0;
        $baru = $sudah + $jumlah;
        if ($baru > $p['stok']) {
            $baru = $p['stok'];
            $tipe = 'warning';
            $pesan = 'Jumlah disesuaikan dengan stok yang tersedia (' . $p['stok'] . ').';
        } else {
            $tipe = 'success';
            $pesan = 'Produk berhasil ditambahkan ke keranjang.';
        }
        $_SESSION['keranjang'][$id] = ['jumlah' => $baru];
        $ok = true;
    } else {
        $tipe = 'danger';
        $pesan = 'Produk tidak tersedia atau stok habis.';
        $ok = false;
    }

    // Respon AJAX: kirim JSON tanpa reload halaman
    if ($is_ajax) {
        $jml = 0;
        foreach ($_SESSION['keranjang'] as $it) { $jml += (int) $it['jumlah']; }
        header('Content-Type: application/json');
        echo json_encode(['ok' => $ok, 'tipe' => $tipe, 'pesan' => $pesan, 'jumlah_keranjang' => $jml]);
        exit;
    }

    // Non-AJAX: tetap pakai flash message + redirect seperti biasa
    $_SESSION['flash'] = ['tipe' => $tipe, 'pesan' => $pesan];
    header('Location: keranjang.php');
    exit;
}

if ($aksi === 'naik') {
    $id = (int) ($_GET['id'] ?? 0);
    if (isset($_SESSION['keranjang'][$id])) {
        $stmt = $koneksi->prepare("SELECT stok FROM produk WHERE id_produk = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stok = $stmt->get_result()->fetch_assoc()['stok'] ?? 0;
        if ($_SESSION['keranjang'][$id]['jumlah'] < $stok) {
            $_SESSION['keranjang'][$id]['jumlah']++;
        } else {
            $_SESSION['flash'] = ['tipe' => 'warning', 'pesan' => 'Jumlah sudah mencapai batas stok.'];
        }
    }
    header('Location: keranjang.php');
    exit;
}

if ($aksi === 'turun') {
    $id = (int) ($_GET['id'] ?? 0);
    if (isset($_SESSION['keranjang'][$id])) {
        $_SESSION['keranjang'][$id]['jumlah']--;
        if ($_SESSION['keranjang'][$id]['jumlah'] < 1) {
            unset($_SESSION['keranjang'][$id]);
        }
    }
    header('Location: keranjang.php');
    exit;
}

if ($aksi === 'hapus') {
    $id = (int) ($_GET['id'] ?? 0);
    unset($_SESSION['keranjang'][$id]);
    $_SESSION['flash'] = ['tipe' => 'info', 'pesan' => 'Produk dihapus dari keranjang.'];
    header('Location: keranjang.php');
    exit;
}

if ($aksi === 'kosongkan') {
    $_SESSION['keranjang'] = [];
    $_SESSION['flash'] = ['tipe' => 'info', 'pesan' => 'Keranjang dikosongkan.'];
    header('Location: keranjang.php');
    exit;
}

// ----------- AMBIL DETAIL ITEM KERANJANG DARI DATABASE -----------
$items = [];
$total = 0;
foreach ($_SESSION['keranjang'] as $id => $data) {
    $stmt = $koneksi->prepare("SELECT * FROM produk WHERE id_produk = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $p = $stmt->get_result()->fetch_assoc();
    if (!$p) {                       // produk sudah dihapus admin
        unset($_SESSION['keranjang'][$id]);
        continue;
    }
    $jumlah = (int) $data['jumlah'];
    $subtotal = $p['harga'] * $jumlah;
    $total += $subtotal;
    $items[] = ['p' => $p, 'jumlah' => $jumlah, 'subtotal' => $subtotal];
}

$page_title = 'Keranjang';
$active = 'keranjang';
require_once 'config/header.php';
?>

<div class="container">
    <div class="breadcrumb">
        <a href="index.php">Home</a>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><polyline points="9 18 15 12 9 6"/></svg>
        <span>Keranjang</span>
    </div>
</div>

<section class="section" style="padding-top:6px">
    <div class="container">
        <div class="section-head">
            <div>
                <h1 class="section-title">Keranjang Belanja</h1>
                <p class="section-sub">Periksa kembali pesananmu sebelum melanjutkan ke checkout.</p>
            </div>
        </div>

        <?php if (!empty($_SESSION['flash'])): $f = $_SESSION['flash']; unset($_SESSION['flash']); ?>
            <div class="alert alert-<?= e($f['tipe']) ?> auto-dismiss">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                <?= e($f['pesan']) ?>
            </div>
        <?php endif; ?>

        <?php if (empty($items)): ?>

            <div class="empty-state">
                <div class="ei"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/></svg></div>
                <h3>Keranjang masih kosong</h3>
                <p>Yuk, jelajahi produk kami dan tambahkan ke keranjang.</p>
                <a href="produk.php" class="btn btn-primary">Mulai Belanja</a>
            </div>

        <?php else: ?>

            <div class="cart-layout">
                <div class="cart-items">
                    <?php foreach ($items as $it):
                        $p = $it['p'];
                        $gambar = $p['gambar'] && file_exists("assets/img/produk/" . $p['gambar'])
                            ? "assets/img/produk/" . $p['gambar'] : "assets/img/produk/no-image.png";
                    ?>
                    <div class="cart-item">
                        <a href="detail_produk.php?id=<?= $p['id_produk'] ?>" class="ci-img">
                            <img src="<?= e($gambar) ?>" alt="<?= e($p['nama_produk']) ?>">
                        </a>
                        <div class="ci-info">
                            <h4><a href="detail_produk.php?id=<?= $p['id_produk'] ?>"><?= e($p['nama_produk']) ?></a></h4>
                            <div class="ci-price"><?= rupiah($p['harga']) ?> &times; <?= $it['jumlah'] ?></div>
                            <div class="ci-sub"><?= rupiah($it['subtotal']) ?></div>
                        </div>
                        <div class="ci-right">
                            <div class="qty-control">
                                <a href="keranjang.php?aksi=turun&id=<?= $p['id_produk'] ?>" class="btn-q"><button type="button">&minus;</button></a>
                                <input type="text" value="<?= $it['jumlah'] ?>" readonly>
                                <a href="keranjang.php?aksi=naik&id=<?= $p['id_produk'] ?>" class="btn-q"><button type="button">+</button></a>
                            </div>
                            <button class="ci-remove" onclick="window.location.href='keranjang.php?aksi=hapus&id=<?= $p['id_produk'] ?>'">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                Hapus
                            </button>
                        </div>
                    </div>
                    <?php endforeach; ?>

                    <div style="margin-top:6px">
                        <a href="produk.php" class="btn btn-outline btn-sm">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                            Lanjut Belanja
                        </a>
                        <a href="keranjang.php?aksi=kosongkan" class="btn btn-outline btn-sm" onclick="return konfirmasi('Kosongkan seluruh keranjang?')">Kosongkan Keranjang</a>
                    </div>
                </div>

                <aside class="cart-summary">
                    <h3>Ringkasan Belanja</h3>
                    <div class="summary-row"><span>Total Item</span><span><?= array_sum(array_column($items, 'jumlah')) ?> produk</span></div>
                    <div class="summary-row"><span>Subtotal</span><span><?= rupiah($total) ?></span></div>
                    <div class="summary-row"><span>Ongkos Kirim</span><span>Gratis</span></div>
                    <div class="summary-total">
                        <span>Total Bayar</span>
                        <b><?= rupiah($total) ?></b>
                    </div>
                    <a href="checkout.php" class="btn btn-primary btn-block btn-lg">
                        Lanjut ke Checkout
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                    </a>
                </aside>
            </div>

        <?php endif; ?>
    </div>
</section>

<?php require_once 'config/footer.php'; ?>

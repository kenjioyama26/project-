<?php
/**
 * Detail Pesanan (Admin)
 * Menampilkan informasi lengkap pembeli, pembayaran, dan item pesanan.
 */
require_once 'cek_login.php';

$id = (int) ($_GET['id'] ?? 0);

// Data pesanan
$stmt = $koneksi->prepare("SELECT * FROM pesanan WHERE id_pesanan = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$pesanan = $stmt->get_result()->fetch_assoc();

if (!$pesanan) {
    $_SESSION['flash'] = ['tipe' => 'danger', 'pesan' => 'Pesanan tidak ditemukan.'];
    header('Location: pesanan.php');
    exit;
}

// Item pesanan
$stmt = $koneksi->prepare("SELECT * FROM detail_pesanan WHERE id_pesanan = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$detail = $stmt->get_result();

$no_pesanan = 'ORD-' . str_pad($pesanan['id_pesanan'], 5, '0', STR_PAD_LEFT);
$semua_status = daftar_status();

$page_title  = 'Detail Pesanan';
$active_menu = 'pesanan';
require_once '_header.php';
?>

<div class="page-head">
    <div>
        <h1>Detail Pesanan</h1>
        <p>Nomor pesanan <b><?= e($no_pesanan) ?></b> &middot; <?= date('d M Y, H:i', strtotime($pesanan['tanggal_pesanan'])) ?> WIB</p>
    </div>
    <a href="pesanan.php" class="btn btn-outline">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
        Kembali
    </a>
</div>

<?php if (!empty($_SESSION['flash'])): $f = $_SESSION['flash']; unset($_SESSION['flash']); ?>
    <div class="alert alert-<?= e($f['tipe']) ?> auto-dismiss">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
        <?= e($f['pesan']) ?>
    </div>
<?php endif; ?>

<div class="checkout-layout">
    <div>
        <div class="panel">
            <div class="panel-head"><h3>Informasi Pesanan</h3></div>
            <div class="panel-body">
                <div class="inv-grid">
                    <div class="inv-block">
                        <h4>Informasi Pembeli</h4>
                        <p><?= e($pesanan['nama_pembeli']) ?></p>
                        <p><small><?= e($pesanan['no_hp']) ?></small></p>
                        <p><small><?= nl2br(e($pesanan['alamat'])) ?></small></p>
                    </div>
                    <div class="inv-block">
                        <h4>Informasi Pembayaran</h4>
                        <p><?= e($pesanan['metode_pembayaran']) ?></p>
                        <p style="margin-top:10px"><?= status_pill($pesanan['status']) ?></p>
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
                                <th class="ta-right">Harga Satuan</th>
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
                                <td colspan="3" class="ta-right">Total Harga</td>
                                <td class="ta-right grand"><?= rupiah($pesanan['total_harga']) ?></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <aside class="order-recap" style="position:static">
        <h3>Ubah Status Pesanan</h3>
        <p class="form-hint" style="margin-bottom:14px">Status saat ini: <?= status_pill($pesanan['status']) ?></p>
        <form action="update_status.php" method="POST">
            <input type="hidden" name="id_pesanan" value="<?= $pesanan['id_pesanan'] ?>">
            <input type="hidden" name="kembali" value="detail">
            <div class="form-group">
                <label>Pilih Status Baru</label>
                <select name="status" class="form-control">
                    <?php foreach ($semua_status as $s): ?>
                        <option value="<?= $s ?>" <?= $pesanan['status'] === $s ? 'selected' : '' ?>><?= $s ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary btn-block">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                Simpan Status
            </button>
        </form>
    </aside>
</div>

<?php require_once '_footer.php'; ?>

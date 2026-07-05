<?php
/**
 * Kelola Produk (Admin)
 * Menampilkan seluruh produk beserta aksi edit & hapus.
 */
require_once 'cek_login.php';

// Filter pencarian sederhana (opsional)
$cari = trim($_GET['cari'] ?? '');
if ($cari !== '') {
    $stmt = $koneksi->prepare("SELECT * FROM produk WHERE nama_produk LIKE ? ORDER BY id_produk DESC");
    $like = '%' . $cari . '%';
    $stmt->bind_param("s", $like);
    $stmt->execute();
    $produk = $stmt->get_result();
} else {
    $produk = $koneksi->query("SELECT * FROM produk ORDER BY id_produk DESC");
}

$page_title  = 'Data Produk';
$active_menu = 'produk';
require_once '_header.php';
?>

<div class="page-head">
    <div>
        <h1>Data Produk</h1>
        <p>Kelola seluruh produk yang dijual di toko.</p>
    </div>
    <a href="tambah_produk.php" class="btn btn-primary">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Tambah Produk
    </a>
</div>

<?php if (!empty($_SESSION['flash'])): $f = $_SESSION['flash']; unset($_SESSION['flash']); ?>
    <div class="alert alert-<?= e($f['tipe']) ?> auto-dismiss">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
        <?= e($f['pesan']) ?>
    </div>
<?php endif; ?>

<div class="panel">
    <div class="panel-head">
        <h3>Daftar Produk (<?= $produk->num_rows ?>)</h3>
        <form method="GET" style="display:flex;gap:8px">
            <input type="text" name="cari" class="form-control" style="height:40px;width:220px" placeholder="Cari produk..." value="<?= e($cari) ?>">
            <button class="btn btn-outline btn-sm" type="submit">Cari</button>
            <?php if ($cari !== ''): ?><a href="produk.php" class="btn btn-outline btn-sm">Reset</a><?php endif; ?>
        </form>
    </div>
    <div class="panel-body flush">
        <div class="table-wrap" style="border:none;border-radius:0">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th class="ta-right">Harga</th>
                        <th class="ta-center">Stok</th>
                        <th>Dibuat</th>
                        <th class="ta-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($produk->num_rows === 0): ?>
                        <tr><td colspan="6" class="ta-center" style="padding:40px;color:var(--muted)">
                            <?= $cari !== '' ? 'Produk tidak ditemukan.' : 'Belum ada produk. Silakan tambah produk baru.' ?>
                        </td></tr>
                    <?php else: while ($p = $produk->fetch_assoc()):
                        $gambar = $p['gambar'] && file_exists("../assets/img/produk/" . $p['gambar'])
                            ? "../assets/img/produk/" . $p['gambar'] : "../assets/img/produk/no-image.png";
                    ?>
                        <tr>
                            <td>
                                <div class="cell-prod">
                                    <img src="<?= e($gambar) ?>" alt="<?= e($p['nama_produk']) ?>">
                                    <span><b><?= e($p['nama_produk']) ?></b></span>
                                </div>
                            </td>
                            <td><span class="tag"><?= e($p['kategori']) ?></span></td>
                            <td class="ta-right"><?= rupiah($p['harga']) ?></td>
                            <td class="ta-center"><?= $p['stok'] ?></td>
                            <td><?= date('d M Y', strtotime($p['created_at'])) ?></td>
                            <td class="ta-center">
                                <div class="admin-table-actions" style="justify-content:center">
                                    <a href="edit_produk.php?id=<?= $p['id_produk'] ?>" class="btn btn-outline btn-sm">Edit</a>
                                    <a href="hapus_produk.php?id=<?= $p['id_produk'] ?>" class="btn btn-danger btn-sm btn-delete-produk" data-id="<?= $p['id_produk'] ?>" data-nama="<?= e($p['nama_produk']) ?>">Hapus</a>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Hapus -->
<div class="modal-overlay" id="deleteModal">
    <div class="modal">
        <div class="m-ico">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
        </div>
        <h3>Hapus Produk</h3>
        <p id="deleteModalText">Yakin ingin menghapus produk ini?</p>
        <div class="modal-actions">
            <button type="button" class="btn btn-outline" id="deleteModalCancel">Batal</button>
            <a href="#" class="btn btn-danger" id="deleteModalConfirm">Ya, Hapus</a>
        </div>
    </div>
</div>

<?php require_once '_footer.php'; ?>

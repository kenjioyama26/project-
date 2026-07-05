<?php
/**
 * Kelola Pesanan (Admin)
 * Menampilkan semua pesanan, dengan opsi ubah status & lihat detail.
 */
require_once 'cek_login.php';

$semua_status = daftar_status();

// Filter status (opsional)
$filter = trim($_GET['status'] ?? '');
if ($filter !== '' && in_array($filter, $semua_status, true)) {
    $stmt = $koneksi->prepare("SELECT * FROM pesanan WHERE status = ? ORDER BY id_pesanan DESC");
    $stmt->bind_param("s", $filter);
    $stmt->execute();
    $pesanan = $stmt->get_result();
} else {
    $pesanan = $koneksi->query("SELECT * FROM pesanan ORDER BY id_pesanan DESC");
}

$page_title  = 'Data Pesanan';
$active_menu = 'pesanan';
require_once '_header.php';
?>

<div class="page-head">
    <div>
        <h1>Data Pesanan</h1>
        <p>Kelola pesanan masuk dan perbarui statusnya.</p>
    </div>
</div>

<?php if (!empty($_SESSION['flash'])): $f = $_SESSION['flash']; unset($_SESSION['flash']); ?>
    <div class="alert alert-<?= e($f['tipe']) ?> auto-dismiss">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
        <?= e($f['pesan']) ?>
    </div>
<?php endif; ?>

<div class="panel">
    <div class="panel-head">
        <h3>Daftar Pesanan (<?= $pesanan->num_rows ?>)</h3>
        <form method="GET" style="display:flex;gap:8px;align-items:center">
            <select name="status" class="form-control" style="height:40px;width:200px" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <?php foreach ($semua_status as $s): ?>
                    <option value="<?= $s ?>" <?= $filter === $s ? 'selected' : '' ?>><?= $s ?></option>
                <?php endforeach; ?>
            </select>
            <?php if ($filter !== ''): ?><a href="pesanan.php" class="btn btn-outline btn-sm">Reset</a><?php endif; ?>
        </form>
    </div>
    <div class="panel-body flush">
        <div class="table-wrap" style="border:none;border-radius:0">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No. Pesanan</th>
                        <th>Pembeli</th>
                        <th>No. HP</th>
                        <th class="ta-right">Total</th>
                        <th>Metode</th>
                        <th>Tanggal</th>
                        <th style="min-width:200px">Status</th>
                        <th class="ta-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($pesanan->num_rows === 0): ?>
                        <tr><td colspan="8" class="ta-center" style="padding:40px;color:var(--muted)">
                            <?= $filter !== '' ? 'Tidak ada pesanan dengan status ini.' : 'Belum ada pesanan masuk.' ?>
                        </td></tr>
                    <?php else: while ($p = $pesanan->fetch_assoc()): ?>
                        <tr>
                            <td><b>ORD-<?= str_pad($p['id_pesanan'], 5, '0', STR_PAD_LEFT) ?></b></td>
                            <td><?= e($p['nama_pembeli']) ?></td>
                            <td><?= e($p['no_hp']) ?></td>
                            <td class="ta-right"><?= rupiah($p['total_harga']) ?></td>
                            <td><?= e($p['metode_pembayaran']) ?></td>
                            <td><?= date('d M Y', strtotime($p['tanggal_pesanan'])) ?></td>
                            <td>
                                <form action="update_status.php" method="POST" style="display:flex;gap:6px;align-items:center">
                                    <input type="hidden" name="id_pesanan" value="<?= $p['id_pesanan'] ?>">
                                    <select name="status" class="form-control" style="height:36px;padding:6px 10px;font-size:.85rem">
                                        <?php foreach ($semua_status as $s): ?>
                                            <option value="<?= $s ?>" <?= $p['status'] === $s ? 'selected' : '' ?>><?= $s ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="submit" class="btn btn-primary btn-sm" title="Simpan status">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="width:15px;height:15px"><polyline points="20 6 9 17 4 12"/></svg>
                                    </button>
                                </form>
                            </td>
                            <td class="ta-center">
                                <a href="detail_pesanan.php?id=<?= $p['id_pesanan'] ?>" class="btn btn-outline btn-sm">Detail</a>
                            </td>
                        </tr>
                    <?php endwhile; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once '_footer.php'; ?>

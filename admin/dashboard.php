<?php
/**
 * Dashboard Admin
 * Menampilkan ringkasan statistik dan pesanan terbaru.
 */
require_once 'cek_login.php';

// Ambil statistik
$total_produk    = $koneksi->query("SELECT COUNT(*) AS n FROM produk")->fetch_assoc()['n'];
$total_pesanan   = $koneksi->query("SELECT COUNT(*) AS n FROM pesanan")->fetch_assoc()['n'];
$pesanan_menunggu = $koneksi->query("SELECT COUNT(*) AS n FROM pesanan WHERE status = 'Menunggu Konfirmasi'")->fetch_assoc()['n'];
$pesanan_selesai = $koneksi->query("SELECT COUNT(*) AS n FROM pesanan WHERE status = 'Selesai'")->fetch_assoc()['n'];

// Pesanan terbaru
$pesanan_terbaru = $koneksi->query("SELECT * FROM pesanan ORDER BY id_pesanan DESC LIMIT 5");

$page_title  = 'Dashboard';
$active_menu = 'dashboard';
require_once '_header.php';
?>

<div class="page-head">
    <div>
        <h1>Selamat datang, <?= e($admin_user) ?> 👋</h1>
        <p>Berikut ringkasan aktivitas toko hari ini.</p>
    </div>
    <a href="tambah_produk.php" class="btn btn-primary">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Tambah Produk
    </a>
</div>

<div class="stat-grid">
    <div class="stat-card">
        <div class="si si-green">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
        </div>
        <div>
            <div class="sv"><?= $total_produk ?></div>
            <div class="sl">Total Produk</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="si si-blue">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 2h6a2 2 0 0 1 2 2v2h2a1 1 0 0 1 1 1v13a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a1 1 0 0 1 1-1h2V4a2 2 0 0 1 2-2Z"/><path d="m9 14 2 2 4-4"/></svg>
        </div>
        <div>
            <div class="sv"><?= $total_pesanan ?></div>
            <div class="sl">Total Pesanan</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="si si-amber">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        </div>
        <div>
            <div class="sv"><?= $pesanan_menunggu ?></div>
            <div class="sl">Menunggu Konfirmasi</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="si si-violet">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
        </div>
        <div>
            <div class="sv"><?= $pesanan_selesai ?></div>
            <div class="sl">Pesanan Selesai</div>
        </div>
    </div>
</div>

<div class="panel">
    <div class="panel-head">
        <h3>Pesanan Terbaru</h3>
        <a href="pesanan.php" class="btn btn-outline btn-sm">Lihat Semua</a>
    </div>
    <div class="panel-body flush">
        <div class="table-wrap" style="border:none;border-radius:0">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No. Pesanan</th>
                        <th>Pembeli</th>
                        <th class="ta-right">Total</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th class="ta-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($pesanan_terbaru->num_rows === 0): ?>
                        <tr><td colspan="6" class="ta-center" style="padding:34px;color:var(--muted)">Belum ada pesanan masuk.</td></tr>
                    <?php else: while ($p = $pesanan_terbaru->fetch_assoc()): ?>
                        <tr>
                            <td><b>ORD-<?= str_pad($p['id_pesanan'], 5, '0', STR_PAD_LEFT) ?></b></td>
                            <td><?= e($p['nama_pembeli']) ?></td>
                            <td class="ta-right"><?= rupiah($p['total_harga']) ?></td>
                            <td><?= status_pill($p['status']) ?></td>
                            <td><?= date('d M Y', strtotime($p['tanggal_pesanan'])) ?></td>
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

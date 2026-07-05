<?php
$page_title = 'Detail Produk';
$active = 'produk';
require_once 'config/header.php';

$id = (int) ($_GET['id'] ?? 0);

// Ambil data produk dengan prepared statement (aman dari SQL injection)
$stmt = $koneksi->prepare("SELECT * FROM produk WHERE id_produk = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$produk = $stmt->get_result()->fetch_assoc();
?>

<div class="container">
    <div class="breadcrumb">
        <a href="index.php">Home</a>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><polyline points="9 18 15 12 9 6"/></svg>
        <a href="produk.php">Produk</a>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><polyline points="9 18 15 12 9 6"/></svg>
        <span><?= $produk ? e($produk['nama_produk']) : 'Tidak ditemukan' ?></span>
    </div>
</div>

<div class="container" style="padding-bottom:20px">
<?php if (!$produk): ?>

    <div class="empty-state">
        <div class="ei"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg></div>
        <h3>Produk tidak ditemukan</h3>
        <p>Produk yang kamu cari mungkin sudah dihapus atau tidak tersedia.</p>
        <a href="produk.php" class="btn btn-primary">Kembali ke Produk</a>
    </div>

<?php else:
    $gambar = $produk['gambar'] && file_exists("assets/img/produk/" . $produk['gambar'])
        ? "assets/img/produk/" . $produk['gambar']
        : "assets/img/produk/no-image.png";
    $habis = $produk['stok'] <= 0;
?>

    <div class="detail-wrap">
        <div class="detail-img">
            <img src="<?= e($gambar) ?>" alt="<?= e($produk['nama_produk']) ?>">
        </div>
        <div class="detail-info">
            <span class="d-cat"><?= e($produk['kategori']) ?></span>
            <h1><?= e($produk['nama_produk']) ?></h1>
            <div class="d-price"><?= rupiah($produk['harga']) ?></div>
            <div class="d-stok <?= $habis ? 'habis' : '' ?>">
                <span class="dot"></span>
                <?= $habis ? 'Stok habis' : 'Stok tersedia: ' . $produk['stok'] . ' unit' ?>
            </div>

            <div class="detail-divider"></div>

            <h4>Deskripsi Produk</h4>
            <p class="d-desc"><?= nl2br(e($produk['deskripsi'] ?: 'Tidak ada deskripsi untuk produk ini.')) ?></p>

            <?php if ($habis): ?>
                <div class="alert alert-warning" style="margin-bottom:0">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                    Maaf, stok produk ini sedang habis.
                </div>
            <?php else: ?>
                <form action="keranjang.php" method="get" class="detail-buy">
                    <input type="hidden" name="aksi" value="tambah">
                    <input type="hidden" name="id" value="<?= $produk['id_produk'] ?>">
                    <div class="qty-control">
                        <button type="button" class="qty-minus" aria-label="Kurangi">&minus;</button>
                        <input type="number" name="jumlah" value="1" min="1" max="<?= $produk['stok'] ?>" readonly>
                        <button type="button" class="qty-plus" aria-label="Tambah">+</button>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/></svg>
                        Tambah ke Keranjang
                    </button>
                </form>
            <?php endif; ?>

            <div style="margin-top:14px">
                <a href="produk.php" class="btn btn-outline">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                    Kembali ke Produk
                </a>
            </div>
        </div>
    </div>

    <?php
    // Produk lain dari kategori yang sama
    $stmt2 = $koneksi->prepare("SELECT * FROM produk WHERE kategori = ? AND id_produk != ? ORDER BY RAND() LIMIT 4");
    $stmt2->bind_param("si", $produk['kategori'], $id);
    $stmt2->execute();
    $lainnya = $stmt2->get_result();
    if ($lainnya->num_rows > 0):
    ?>
    <section class="section" style="padding:30px 0 10px">
        <div class="section-head">
            <div><h2 class="section-title" style="font-size:1.4rem">Produk Serupa</h2></div>
        </div>
        <div class="product-grid">
            <?php while ($p = $lainnya->fetch_assoc()):
                $g = $p['gambar'] && file_exists("assets/img/produk/" . $p['gambar'])
                    ? "assets/img/produk/" . $p['gambar'] : "assets/img/produk/no-image.png";
                $h = $p['stok'] <= 0;
            ?>
            <div class="product-card">
                <a href="detail_produk.php?id=<?= $p['id_produk'] ?>" class="product-thumb">
                    <img src="<?= e($g) ?>" alt="<?= e($p['nama_produk']) ?>">
                    <span class="cat-badge"><?= e($p['kategori']) ?></span>
                </a>
                <div class="product-body">
                    <h3><a href="detail_produk.php?id=<?= $p['id_produk'] ?>"><?= e($p['nama_produk']) ?></a></h3>
                    <div class="product-price"><?= rupiah($p['harga']) ?></div>
                    <div class="product-meta"><?= e($p['kategori']) ?></div>
                    <div class="product-actions">
                        <a href="detail_produk.php?id=<?= $p['id_produk'] ?>" class="btn btn-outline btn-sm">Detail</a>
                        <?php if ($h): ?>
                            <button class="btn btn-primary btn-sm" disabled>Habis</button>
                        <?php else: ?>
                            <a href="keranjang.php?aksi=tambah&id=<?= $p['id_produk'] ?>" class="btn btn-primary btn-sm">+ Keranjang</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </section>
    <?php endif; ?>

<?php endif; ?>
</div>

<?php require_once 'config/footer.php'; ?>

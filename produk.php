<?php
$page_title = 'Produk';
$active = 'produk';
require_once 'config/header.php';

// Kategori untuk filter (sesuai spesifikasi)
$daftar_kategori = ['Semua', 'Elektronik', 'Fashion', 'Aksesoris'];

// Kategori awal & kata kunci dari URL (opsional, agar bisa di-bookmark)
$kategori_aktif = $_GET['kategori'] ?? 'Semua';
if (!in_array($kategori_aktif, $daftar_kategori)) $kategori_aktif = 'Semua';
$cari_awal = trim($_GET['cari'] ?? '');

// Ambil semua produk dari database (pencarian & filter dilakukan di sisi klien)
$produk = $koneksi->query("SELECT * FROM produk ORDER BY created_at DESC, id_produk DESC");
?>

<div class="container">
    <div class="breadcrumb">
        <a href="index.php">Home</a>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><polyline points="9 18 15 12 9 6"/></svg>
        <span>Produk</span>
    </div>
</div>

<section class="section" style="padding-top:6px">
    <div class="container">
        <div class="section-head">
            <div>
                <h1 class="section-title">Semua Produk</h1>
                <p class="section-sub">Cari produk favoritmu atau saring berdasarkan kategori.</p>
            </div>
        </div>

        <!-- Toolbar: pencarian + filter kategori -->
        <div class="toolbar">
            <div class="search-box">
                <div class="input-wrap">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    <input type="text" id="searchInput" placeholder="Cari nama produk..." value="<?= e($cari_awal) ?>" autocomplete="off">
                </div>
            </div>
            <div class="filter-chips">
                <?php foreach ($daftar_kategori as $kat): ?>
                    <button class="chip <?= $kat === $kategori_aktif ? 'active' : '' ?>" data-kategori="<?= e($kat) ?>"><?= e($kat) ?></button>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Grid produk -->
        <div class="product-grid" id="productGrid">
            <?php if ($produk->num_rows > 0): ?>
                <?php while ($p = $produk->fetch_assoc()):
                    $gambar = $p['gambar'] && file_exists("assets/img/produk/" . $p['gambar'])
                        ? "assets/img/produk/" . $p['gambar']
                        : "assets/img/produk/no-image.png";
                    $habis = $p['stok'] <= 0;
                ?>
                <div class="product-card" data-nama="<?= e($p['nama_produk']) ?>" data-kategori="<?= e($p['kategori']) ?>">
                    <a href="detail_produk.php?id=<?= $p['id_produk'] ?>" class="product-thumb">
                        <img src="<?= e($gambar) ?>" alt="<?= e($p['nama_produk']) ?>">
                        <span class="cat-badge"><?= e($p['kategori']) ?></span>
                        <span class="stok-badge <?= $habis ? 'habis' : '' ?>"><?= $habis ? 'Habis' : 'Stok ' . $p['stok'] ?></span>
                    </a>
                    <div class="product-body">
                        <h3><a href="detail_produk.php?id=<?= $p['id_produk'] ?>"><?= e($p['nama_produk']) ?></a></h3>
                        <div class="product-price"><?= rupiah($p['harga']) ?></div>
                        <div class="product-meta"><?= e($p['kategori']) ?></div>
                        <div class="product-actions">
                            <a href="detail_produk.php?id=<?= $p['id_produk'] ?>" class="btn btn-outline btn-sm">Detail</a>
                            <?php if ($habis): ?>
                                <button class="btn btn-primary btn-sm" disabled>Habis</button>
                            <?php else: ?>
                                <a href="keranjang.php?aksi=tambah&id=<?= $p['id_produk'] ?>" class="btn btn-primary btn-sm">+ Keranjang</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>

        <!-- Pesan ketika hasil pencarian kosong -->
        <div class="empty-state" id="noResult" style="display:none; margin-top:24px">
            <div class="ei"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg></div>
            <h3>Produk tidak ditemukan</h3>
            <p>Coba kata kunci lain atau pilih kategori yang berbeda.</p>
        </div>

        <?php if ($produk->num_rows === 0): ?>
        <div class="empty-state">
            <div class="ei"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg></div>
            <h3>Belum ada produk</h3>
            <p>Produk akan tampil di sini setelah admin menambahkannya.</p>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'config/footer.php'; ?>

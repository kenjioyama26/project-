<?php
$page_title = 'Beranda';
$active = 'home';
require_once 'config/header.php';

// Ambil 8 produk terbaru untuk ditampilkan sebagai produk unggulan
$produk_terbaru = $koneksi->query("SELECT * FROM produk ORDER BY created_at DESC, id_produk DESC LIMIT 8");

// Hitung beberapa angka untuk ditampilkan di hero
$total_produk = $koneksi->query("SELECT COUNT(*) AS n FROM produk")->fetch_assoc()['n'];
$total_kategori = $koneksi->query("SELECT COUNT(DISTINCT kategori) AS n FROM produk")->fetch_assoc()['n'];
?>

<!-- ============ HERO / BANNER ============ -->
<section class="hero">
    <div class="container hero-inner">
        <div class="hero-text reveal">
            <span class="hero-pill">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="14" height="14"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                Belanja Online Lebih Mudah
            </span>
            <h1>Temukan Produk <span class="grad">Terbaik</span> untuk Kebutuhanmu</h1>
            <p>Toko Pan menyediakan beragam produk elektronik, fashion, makanan, dan aksesoris berkualitas dengan harga bersahabat. Pesan sekarang, proses cepat dan aman.</p>
            <div class="hero-actions">
                <a href="produk.php" class="btn btn-primary btn-lg">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/></svg>
                    Lihat Produk
                </a>
                <a href="#unggulan" class="btn btn-outline btn-lg">Produk Unggulan</a>
            </div>
            <div class="hero-stats">
                <div class="stat"><b><?= $total_produk ?>+</b><span>Produk Tersedia</span></div>
                <div class="stat"><b><?= $total_kategori ?></b><span>Kategori</span></div>
                <div class="stat"><b>100%</b><span>Aman & Mudah</span></div>
            </div>
        </div>

        <div class="hero-visual reveal">
            <div class="hero-card">
                <div class="hc-img">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                </div>
                <div class="hc-row">
                    <div><b>Produk Pilihan</b><div class="text-muted" style="font-size:.85rem">Kualitas terjamin</div></div>
                    <span class="tag">Hot</span>
                </div>
            </div>
            <div class="hero-float f1">
                <span class="ico" style="background:var(--primary)"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>
                Pesanan Aman
            </div>
            <div class="hero-float f2">
                <span class="ico" style="background:var(--accent)"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></span>
                Proses Cepat
            </div>
        </div>
    </div>
</section>

<!-- ============ KEUNGGULAN ============ -->
<section class="features">
    <div class="container">
        <div class="feature-grid">
            <div class="feature reveal">
                <div class="fic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg></div>
                <h3>Pengiriman Cepat</h3>
                <p>Pesananmu diproses dengan cepat dan dikirim ke seluruh wilayah dengan aman.</p>
            </div>
            <div class="feature reveal">
                <div class="fic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/></svg></div>
                <h3>Transaksi Aman</h3>
                <p>Berbagai metode pembayaran fleksibel: transfer bank, COD, hingga e-wallet.</p>
            </div>
            <div class="feature reveal">
                <div class="fic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 1 0-7.78 7.78L12 21.23l8.84-8.84a5.5 5.5 0 0 0 0-7.78Z"/></svg></div>
                <h3>Produk Pilihan</h3>
                <p>Setiap produk dipilih dengan kualitas terbaik agar kamu puas berbelanja.</p>
            </div>
        </div>
    </div>
</section>

<!-- ============ PRODUK UNGGULAN ============ -->
<section class="section" id="unggulan" style="padding-top:10px">
    <div class="container">
        <div class="section-head">
            <div>
                <h2 class="section-title">Produk Unggulan</h2>
                <p class="section-sub">Pilihan produk terbaru dan terpopuler di Toko Pan.</p>
            </div>
            <a href="produk.php" class="btn btn-outline">Lihat Semua</a>
        </div>

        <div class="product-grid">
            <?php if ($produk_terbaru->num_rows > 0): ?>
                <?php while ($p = $produk_terbaru->fetch_assoc()):
                    $gambar = $p['gambar'] && file_exists("assets/img/produk/" . $p['gambar'])
                        ? "assets/img/produk/" . $p['gambar']
                        : "assets/img/produk/no-image.png";
                    $habis = $p['stok'] <= 0;
                ?>
                <div class="product-card reveal">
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
            <?php else: ?>
                <p class="text-muted">Belum ada produk.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require_once 'config/footer.php'; ?>

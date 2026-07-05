<?php
/**
 * Edit Produk (Admin)
 * Mengubah data produk yang sudah ada. Gambar boleh diganti (opsional).
 */
require_once 'cek_login.php';

$kategori_list = ['Elektronik', 'Fashion', 'Aksesoris'];
$id = (int) ($_GET['id'] ?? 0);

// Ambil data produk
$stmt = $koneksi->prepare("SELECT * FROM produk WHERE id_produk = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$produk = $stmt->get_result()->fetch_assoc();

if (!$produk) {
    $_SESSION['flash'] = ['tipe' => 'danger', 'pesan' => 'Produk tidak ditemukan.'];
    header('Location: produk.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama   = trim($_POST['nama_produk'] ?? '');
    $kategori = trim($_POST['kategori'] ?? '');
    $harga  = (int) ($_POST['harga'] ?? 0);
    $stok   = (int) ($_POST['stok'] ?? 0);
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $namaFile = $produk['gambar']; // default: gambar lama

    // Validasi
    if ($nama === '' || $kategori === '' || ($_POST['harga'] ?? '') === '' || ($_POST['stok'] ?? '') === '') {
        $error = 'Nama, kategori, harga, dan stok wajib diisi.';
    } elseif (!in_array($kategori, $kategori_list, true)) {
        $error = 'Kategori tidak valid.';
    } elseif ($harga < 0 || $stok < 0) {
        $error = 'Harga dan stok tidak boleh bernilai negatif.';
    }

    // Upload gambar baru bila ada
    if ($error === '' && isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
        $izin = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        if (!in_array($ext, $izin, true)) {
            $error = 'Format gambar harus JPG, PNG, WEBP, atau GIF.';
        } elseif ($_FILES['gambar']['size'] > 2 * 1024 * 1024) {
            $error = 'Ukuran gambar maksimal 2 MB.';
        } else {
            $baru = 'produk_' . date('YmdHis') . '_' . mt_rand(100, 999) . '.' . $ext;
            $tujuan = __DIR__ . '/../assets/img/produk/' . $baru;
            if (move_uploaded_file($_FILES['gambar']['tmp_name'], $tujuan)) {
                // Hapus gambar lama (jika bukan placeholder & file ada)
                $lama = __DIR__ . '/../assets/img/produk/' . $produk['gambar'];
                if ($produk['gambar'] && $produk['gambar'] !== 'no-image.png' && file_exists($lama)) {
                    @unlink($lama);
                }
                $namaFile = $baru;
            } else {
                $error = 'Gagal mengunggah gambar baru.';
            }
        }
    }

    if ($error === '') {
        $stmt = $koneksi->prepare(
            "UPDATE produk SET nama_produk = ?, kategori = ?, harga = ?, stok = ?, deskripsi = ?, gambar = ? WHERE id_produk = ?"
        );
        $stmt->bind_param("ssiissi", $nama, $kategori, $harga, $stok, $deskripsi, $namaFile, $id);
        if ($stmt->execute()) {
            $_SESSION['flash'] = ['tipe' => 'success', 'pesan' => 'Produk "' . $nama . '" berhasil diperbarui.'];
            header('Location: produk.php');
            exit;
        } else {
            $error = 'Terjadi kesalahan saat memperbarui produk.';
        }
    }

    // Bila gagal, tampilkan kembali input terakhir
    $produk['nama_produk'] = $nama;
    $produk['kategori']    = $kategori;
    $produk['harga']       = $harga;
    $produk['stok']        = $stok;
    $produk['deskripsi']   = $deskripsi;
}

$gambar_skrg = $produk['gambar'] && file_exists("../assets/img/produk/" . $produk['gambar'])
    ? "../assets/img/produk/" . $produk['gambar'] : "../assets/img/produk/no-image.png";

$page_title  = 'Edit Produk';
$active_menu = 'produk';
require_once '_header.php';
?>

<div class="page-head">
    <div>
        <h1>Edit Produk</h1>
        <p>Perbarui informasi produk <b><?= e($produk['nama_produk']) ?></b>.</p>
    </div>
    <a href="produk.php" class="btn btn-outline">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
        Kembali
    </a>
</div>

<?php if ($error): ?>
    <div class="alert alert-danger">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        <?= e($error) ?>
    </div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">
    <div class="checkout-layout">
        <div>
            <div class="panel">
                <div class="panel-head"><h3>Informasi Produk</h3></div>
                <div class="panel-body">
                    <div class="form-group">
                        <label>Nama Produk <span class="req">*</span></label>
                        <input type="text" name="nama_produk" class="form-control" value="<?= e($produk['nama_produk']) ?>" required>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Kategori <span class="req">*</span></label>
                            <select name="kategori" class="form-control" required>
                                <?php foreach ($kategori_list as $k): ?>
                                    <option value="<?= $k ?>" <?= $produk['kategori'] === $k ? 'selected' : '' ?>><?= $k ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Harga (Rp) <span class="req">*</span></label>
                            <input type="number" name="harga" class="form-control" min="0" value="<?= e($produk['harga']) ?>" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Stok <span class="req">*</span></label>
                        <input type="number" name="stok" class="form-control" min="0" value="<?= e($produk['stok']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Deskripsi Produk</label>
                        <textarea name="deskripsi" class="form-control" rows="4"><?= e($produk['deskripsi']) ?></textarea>
                    </div>
                </div>
            </div>
        </div>

        <aside class="order-recap" style="position:static">
            <h3>Gambar Produk</h3>
            <div class="current-img">
                <p class="form-hint" style="margin-bottom:6px">Gambar saat ini:</p>
                <img src="<?= e($gambar_skrg) ?>" alt="Gambar produk">
            </div>
            <div class="upload-area" id="uploadArea" style="margin-top:12px">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                <p>Klik untuk mengganti gambar<br><small>Kosongkan jika tidak ingin mengubah</small></p>
            </div>
            <input type="file" name="gambar" id="gambarInput" accept="image/*" style="display:none">
            <div class="upload-preview" id="imgPreview"></div>

            <button type="submit" class="btn btn-primary btn-block btn-lg" style="margin-top:18px">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2Z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                Simpan Perubahan
            </button>
        </aside>
    </div>
</form>

<?php require_once '_footer.php'; ?>

<?php
/**
 * Daftar / Registrasi Pelanggan
 * Membuat akun pelanggan baru. Setelah berhasil, langsung login otomatis.
 */
session_start();
require_once 'config/koneksi.php';

if (pelanggan_login()) {
    header('Location: index.php');
    exit;
}

$error = '';
$old = ['nama' => '', 'email' => '', 'no_hp' => '', 'alamat' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['nama']   = trim($_POST['nama'] ?? '');
    $old['email']  = trim($_POST['email'] ?? '');
    $old['no_hp']  = trim($_POST['no_hp'] ?? '');
    $old['alamat'] = trim($_POST['alamat'] ?? '');
    $password  = $_POST['password'] ?? '';
    $konfirmasi = $_POST['konfirmasi'] ?? '';

    $nama = $old['nama'];
    $email = $old['email'];
    $no_hp = $old['no_hp'];
    $alamat = $old['alamat'];

    // Validasi
    if ($nama === '' || $email === '' || $password === '') {
        $error = 'Nama, email, dan password wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } elseif ($password !== $konfirmasi) {
        $error = 'Konfirmasi password tidak cocok.';
    } else {
        // Cek email sudah dipakai atau belum
        $stmt = $koneksi->prepare("SELECT id_pelanggan FROM pelanggan WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        if ($stmt->get_result()->fetch_assoc()) {
            $error = 'Email sudah terdaftar. Silakan gunakan email lain atau login.';
        }
    }

    // Simpan akun baru
    if ($error === '') {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $koneksi->prepare(
            "INSERT INTO pelanggan (nama, email, password, no_hp, alamat) VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("sssss", $nama, $email, $hash, $no_hp, $alamat);
        if ($stmt->execute()) {
            // Login otomatis setelah daftar
            $_SESSION['pelanggan_login'] = true;
            $_SESSION['pelanggan_id']    = $koneksi->insert_id;
            $_SESSION['pelanggan_nama']  = $nama;
            $_SESSION['flash'] = ['tipe' => 'success', 'pesan' => 'Akun berhasil dibuat. Selamat berbelanja, ' . $nama . '!'];

            $tujuan = $_SESSION['redirect_after_login'] ?? 'index.php';
            unset($_SESSION['redirect_after_login']);
            header('Location: ' . $tujuan);
            exit;
        } else {
            $error = 'Terjadi kesalahan saat membuat akun. Silakan coba lagi.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun &middot; Toko Pan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="auth-wrap">
        <div class="auth-card" style="max-width:460px">
            <a href="index.php" class="brand" style="color:var(--ink-900);text-decoration:none">
                <span class="logo" style="background:var(--primary);color:#fff">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                </span>
                Toko <b>Pan</b>
            </a>
            <h1>Buat Akun Baru</h1>
            <p class="auth-sub">Daftar gratis untuk mulai berbelanja di Toko Pan.</p>

            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    <?= e($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label>Nama Lengkap <span class="req">*</span></label>
                    <input type="text" name="nama" class="form-control" placeholder="Nama lengkap" value="<?= e($old['nama']) ?>" required>
                </div>
                <div class="form-group">
                    <label>Email <span class="req">*</span></label>
                    <input type="email" name="email" class="form-control" placeholder="nama@email.com" value="<?= e($old['email']) ?>" required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Password <span class="req">*</span></label>
                        <input type="password" name="password" class="form-control" placeholder="Min. 6 karakter" required>
                    </div>
                    <div class="form-group">
                        <label>Konfirmasi <span class="req">*</span></label>
                        <input type="password" name="konfirmasi" class="form-control" placeholder="Ulangi password" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Nomor HP</label>
                    <input type="text" name="no_hp" class="form-control" placeholder="08xxxxxxxxxx" value="<?= e($old['no_hp']) ?>">
                </div>
                <div class="form-group">
                    <label>Alamat</label>
                    <textarea name="alamat" class="form-control" rows="2" placeholder="Alamat lengkap (opsional, bisa diisi saat checkout)"><?= e($old['alamat']) ?></textarea>
                </div>
                <button type="submit" class="btn btn-primary btn-block btn-lg">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/></svg>
                    Daftar Sekarang
                </button>
            </form>

            <div class="auth-demo">
                Sudah punya akun? <a href="login.php" style="color:var(--primary-700);font-weight:700">Masuk di sini</a>
            </div>
            <div class="auth-back">
                <a href="index.php">&larr; Kembali ke halaman toko</a>
            </div>
        </div>
    </div>
</body>
</html>

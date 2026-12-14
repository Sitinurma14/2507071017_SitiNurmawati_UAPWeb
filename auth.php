<?php
require_once 'koneksi.php';

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$pesanError  = '';
$pesanSukses = '';

$mode = (isset($_GET['mode']) && $_GET['mode'] === 'login') ? 'login' : 'register';

if (isset($_GET['pesan']) && $_GET['pesan'] === 'silakan_login') {
    $pesanError = 'Silakan login terlebih dahulu untuk mengakses sistem SIM-LAB.';
    $mode       = 'login';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? 'register';

    if ($aksi === 'register') {
        $mode     = 'register';
        $nama     = trim($_POST['nama'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($nama === '' || $email === '' || $password === '') {
            $pesanError = 'Semua kolom registrasi wajib diisi.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $pesanError = 'Format email tidak valid.';
        } elseif (strlen($password) < 6) {
            $pesanError = 'Password minimal terdiri dari 6 karakter.';
        } else {
            $cekStmt = mysqli_prepare($koneksi, 'SELECT id FROM users WHERE nama = ? OR email = ? LIMIT 1');
            mysqli_stmt_bind_param($cekStmt, 'ss', $nama, $email);
            mysqli_stmt_execute($cekStmt);
            mysqli_stmt_store_result($cekStmt);

            if (mysqli_stmt_num_rows($cekStmt) > 0) {
                $pesanError = 'Nama asisten atau email sudah terdaftar.';
            } else {
                $hashPassword = password_hash($password, PASSWORD_DEFAULT);
                $insStmt = mysqli_prepare($koneksi, 'INSERT INTO users (nama, email, password) VALUES (?, ?, ?)');
                mysqli_stmt_bind_param($insStmt, 'sss', $nama, $email, $hashPassword);

                if (mysqli_stmt_execute($insStmt)) {
                    $mode        = 'login';
                    $pesanSukses = 'Registrasi berhasil! Silakan login menggunakan akun yang baru dibuat.';
                } else {
                    $pesanError = 'Terjadi kesalahan saat menyimpan data registrasi.';
                }
                mysqli_stmt_close($insStmt);
            }
            mysqli_stmt_close($cekStmt);
        }
    } elseif ($aksi === 'login') {
        $mode     = 'login';
        $nama     = trim($_POST['nama'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($nama === '' || $password === '') {
            $pesanError = 'Nama asisten dan password wajib diisi.';
        } elseif (strlen($password) < 6) {
            $pesanError = 'Password minimal 6 karakter.';
        } else {
            $loginStmt = mysqli_prepare($koneksi, 'SELECT id, nama, email, password FROM users WHERE nama = ? LIMIT 1');
            mysqli_stmt_bind_param($loginStmt, 's', $nama);
            mysqli_stmt_execute($loginStmt);
            $result = mysqli_stmt_get_result($loginStmt);
            $user   = mysqli_fetch_assoc($result);
            mysqli_stmt_close($loginStmt);

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id']    = (int)$user['id'];
                $_SESSION['user_nama']  = $user['nama'];
                $_SESSION['user_email'] = $user['email'];
                header('Location: dashboard.php');
                exit;
            } else {
                $pesanError = 'Nama asisten atau password salah.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $mode === 'login' ? 'Login' : 'Registrasi' ?> - <?= e(KODE_SISTEM) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="site-header">
        <div class="brand-group">
            <img src="logolab.png" alt="Logo Laboratorium Komputer" width="48" height="48" class="brand-logo">
            <div>
                <h1 class="brand-title"><?= e(KODE_SISTEM) ?></h1>
                <p class="brand-subtitle"><?= e(infoIdentitasLab()) ?></p>
            </div>
        </div>
        <nav class="main-nav" aria-label="Navigasi Utama">
            <a href="auth.php?mode=register" class="nav-link <?= $mode === 'register' ? 'active' : '' ?>">Registrasi</a>
            <a href="auth.php?mode=login" class="nav-link <?= $mode === 'login' ? 'active' : '' ?>">Login</a>
            <a href="#tata-tertib" class="nav-link">Tata Tertib</a>
            <a href="https://www.unila.ac.id" target="_blank" rel="noopener noreferrer" class="nav-link">Website Unila</a>
        </nav>
    </header>

    <main class="container container-full">
        <section class="card auth-banner">
            <h2>Portal Asisten Laboratorium</h2>
            <p>
                <?php if ($mode === 'register'): ?>
                    Daftarkan akun asisten laboratorium terlebih dahulu sebelum masuk ke sistem.
                <?php else: ?>
                    Masuk menggunakan akun asisten laboratorium Anda untuk mengelola inventaris.
                <?php endif; ?>
            </p>
        </section>

        <?php if ($pesanError !== ''): ?>
            <div class="alert alert-error" role="alert"><?= e($pesanError) ?></div>
        <?php endif; ?>

        <?php if ($pesanSukses !== ''): ?>
            <div class="alert alert-success" role="status"><?= e($pesanSukses) ?></div>
        <?php endif; ?>

        <section class="auth-single-wrap">
            <?php if ($mode === 'register'): ?>
                <article class="card">
                    <form method="POST" action="auth.php?mode=register" class="form-layout auth-form">
                        <input type="hidden" name="aksi" value="register">
                        <fieldset class="form-fieldset">
                            <legend>Form Registrasi Asisten Baru</legend>

                            <div class="form-group">
                                <label for="reg_nama">Nama Lengkap / Username</label>
                                <input type="text" id="reg_nama" name="nama" required autocomplete="off" placeholder="Contoh: Siti Nurmawati">
                            </div>

                            <div class="form-group">
                                <label for="reg_email">Email</label>
                                <input type="email" id="reg_email" name="email" required autocomplete="off" placeholder="sitinurmawati@gmail.com">
                            </div>

                            <div class="form-group">
                                <label for="reg_password">Password</label>
                                <input type="password" id="reg_password" name="password" minlength="6" required autocomplete="new-password" placeholder="Minimal 6 karakter">
                            </div>

                            <div class="form-actions">
                                <button type="submit" class="btn btn-primary">Daftar Akun</button>
                                <a href="auth.php?mode=login" class="btn btn-secondary">Ke Halaman Login</a>
                            </div>
                        </fieldset>
                    </form>
                </article>
            <?php else: ?>
                <article class="card">
                    <form method="POST" action="auth.php?mode=login" class="form-layout auth-form">
                        <input type="hidden" name="aksi" value="login">
                        <fieldset class="form-fieldset">
                            <legend>Form Login Asisten</legend>

                            <div class="form-group">
                                <label for="login_nama">Nama Asisten</label>
                                <input type="text" id="login_nama" name="nama" required autocomplete="username" placeholder="Masukkan nama asisten">
                            </div>

                            <div class="form-group">
                                <label for="login_password">Password</label>
                                <input type="password" id="login_password" name="password" minlength="6" required autocomplete="current-password" placeholder="Minimal 6 karakter">
                            </div>

                            <div class="form-actions">
                                <button type="submit" class="btn btn-primary">Masuk</button>
                                <a href="auth.php?mode=register" class="btn btn-secondary">Kembali ke Registrasi</a>
                            </div>
                        </fieldset>
                    </form>
                </article>
            <?php endif; ?>
        </section>

        <aside id="tata-tertib" class="card info-box">
            <h3>Tata Tertib Inventaris</h3>
            <div class="info-float-wrap">
                <div class="float-info-box">
                    <strong>Ketentuan Singkat:</strong> Asisten wajib memverifikasi kondisi fisik dan kelengkapan alat sebelum diserahkan maupun dikembalikan.
                </div>
                <ol class="ordered-list">
                    <li>Peminjaman alat praktikum wajib dicatat pada sistem SIM-LAB sebelum penggunaan.</li>
                    <li>Periksa kondisi alat (Baik atau Perlu Kalibrasi) beserta kelengkapannya.</li>
                    <li>Peminjaman di luar jam operasional wajib mendapat izin Kepala Lab.</li>
                    <li>Kerusakan atau kehilangan alat segera dilaporkan kepada penanggung jawab lab.</li>
                </ol>
                <div class="clear-both"></div>
            </div>
        </aside>
    </main>

    <footer class="site-footer">
        <p><?= e(infoIdentitasLab()) ?> &mdash; <a href="https://www.unila.ac.id" target="_blank" rel="noopener noreferrer">Universitas Lampung</a></p>
    </footer>

    <script src="script.js"></script>
</body>
</html>
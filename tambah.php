<?php
require_once 'koneksi.php';
wajibLogin();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode_alat      = strtoupper(trim($_POST['kode_alat'] ?? ''));
    $nama_alat      = trim($_POST['nama_alat'] ?? '');
    $kategori       = trim($_POST['kategori'] ?? '');
    $jumlah         = (int)($_POST['jumlah'] ?? 0);
    $kondisi        = trim($_POST['kondisi'] ?? '');
    $perlengkapanArr= $_POST['perlengkapan'] ?? [];
    $tanggal_pinjam = trim($_POST['tanggal_pinjam'] ?? '');
    $jam_pinjam     = trim($_POST['jam_pinjam'] ?? '');
    $petugas        = trim($_POST['petugas_pencatat'] ?? $_SESSION['user_nama']);

    if ($kode_alat === '') {
        $errors[] = 'Kode alat wajib diisi.';
    }
    if ($nama_alat === '') {
        $errors[] = 'Nama alat wajib diisi.';
    }
    if (!in_array($kategori, $daftar_kategori, true)) {
        $errors[] = 'Kategori alat tidak valid.';
    }
    if ($jumlah < 1) {
        $errors[] = 'Jumlah unit minimal 1.';
    }
    if (!in_array($kondisi, $opsi_kondisi, true)) {
        $errors[] = 'Kondisi alat wajib dipilih.';
    }
    if ($tanggal_pinjam === '' || $jam_pinjam === '') {
        $errors[] = 'Tanggal dan jam pinjam wajib diisi.';
    }

    $perlengkapanValid = [];
    if (is_array($perlengkapanArr)) {
        foreach ($perlengkapanArr as $item) {
            if (in_array($item, $opsi_perlengkapan, true)) {
                $perlengkapanValid[] = $item;
            }
        }
    }
    $perlengkapanStr = !empty($perlengkapanValid) ? implode(', ', $perlengkapanValid) : 'Tidak ada';

    if (empty($errors)) {
        $stmt = mysqli_prepare(
            $koneksi,
            'INSERT INTO peminjaman (kode_alat, nama_alat, kategori, jumlah, kondisi, perlengkapan, tanggal_pinjam, jam_pinjam) VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );
        mysqli_stmt_bind_param(
            $stmt,
            'sssissss',
            $kode_alat,
            $nama_alat,
            $kategori,
            $jumlah,
            $kondisi,
            $perlengkapanStr,
            $tanggal_pinjam,
            $jam_pinjam
        );

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            header('Location: index.php?status=tambah_sukses');
            exit;
        } else {
            $errors[] = 'Gagal menyimpan data ke database.';
            mysqli_stmt_close($stmt);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Peminjaman - <?= e(KODE_SISTEM) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="site-header">
        <div class="brand-group">
            <img src="logolab.png" alt="Logo Laboratorium Komputer" width="48" height="48" class="brand-logo">
            <div>
                <h1 class="brand-title">Tambah Data Peminjaman</h1>
                <p class="brand-subtitle"><?= e(infoIdentitasLab()) ?></p>
            </div>
        </div>
        <nav class="main-nav" aria-label="Navigasi Tambah Data">
            <a href="dashboard.php" class="nav-link">Dashboard</a>
            <a href="index.php" class="nav-link">Data Peminjaman</a>
            <a href="tambah.php" class="nav-link active">Tambah Peminjaman</a>
            <a href="dashboard.php#tata-tertib" class="nav-link">Tata Tertib</a>
            <a href="https://www.unila.ac.id" target="_blank" rel="noopener noreferrer" class="nav-link">Unila</a>
            <a href="logout.php" class="nav-link nav-logout">Logout (<?= e($_SESSION['user_nama']) ?>)</a>
        </nav>
    </header>

    <main class="container">
        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <ul>
                    <?php foreach ($errors as $err): ?>
                        <li><?= e($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <section class="card">
            <form method="POST" action="tambah.php" class="form-layout">
                <input type="hidden" name="petugas_pencatat" value="<?= e($_SESSION['user_nama']) ?>">

                <fieldset class="form-fieldset">
                    <legend>Formulir Peminjaman Inventaris Lab</legend>

                    <div class="form-grid">
                        <div class="form-group">
                            <label for="kode_alat">Kode Alat</label>
                            <input type="text" id="kode_alat" name="kode_alat" list="saran-kode" required value="<?= e($_POST['kode_alat'] ?? '') ?>" placeholder="Pilih atau ketik kode alat">
                            <datalist id="saran-kode">
                                <?php foreach ($saran_kode_alat as $kode): ?>
                                    <option value="<?= e($kode) ?>"></option>
                                <?php endforeach; ?>
                            </datalist>
                        </div>

                        <div class="form-group">
                            <label for="nama_alat">Nama Alat</label>
                            <input type="text" id="nama_alat" name="nama_alat" required value="<?= e($_POST['nama_alat'] ?? '') ?>" placeholder="Contoh: Proyektor Epson EB-X500">
                        </div>

                        <div class="form-group">
                            <label for="kategori">Kategori Perangkat</label>
                            <select id="kategori" name="kategori" required>
                                <option value="">-- Pilih Kategori --</option>
                                <?php foreach ($daftar_kategori as $kat): ?>
                                    <option value="<?= e($kat) ?>" <?= (($_POST['kategori'] ?? '') === $kat) ? 'selected' : '' ?>><?= e($kat) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="jumlah">Jumlah Unit</label>
                            <input type="number" id="jumlah" name="jumlah" min="1" required value="<?= e($_POST['jumlah'] ?? '1') ?>">
                        </div>

                        <div class="form-group">
                            <label for="tanggal_pinjam">Tanggal Pinjam</label>
                            <input type="date" id="tanggal_pinjam" name="tanggal_pinjam" required value="<?= e($_POST['tanggal_pinjam'] ?? date('Y-m-d')) ?>">
                        </div>

                        <div class="form-group">
                            <label for="jam_pinjam">Jam Pinjam</label>
                            <input type="time" id="jam_pinjam" name="jam_pinjam" required value="<?= e($_POST['jam_pinjam'] ?? date('H:i')) ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <span class="group-label">Kondisi Alat</span>
                        <div class="inline-options">
                            <?php foreach ($opsi_kondisi as $kond): ?>
                                <label class="inline-check">
                                    <input type="radio" name="kondisi" value="<?= e($kond) ?>" required <?= (($_POST['kondisi'] ?? 'Baik') === $kond) ? 'checked' : '' ?>>
                                    <span><?= e($kond) ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="form-group">
                        <span class="group-label">Kelengkapan Tambahan</span>
                        <div class="inline-options">
                            <?php $terpilih = $_POST['perlengkapan'] ?? []; ?>
                            <?php foreach ($opsi_perlengkapan as $perl): ?>
                                <label class="inline-check">
                                    <input type="checkbox" name="perlengkapan[]" value="<?= e($perl) ?>" <?= in_array($perl, $terpilih, true) ? 'checked' : '' ?>>
                                    <span><?= e($perl) ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Simpan Data</button>
                        <a href="index.php" class="btn btn-secondary">Kembali</a>
                    </div>
                </fieldset>
            </form>
        </section>
    </main>

    <footer class="site-footer">
        <p><?= e(infoIdentitasLab()) ?> &mdash; Petugas: <?= e($_SESSION['user_nama']) ?></p>
    </footer>

    <script src="script.js"></script>
</body>
</html>
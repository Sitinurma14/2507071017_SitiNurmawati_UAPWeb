<?php
require_once 'koneksi.php';
wajibLogin();

$resTotal = mysqli_query($koneksi, 'SELECT COUNT(*) AS total_transaksi, COALESCE(SUM(jumlah), 0) AS total_unit FROM peminjaman');
$statData = mysqli_fetch_assoc($resTotal) ?: ['total_transaksi' => 0, 'total_unit' => 0];

$resBaik = mysqli_query($koneksi, "SELECT COUNT(*) AS total_baik FROM peminjaman WHERE kondisi = 'Baik'");
$statBaik = mysqli_fetch_assoc($resBaik) ?: ['total_baik' => 0];

$resKalibrasi = mysqli_query($koneksi, "SELECT COUNT(*) AS total_kalibrasi FROM peminjaman WHERE kondisi = 'Perlu Kalibrasi'");
$statKalibrasi = mysqli_fetch_assoc($resKalibrasi) ?: ['total_kalibrasi' => 0];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?= e(KODE_SISTEM) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="site-header">
        <div class="brand-group">
            <img src="logolab.png" alt="Logo Laboratorium Komputer" width="48" height="48" class="brand-logo">
            <div>
                <h1 class="brand-title"><?= e(KODE_SISTEM) ?> Dashboard</h1>
                <p class="brand-subtitle"><?= e(infoIdentitasLab()) ?></p>
            </div>
        </div>
        <nav class="main-nav" aria-label="Navigasi Dashboard">
            <a href="dashboard.php" class="nav-link active">Dashboard</a>
            <a href="index.php" class="nav-link">Data Peminjaman</a>
            <a href="tambah.php" class="nav-link">Tambah Peminjaman</a>
            <a href="#tata-tertib" class="nav-link">Tata Tertib</a>
            <a href="https://www.unila.ac.id" target="_blank" rel="noopener noreferrer" class="nav-link">Unila</a>
            <a href="logout.php" class="nav-link nav-logout">Logout (<?= e($_SESSION['user_nama']) ?>)</a>
        </nav>
    </header>

    <main class="container">
        <section class="card welcome-section">
            <h2>Selamat Datang, <?= e($_SESSION['user_nama']) ?></h2>
            <p>Petugas aktif: <strong><?= e($_SESSION['user_nama']) ?></strong> (<?= e($_SESSION['user_email']) ?>)</p>
        </section>

        <section class="stats-grid" aria-label="Ringkasan Statistik">
            <article class="card stat-card">
                <span class="badge-abs badge-info">Aktif</span>
                <h3>Total Transaksi</h3>
                <p class="stat-number"><?= (int)$statData['total_transaksi'] ?></p>
                <p class="stat-desc">Catatan peminjaman tersimpan</p>
            </article>

            <article class="card stat-card">
                <span class="badge-abs badge-success">Unit</span>
                <h3>Total Alat Dipinjam</h3>
                <p class="stat-number"><?= (int)$statData['total_unit'] ?></p>
                <p class="stat-desc">Akumulasi jumlah unit alat</p>
            </article>

            <article class="card stat-card">
                <span class="badge-abs badge-warning">Cek Fisik</span>
                <h3>Status Kondisi Baik</h3>
                <p class="stat-number"><?= (int)$statBaik['total_baik'] ?></p>
                <p class="stat-desc">Data dengan kondisi Baik</p>
            </article>

            <article class="card stat-card">
                <span class="badge-abs badge-warning">Cek Fisik</span>
                <h3>Perlu Kalibrasi</h3>
                <p class="stat-number"><?= (int)$statKalibrasi['total_kalibrasi'] ?></p>
                <p class="stat-desc">Data dengan kondisi Perlu Kalibrasi</p>
            </article>
        </section>

        <section class="card">
            <h2>Jadwal Piket Asisten Laboratorium</h2>
            <div class="table-responsive">
                <table class="data-table schedule-table">
                    <thead>
                        <tr>
                            <th rowspan="2">Hari</th>
                            <th colspan="2">Jam Operasional</th>
                            <th rowspan="2">Penanggung Jawab</th>
                        </tr>
                        <tr>
                            <th>Sesi Pagi</th>
                            <th>Sesi Siang</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Senin - Rabu</td>
                            <td>08:00 - 11:30 WIB</td>
                            <td>13:00 - 16:00 WIB</td>
                            <td rowspan="2">Asisten Divisi Jaringan</td>
                        </tr>
                        <tr>
                            <td>Kamis</td>
                            <td>08:00 - 11:00 WIB</td>
                            <td>13:30 - 16:00 WIB</td>
                        </tr>
                        <tr>
                            <td>Jumat</td>
                            <td>08:00 - 11:00 WIB</td>
                            <td>13:30 - 16:00 WIB</td>
                            <td>Asisten Divisi Pemrograman</td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="4">Catatan: Peminjaman di luar jam operasional wajib izin Kepala Lab</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </section>

        <div class="split-info-grid">
            <aside id="tata-tertib" class="card info-box">
                <h3>Tata Tertib Peminjaman Inventaris</h3>
                <div class="float-info-box">
                    <strong>Info Layanan:</strong> Pastikan seluruh perangkat dikembalikan tepat waktu sesuai jadwal sesi praktikum.
                </div>
                <ol class="ordered-list">
                    <li>Mahasiswa/asisten mengisi form peminjaman secara lengkap dan akurat.</li>
                    <li>Cek kelengkapan aksesoris seperti kabel power, tas/case, dan manual book.</li>
                    <li>Alat yang mengalami kendala teknis wajib ditandai sebagai <em>Perlu Kalibrasi</em>.</li>
                    <li>Peminjaman di luar jam operasional wajib izin Kepala Lab.</li>
                </ol>
                <div class="clear-both"></div>
            </aside>

            <section class="card info-box kategori-card">
                <h3>Daftar Kategori Alat</h3>
                <ul class="unordered-list">
                    <?php foreach ($daftar_kategori as $kategori): ?>
                        <li><?= e($kategori) ?></li>
                    <?php endforeach; ?>
                </ul>
            </section>
        </div>
    </main>

    <footer class="site-footer">
        <p><?= e(infoIdentitasLab()) ?> &mdash; <a href="https://www.unila.ac.id" target="_blank" rel="noopener noreferrer">Portal Resmi Universitas Lampung</a></p>
    </footer>

    <script src="script.js"></script>
</body>
</html>
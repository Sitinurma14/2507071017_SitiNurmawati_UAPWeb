<?php
require_once 'koneksi.php';
wajibLogin();

$cari     = trim($_GET['cari'] ?? '');
$kategori = trim($_GET['kategori'] ?? '');
$kondisi  = trim($_GET['kondisi'] ?? '');

$sql    = 'SELECT * FROM peminjaman WHERE 1=1';
$types  = '';
$params = [];

if ($cari !== '') {
    $sql .= ' AND (kode_alat LIKE ? OR nama_alat LIKE ? OR perlengkapan LIKE ?)';
    $likeCari = '%' . $cari . '%';
    $types   .= 'sss';
    $params[] = $likeCari;
    $params[] = $likeCari;
    $params[] = $likeCari;
}

if ($kategori !== '') {
    $sql .= ' AND kategori = ?';
    $types   .= 's';
    $params[] = $kategori;
}

if ($kondisi !== '') {
    $sql .= ' AND kondisi = ?';
    $types   .= 's';
    $params[] = $kondisi;
}

$sql .= ' ORDER BY tanggal_pinjam DESC, jam_pinjam DESC, id DESC';

$stmt = mysqli_prepare($koneksi, $sql);
if ($types !== '') {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

nomorUrutOtomatis(true);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Peminjaman - <?= e(KODE_SISTEM) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="site-header">
        <div class="brand-group">
            <img src="logolab.png" alt="Logo Laboratorium Komputer" width="48" height="48" class="brand-logo">
            <div>
                <h1 class="brand-title">Data Peminjaman Inventaris</h1>
                <p class="brand-subtitle"><?= e(infoIdentitasLab()) ?></p>
            </div>
        </div>
        <nav class="main-nav" aria-label="Navigasi Data">
            <a href="dashboard.php" class="nav-link">Dashboard</a>
            <a href="index.php" class="nav-link active">Data Peminjaman</a>
            <a href="tambah.php" class="nav-link">Tambah Peminjaman</a>
            <a href="dashboard.php#tata-tertib" class="nav-link">Tata Tertib</a>
            <a href="https://www.unila.ac.id" target="_blank" rel="noopener noreferrer" class="nav-link">Unila</a>
            <a href="logout.php" class="nav-link nav-logout">Logout (<?= e($_SESSION['user_nama']) ?>)</a>
        </nav>
    </header>

    <main class="container">
        <?php if (isset($_GET['status'])): ?>
            <?php if ($_GET['status'] === 'tambah_sukses'): ?>
                <div class="alert alert-success">Data peminjaman berhasil ditambahkan.</div>
            <?php elseif ($_GET['status'] === 'edit_sukses'): ?>
                <div class="alert alert-success">Data peminjaman berhasil diperbarui.</div>
            <?php elseif ($_GET['status'] === 'hapus_sukses'): ?>
                <div class="alert alert-success">Data peminjaman berhasil dihapus.</div>
            <?php endif; ?>
        <?php endif; ?>

        <section class="card">
            <div class="section-header-flex">
                <h2>Daftar Peminjaman Alat</h2>
                <a href="tambah.php" class="btn btn-primary">+ Tambah Peminjaman</a>
            </div>

            <form method="GET" action="index.php" class="filter-form">
                <div class="form-group">
                    <label for="cari">Pencarian Kata Kunci</label>
                    <input type="search" id="cari" name="cari" value="<?= e($cari) ?>" placeholder="Cari kode, nama alat, atau perlengkapan...">
                </div>

                <div class="form-group">
                    <label for="filter_kategori">Filter Kategori</label>
                    <select id="filter_kategori" name="kategori">
                        <option value="">-- Semua Kategori --</option>
                        <?php foreach ($daftar_kategori as $kat): ?>
                            <option value="<?= e($kat) ?>" <?= $kategori === $kat ? 'selected' : '' ?>><?= e($kat) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="filter_kondisi">Filter Kondisi</label>
                    <select id="filter_kondisi" name="kondisi">
                        <option value="">-- Semua Kondisi --</option>
                        <?php foreach ($opsi_kondisi as $kond): ?>
                            <option value="<?= e($kond) ?>" <?= $kondisi === $kond ? 'selected' : '' ?>><?= e($kond) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="filter-actions">
                    <button type="submit" class="btn btn-primary">Terapkan</button>
                    <a href="index.php" class="btn btn-secondary">Reset</a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Alat</th>
                            <th>Nama Alat</th>
                            <th>Kategori</th>
                            <th>Jumlah</th>
                            <th>Kondisi</th>
                            <th>Perlengkapan</th>
                            <th>Tanggal &amp; Jam</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $adaData = false; ?>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <?php $adaData = true; ?>
                            <tr>
                                <td><?= nomorUrutOtomatis() ?></td>
                                <td><strong><?= e($row['kode_alat']) ?></strong></td>
                                <td><?= e($row['nama_alat']) ?></td>
                                <td><?= e($row['kategori']) ?></td>
                                <td><?= (int)$row['jumlah'] ?></td>
                                <td>
                                    <span class="status-pill <?= $row['kondisi'] === 'Baik' ? 'pill-baik' : 'pill-kalibrasi' ?>">
                                        <?= e($row['kondisi']) ?>
                                    </span>
                                </td>
                                <td><?= e($row['perlengkapan']) ?></td>
                                <td><?= e($row['tanggal_pinjam']) ?> <?= e(substr($row['jam_pinjam'], 0, 5)) ?></td>
                                <td class="aksi-cell">
                                    <a href="edit.php?id=<?= (int)$row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                    <a href="hapus.php?id=<?= (int)$row['id'] ?>"
                                       class="btn btn-sm btn-danger btn-delete-confirm"
                                       data-nama="<?= e($row['kode_alat'] . ' - ' . $row['nama_alat']) ?>">Hapus</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                        <?php mysqli_stmt_close($stmt); ?>

                        <?php if (!$adaData): ?>
                            <tr>
                                <td colspan="9" class="text-center">Belum ada data peminjaman yang sesuai.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <p><?= e(infoIdentitasLab()) ?> &mdash; <a href="https://www.unila.ac.id" target="_blank" rel="noopener noreferrer">Universitas Lampung</a></p>
    </footer>

    <script src="script.js"></script>
</body>
</html>
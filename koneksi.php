<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('NAMA_LAB', 'Laboratorium Komputer Jurusan Ilmu Komputer');
const KODE_SISTEM = 'SIM-LAB';

$daftar_kategori = [
    'Proyektor & Display',
    'Jaringan & Kabel LAN',
    'Router & Switch',
    'Instrumen & Multimeter',
    'Audio & Komputer'
];

$saran_kode_alat = [
    'LAB-PRJ-01',
    'LAB-PRJ-02',
    'LAB-LAN-01',
    'LAB-RTR-02',
    'LAB-MLT-01',
    'LAB-AUD-01'
];

$opsi_perlengkapan = [
    'Kabel Power',
    'Tas/Case',
    'Manual Book'
];

$opsi_kondisi = [
    'Baik',
    'Perlu Kalibrasi'
];

$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'db_uap_simlab';

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die('Koneksi database gagal: ' . mysqli_connect_error());
}

mysqli_set_charset($koneksi, 'utf8mb4');

function nomorUrutOtomatis(bool $reset = false): int
{
    static $nomor = 0;
    if ($reset) {
        $nomor = 0;
        return $nomor;
    }
    $nomor++;
    return $nomor;
}

function infoIdentitasLab(): string
{
    global $daftar_kategori;
    $jumlahKategori = count($daftar_kategori);
    return KODE_SISTEM . ' - ' . NAMA_LAB;
}

function wajibLogin(): void
{
    if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
        header('Location: auth.php?pesan=silakan_login');
        exit;
    }
}

function e(?string $teks): string
{
    return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8');
}
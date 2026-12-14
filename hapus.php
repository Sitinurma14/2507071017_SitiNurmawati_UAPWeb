<?php
require_once 'koneksi.php';
wajibLogin();

$id = (int)($_GET['id'] ?? 0);
if ($id > 0) {
    $stmt = mysqli_prepare($koneksi, 'DELETE FROM peminjaman WHERE id = ?');
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header('Location: index.php?status=hapus_sukses');
    exit;
}

header('Location: index.php');
exit;
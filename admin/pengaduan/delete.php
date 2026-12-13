<?php

// Autentikasi dan koneksi database
require_once '../../includes/auth.php';
requireRole('admin');

require_once '../../config/koneksi.php';

// Memeriksa token keamanan
verifyCsrf();

// Mengambil ID pengaduan
$id = (int) ($_POST['id'] ?? 0);

// Memeriksa ID pengaduan
if ($id <= 0) {

    setFlash('error', 'ID pengaduan tidak valid.');

    redirect('/admin/pengaduan/index.php');
}

// Menghapus data pengaduan
$stmt = $conn->prepare(
    "DELETE FROM complaints WHERE id = ?"
);

$stmt->bind_param("i", $id);

try {

    $stmt->execute();

    // Memeriksa apakah data berhasil dihapus
    if ($stmt->affected_rows > 0) {

        setFlash('success', 'Pengaduan berhasil dihapus.');
    } else {

        setFlash('error', 'Pengaduan tidak ditemukan.');
    }
} catch (mysqli_sql_exception $e) {

    setFlash('error', 'Pengaduan gagal dihapus.');
}

// Kembali ke halaman daftar pengaduan
redirect('/admin/pengaduan/index.php');

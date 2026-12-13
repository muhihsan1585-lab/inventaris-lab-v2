<?php

// Autentikasi dan koneksi database
require_once '../../includes/auth.php';
requireRole('admin');

require_once '../../config/koneksi.php';

// Memeriksa token keamanan
verifyCsrf();

// Mengambil ID barang
$id = (int) ($_POST['id'] ?? 0);

// Mengambil data barang
$stmt = $conn->prepare(
    "SELECT * FROM items WHERE id = ?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$barang = $stmt->get_result()->fetch_assoc();

// Jika barang tidak ditemukan
if (!$barang) {

    setFlash('error', 'Barang tidak ditemukan.');

    redirect('/admin/barang/index.php');
}

// Memeriksa apakah barang memiliki pengaduan
$stmt = $conn->prepare(
    "SELECT id FROM complaints WHERE item_id = ?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

if ($stmt->get_result()->num_rows > 0) {

    setFlash('error', 'Barang memiliki riwayat pengaduan dan tidak dapat dihapus.');

    redirect('/admin/barang/index.php');
}

// Menghapus data barang dari database
$stmt = $conn->prepare(
    "DELETE FROM items WHERE id = ?"
);

$stmt->bind_param("i", $id);

try {

    $stmt->execute();
} catch (mysqli_sql_exception $e) {

    setFlash('error', 'Barang gagal dihapus.');

    redirect('/admin/barang/index.php');
}

// Menghapus foto jika data berhasil dihapus
if ($stmt->affected_rows > 0) {

    $folder = __DIR__ . '/../../assets/uploads/barang/';

    if (!empty($barang['item_photo'])) {

        $foto = $folder . basename($barang['item_photo']);

        if (file_exists($foto)) {

            unlink($foto);
        }
    }

    setFlash('success', 'Barang berhasil dihapus.');
} else {

    setFlash('error', 'Barang gagal dihapus.');
}

// Kembali ke halaman inventaris
redirect('/admin/barang/index.php');

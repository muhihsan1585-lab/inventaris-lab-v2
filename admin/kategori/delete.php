<?php

// ========================================
// 1. AUTENTIKASI DAN KONEKSI DATABASE
// ========================================

require_once __DIR__ . '/../../includes/auth.php';

requireRole('admin');

require_once __DIR__ . '/../../config/koneksi.php';

// Memeriksa metode POST dan token keamanan
verifyCsrf();


// ========================================
// 2. MENGAMBIL ID KATEGORI
// ========================================

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

// Memastikan ID valid
if (!$id || $id < 1) {

    setFlash('error', 'ID kategori tidak valid.');

    redirect('/admin/kategori/index.php');
}


// ========================================
// 3. MEMERIKSA RELASI DENGAN BARANG
// ========================================

// Menghitung jumlah barang pada kategori
$stmt = $conn->prepare(
    "SELECT COUNT(*) AS total
     FROM items
     WHERE category_id = ?"
);

$stmt->bind_param('i', $id);

$stmt->execute();

$result = $stmt->get_result()->fetch_assoc();

$totalItems = (int) $result['total'];

// Mencegah kategori yang masih digunakan dihapus
if ($totalItems > 0) {

    setFlash(
        'error',
        'Kategori tidak dapat dihapus karena masih memiliki barang.'
    );

    redirect('/admin/kategori/index.php');
}

$stmt->close();


// ========================================
// 4. MENGHAPUS KATEGORI
// ========================================

try {

    // Menyiapkan query DELETE
    $stmt = $conn->prepare(
        "DELETE FROM categories WHERE id = ?"
    );

    $stmt->bind_param('i', $id);

    $stmt->execute();

    // Memeriksa apakah data berhasil dihapus
    if ($stmt->affected_rows > 0) {

        setFlash('success', 'Kategori berhasil dihapus.');
    } else {

        setFlash('error', 'Kategori tidak ditemukan.');
    }
} catch (mysqli_sql_exception $e) {

    // Menangani kategori yang masih memiliki relasi
    if ($e->getCode() === 1451) {

        setFlash(
            'error',
            'Kategori masih digunakan oleh barang inventaris.'
        );
    } else {

        error_log($e->getMessage());

        setFlash('error', 'Kategori gagal dihapus.');
    }
}

// Kembali ke halaman daftar kategori
redirect('/admin/kategori/index.php');

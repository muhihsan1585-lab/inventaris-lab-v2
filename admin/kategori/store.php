<?php

// ========================================
// 1. AUTENTIKASI DAN KONEKSI DATABASE
// ========================================

require_once __DIR__ . '/../../includes/auth.php';

requireRole('admin');

require_once __DIR__ . '/../../config/koneksi.php';

// Memeriksa keamanan formulir
verifyCsrf();


// ========================================
// 2. MENGAMBIL DATA FORMULIR
// ========================================

$categoryName = trim((string) ($_POST['category_name'] ?? ''));

// Menyimpan input apabila terjadi kesalahan
$_SESSION['old_category_name'] = $categoryName;


// ========================================
// 3. VALIDASI INPUT
// ========================================

// Memastikan nama kategori tidak kosong
if ($categoryName === '') {

    setFlash('error', 'Nama kategori wajib diisi.');

    redirect('/admin/kategori/create.php');
}

// Memeriksa panjang nama kategori
if (
    mb_strlen($categoryName) < 2 ||
    mb_strlen($categoryName) > 150
) {

    setFlash(
        'error',
        'Nama kategori harus terdiri dari 2-150 karakter.'
    );

    redirect('/admin/kategori/create.php');
}


// ========================================
// 4. MEMERIKSA KATEGORI DUPLIKAT
// ========================================

$stmt = $conn->prepare(
    "SELECT id
     FROM categories
     WHERE category_name = ?
     LIMIT 1"
);

$stmt->bind_param('s', $categoryName);

$stmt->execute();

$result = $stmt->get_result();

// Jika nama kategori sudah tersedia
if ($result->num_rows > 0) {

    setFlash('error', 'Nama kategori sudah digunakan.');

    redirect('/admin/kategori/create.php');
}

$stmt->close();


// ========================================
// 5. MENYIMPAN KATEGORI
// ========================================

try {

    // Menyiapkan query INSERT
    $stmt = $conn->prepare(
        "INSERT INTO categories (category_name)
         VALUES (?)"
    );

    $stmt->bind_param('s', $categoryName);

    $stmt->execute();

    // Menghapus input sementara
    unset($_SESSION['old_category_name']);

    // Menampilkan notifikasi berhasil
    setFlash('success', 'Kategori berhasil ditambahkan.');

    redirect('/admin/kategori/index.php');
} catch (mysqli_sql_exception $e) {

    // Menangani kategori duplikat
    if ($e->getCode() === 1062) {

        setFlash('error', 'Nama kategori sudah digunakan.');
    } else {

        // Menyimpan detail kesalahan pada log server
        error_log($e->getMessage());

        setFlash('error', 'Kategori gagal ditambahkan.');
    }

    redirect('/admin/kategori/create.php');
}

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

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

$categoryName = trim((string) ($_POST['category_name'] ?? ''));

// Memastikan ID valid
if (!$id || $id < 1) {

    setFlash('error', 'ID kategori tidak valid.');

    redirect('/admin/kategori/index.php');
}

// Menyimpan input sementara
$_SESSION['old_edit_category'][$id] = $categoryName;


// ========================================
// 3. VALIDASI NAMA KATEGORI
// ========================================

if (
    mb_strlen($categoryName) < 2 ||
    mb_strlen($categoryName) > 150
) {

    setFlash(
        'error',
        'Nama kategori harus terdiri dari 2-150 karakter.'
    );

    redirect('/admin/kategori/edit.php?id=' . $id);
}


// ========================================
// 4. MEMERIKSA KEBERADAAN KATEGORI
// ========================================

$stmt = $conn->prepare(
    "SELECT id FROM categories WHERE id = ?"
);

$stmt->bind_param('i', $id);

$stmt->execute();

if ($stmt->get_result()->num_rows === 0) {

    unset($_SESSION['old_edit_category'][$id]);

    setFlash('error', 'Kategori tidak ditemukan.');

    redirect('/admin/kategori/index.php');
}

$stmt->close();


// ========================================
// 5. MEMERIKSA NAMA DUPLIKAT
// ========================================

// ID kategori yang sedang diedit dikecualikan
$stmt = $conn->prepare(
    "SELECT id
     FROM categories
     WHERE category_name = ?
     AND id != ?
     LIMIT 1"
);

$stmt->bind_param('si', $categoryName, $id);

$stmt->execute();

if ($stmt->get_result()->num_rows > 0) {

    setFlash('error', 'Nama kategori sudah digunakan.');

    redirect('/admin/kategori/edit.php?id=' . $id);
}

$stmt->close();


// ========================================
// 6. MEMPERBARUI DATA KATEGORI
// ========================================

try {

    // Menyiapkan query UPDATE
    $stmt = $conn->prepare(
        "UPDATE categories
         SET category_name = ?
         WHERE id = ?"
    );

    $stmt->bind_param('si', $categoryName, $id);

    $stmt->execute();

    // Menghapus input sementara
    unset($_SESSION['old_edit_category'][$id]);

    // Menampilkan notifikasi berhasil
    setFlash('success', 'Kategori berhasil diperbarui.');

    redirect('/admin/kategori/index.php');
} catch (mysqli_sql_exception $e) {

    if ($e->getCode() === 1062) {

        setFlash('error', 'Nama kategori sudah digunakan.');
    } else {

        error_log($e->getMessage());

        setFlash('error', 'Kategori gagal diperbarui.');
    }

    redirect('/admin/kategori/edit.php?id=' . $id);
}

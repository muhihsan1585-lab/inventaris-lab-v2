<?php

// Autentikasi dan koneksi database
require_once '../../includes/auth.php';
requireRole('admin');

require_once '../../config/koneksi.php';

// Memeriksa token keamanan
verifyCsrf();

// Mengambil data dari form
$id = (int) ($_POST['id'] ?? 0);
$role = $_POST['role'] ?? '';


// ========================================
// 1. VALIDASI DATA
// ========================================

// Memeriksa ID pengguna
if ($id <= 0) {

    setFlash('error', 'ID pengguna tidak valid.');

    redirect('/admin/pengguna/index.php');
}

// Mencegah admin mengubah role sendiri
if ($id == $_SESSION['user_id']) {

    setFlash('error', 'Anda tidak dapat mengubah role sendiri.');

    redirect('/admin/pengguna/index.php');
}

// Memeriksa pilihan role
if (!in_array($role, ['admin', 'user'], true)) {

    setFlash('error', 'Role pengguna tidak valid.');

    redirect('/admin/pengguna/edit.php?id=' . $id);
}


// ========================================
// 2. MEMERIKSA DATA PENGGUNA
// ========================================

$stmt = $conn->prepare(
    "SELECT id, role FROM users WHERE id = ?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$user = $stmt->get_result()->fetch_assoc();

if (!$user) {

    setFlash('error', 'Pengguna tidak ditemukan.');

    redirect('/admin/pengguna/index.php');
}

// Jika role tidak berubah
if ($user['role'] == $role) {

    setFlash('success', 'Tidak ada perubahan role pengguna.');

    redirect('/admin/pengguna/index.php');
}


// ========================================
// 3. UPDATE ROLE PENGGUNA
// ========================================

$stmt = $conn->prepare(
    "UPDATE users SET role = ? WHERE id = ?"
);

$stmt->bind_param("si", $role, $id);

try {

    $stmt->execute();

    setFlash('success', 'Role pengguna berhasil diperbarui.');
} catch (mysqli_sql_exception $e) {

    setFlash('error', 'Role pengguna gagal diperbarui.');
}

// Kembali ke daftar pengguna
redirect('/admin/pengguna/index.php');

<?php

// Autentikasi dan koneksi database
require_once '../../includes/auth.php';
requireRole('admin');

require_once '../../config/koneksi.php';

// Memeriksa token keamanan
verifyCsrf();

// Mengambil ID pengguna
$id = (int) ($_POST['id'] ?? 0);


// ========================================
// 1. VALIDASI PENGGUNA
// ========================================

if ($id <= 0) {

    setFlash('error', 'ID pengguna tidak valid.');

    redirect('/admin/pengguna/index.php');
}

// Mencegah admin menghapus akun sendiri
if ($id == $_SESSION['user_id']) {

    setFlash('error', 'Anda tidak dapat menghapus akun sendiri.');

    redirect('/admin/pengguna/index.php');
}

// Mengambil data pengguna
$stmt = $conn->prepare(
    "SELECT id, username, photo FROM users WHERE id = ?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$user = $stmt->get_result()->fetch_assoc();

// Jika pengguna tidak ditemukan
if (!$user) {

    setFlash('error', 'Pengguna tidak ditemukan.');

    redirect('/admin/pengguna/index.php');
}


// ========================================
// 2. MEMERIKSA RIWAYAT PENGADUAN
// ========================================

$stmt = $conn->prepare(
    "SELECT id FROM complaints WHERE user_id = ?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

if ($stmt->get_result()->num_rows > 0) {

    setFlash(
        'error',
        'Pengguna memiliki riwayat pengaduan dan tidak dapat dihapus.'
    );

    redirect('/admin/pengguna/index.php');
}


// ========================================
// 3. MENGHAPUS AKUN PENGGUNA
// ========================================

$stmt = $conn->prepare(
    "DELETE FROM users WHERE id = ?"
);

$stmt->bind_param("i", $id);

try {

    $stmt->execute();
} catch (mysqli_sql_exception $e) {

    setFlash('error', 'Pengguna gagal dihapus.');

    redirect('/admin/pengguna/index.php');
}


// ========================================
// 4. MENGHAPUS FOTO PROFIL
// ========================================

if ($stmt->affected_rows > 0) {

    // Lokasi folder foto profil
    $folder = __DIR__ . '/../../assets/uploads/profil/';

    // Memeriksa apakah pengguna memiliki foto
    if (!empty($user['photo'])) {

        $foto = $folder . basename($user['photo']);

        if (is_file($foto)) {

            unlink($foto);
        }
    }

    setFlash('success', 'Pengguna berhasil dihapus.');
} else {

    setFlash('error', 'Pengguna gagal dihapus.');
}

// Kembali ke halaman daftar pengguna
redirect('/admin/pengguna/index.php');

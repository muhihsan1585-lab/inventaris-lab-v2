<?php

// Autentikasi dan koneksi database
require_once '../includes/auth.php';
requireLogin();

require_once '../config/koneksi.php';

// Memeriksa token keamanan
verifyCsrf();

// Mengambil data dari form
$userId = (int) $_SESSION['user_id'];

$passwordLama = $_POST['old_password'] ?? '';
$passwordBaru = $_POST['new_password'] ?? '';
$konfirmasi = $_POST['confirm_password'] ?? '';


// ========================================
// 1. VALIDASI INPUT
// ========================================

if (
    $passwordLama === '' ||
    $passwordBaru === '' ||
    $konfirmasi === ''
) {

    setFlash('error', 'Seluruh kolom password wajib diisi.');

    redirect('/profil/password.php');
}

// Memeriksa panjang password
if (
    mb_strlen($passwordBaru) < 8 ||
    strlen($passwordBaru) > 72
) {

    setFlash(
        'error',
        'Password minimal 8 karakter dan maksimal 72 byte.'
    );

    redirect('/profil/password.php');
}

// Memeriksa konfirmasi password
if ($passwordBaru !== $konfirmasi) {

    setFlash('error', 'Konfirmasi password tidak sesuai.');

    redirect('/profil/password.php');
}


// ========================================
// 2. MENGAMBIL PASSWORD DARI DATABASE
// ========================================

$stmt = $conn->prepare(
    "SELECT password FROM users WHERE id = ?"
);

$stmt->bind_param("i", $userId);
$stmt->execute();

$user = $stmt->get_result()->fetch_assoc();

if (!$user) {

    setFlash('error', 'Akun tidak ditemukan.');

    redirect('/profil/index.php');
}


// ========================================
// 3. MEMERIKSA PASSWORD LAMA
// ========================================

if (!password_verify($passwordLama, $user['password'])) {

    setFlash('error', 'Password lama tidak sesuai.');

    redirect('/profil/password.php');
}

// Password baru tidak boleh sama
if (password_verify($passwordBaru, $user['password'])) {

    setFlash(
        'error',
        'Password baru tidak boleh sama dengan password lama.'
    );

    redirect('/profil/password.php');
}


// ========================================
// 4. HASH PASSWORD BARU
// ========================================

$passwordHash = password_hash(
    $passwordBaru,
    PASSWORD_DEFAULT
);


// ========================================
// 5. UPDATE PASSWORD
// ========================================

$stmt = $conn->prepare(
    "UPDATE users SET password = ? WHERE id = ?"
);

$stmt->bind_param("si", $passwordHash, $userId);

try {

    $stmt->execute();
} catch (mysqli_sql_exception $e) {

    setFlash('error', 'Password gagal diperbarui.');

    redirect('/profil/password.php');
}

// Memperbarui ID session
session_regenerate_id(true);

setFlash('success', 'Password berhasil diperbarui.');

redirect('/profil/index.php');

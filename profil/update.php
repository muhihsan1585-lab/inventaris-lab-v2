<?php

// Autentikasi dan koneksi database
require_once '../includes/auth.php';
requireLogin();

require_once '../config/koneksi.php';

// Memeriksa token keamanan
verifyCsrf();

// Mengambil data
$userId = (int) $_SESSION['user_id'];
$username = trim($_POST['username'] ?? '');


// ========================================
// 1. VALIDASI USERNAME
// ========================================

if (!preg_match('/^[a-zA-Z0-9_]{4,30}$/', $username)) {

    setFlash(
        'error',
        'Username harus terdiri dari 4-30 huruf, angka, atau underscore.'
    );

    redirect('/profil/index.php');
}


// ========================================
// 2. MEMERIKSA DUPLIKASI USERNAME
// ========================================

$stmt = $conn->prepare(
    "SELECT id FROM users
     WHERE username = ? AND id != ?"
);

$stmt->bind_param("si", $username, $userId);
$stmt->execute();

if ($stmt->get_result()->num_rows > 0) {

    setFlash('error', 'Username sudah digunakan.');

    redirect('/profil/index.php');
}


// ========================================
// 3. MENGAMBIL FOTO PROFIL LAMA
// ========================================

$stmt = $conn->prepare(
    "SELECT photo FROM users WHERE id = ?"
);

$stmt->bind_param("i", $userId);
$stmt->execute();

$user = $stmt->get_result()->fetch_assoc();

if (!$user) {

    setFlash('error', 'Akun tidak ditemukan.');

    redirect('/profil/index.php');
}

$fotoLama = $user['photo'];
$foto = $fotoLama;

// Lokasi penyimpanan foto profil
$folder = __DIR__ . '/../assets/uploads/profil/';

// Membuat folder jika belum tersedia
if (!is_dir($folder)) {
    mkdir($folder, 0755, true);
}


// ========================================
// 4. UPLOAD FOTO PROFIL
// ========================================

if (
    isset($_FILES['photo']) &&
    $_FILES['photo']['error'] != UPLOAD_ERR_NO_FILE
) {

    // Memeriksa proses upload
    if ($_FILES['photo']['error'] != UPLOAD_ERR_OK) {

        setFlash('error', 'Foto gagal diunggah.');

        redirect('/profil/index.php');
    }

    // Memeriksa ukuran foto
    if ($_FILES['photo']['size'] > 2000000) {

        setFlash('error', 'Ukuran foto maksimal 2 MB.');

        redirect('/profil/index.php');
    }

    // Memeriksa jenis file
    $tmp = $_FILES['photo']['tmp_name'];

    $mime = mime_content_type($tmp);

    $tipeFoto = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp'
    ];

    if (!isset($tipeFoto[$mime]) || !getimagesize($tmp)) {

        setFlash('error', 'Format foto tidak valid.');

        redirect('/profil/index.php');
    }

    // Membuat nama foto baru
    $ekstensi = $tipeFoto[$mime];

    $foto = uniqid('profil_') . '.' . $ekstensi;

    // Menyimpan foto
    if (!move_uploaded_file($tmp, $folder . $foto)) {

        setFlash('error', 'Foto gagal disimpan.');

        redirect('/profil/index.php');
    }
}


// ========================================
// 5. UPDATE DATA PROFIL
// ========================================

$stmt = $conn->prepare(
    "UPDATE users
     SET username = ?, photo = ?
     WHERE id = ?"
);

$stmt->bind_param("ssi", $username, $foto, $userId);

try {

    $stmt->execute();
} catch (mysqli_sql_exception $e) {

    // Hapus foto baru jika update gagal
    if ($foto != $fotoLama && !empty($foto)) {

        if (file_exists($folder . $foto)) {

            unlink($folder . $foto);
        }
    }

    setFlash('error', 'Profil gagal diperbarui.');

    redirect('/profil/index.php');
}


// ========================================
// 6. MENGHAPUS FOTO LAMA
// ========================================

if ($foto != $fotoLama && !empty($fotoLama)) {

    $lokasiFotoLama = $folder . basename($fotoLama);

    if (file_exists($lokasiFotoLama)) {

        unlink($lokasiFotoLama);
    }
}


// ========================================
// 7. MEMPERBARUI SESSION
// ========================================

$_SESSION['username'] = $username;

setFlash('success', 'Profil berhasil diperbarui.');

redirect('/profil/index.php');

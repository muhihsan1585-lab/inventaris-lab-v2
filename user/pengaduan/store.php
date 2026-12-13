<?php

// Autentikasi dan koneksi database
require_once '../../includes/auth.php';
requireRole('user');

require_once '../../config/koneksi.php';

// Memeriksa token keamanan
verifyCsrf();

// Mengambil data pengaduan
$userId = (int) $_SESSION['user_id'];
$itemId = (int) ($_POST['item_id'] ?? 0);
$pengaduan = trim($_POST['complaint_text'] ?? '');


// ========================================
// 1. VALIDASI INPUT
// ========================================

// Memeriksa apakah data sudah diisi
if ($itemId <= 0 || empty($pengaduan)) {

    setFlash('error', 'Seluruh data pengaduan wajib diisi.');

    redirect('/user/pengaduan/create.php?item_id=' . $itemId);
}

// Memeriksa panjang isi pengaduan
if (mb_strlen($pengaduan) < 10 || mb_strlen($pengaduan) > 1000) {

    setFlash(
        'error',
        'Isi pengaduan harus terdiri dari 10 sampai 1000 karakter.'
    );

    redirect('/user/pengaduan/create.php?item_id=' . $itemId);
}


// ========================================
// 2. MEMERIKSA DATA BARANG
// ========================================

$stmt = $conn->prepare(
    "SELECT id FROM items WHERE id = ?"
);

$stmt->bind_param("i", $itemId);
$stmt->execute();

// Jika barang tidak ditemukan
if ($stmt->get_result()->num_rows == 0) {

    setFlash('error', 'Barang tidak ditemukan.');

    redirect('/user/pengaduan/create.php');
}


// ========================================
// 3. MENYIMPAN PENGADUAN
// ========================================

$status = 'Menunggu';

$stmt = $conn->prepare(
    "INSERT INTO complaints
    (user_id, item_id, complaint_text, status)
    VALUES (?, ?, ?, ?)"
);

$stmt->bind_param(
    "iiss",
    $userId,
    $itemId,
    $pengaduan,
    $status
);

try {

    $stmt->execute();

    setFlash('success', 'Pengaduan berhasil dikirim kepada admin.');
} catch (mysqli_sql_exception $e) {

    setFlash('error', 'Pengaduan gagal dikirim.');

    redirect('/user/pengaduan/create.php?item_id=' . $itemId);
}

// Kembali ke halaman inventaris
redirect('/user/pengaduan/index.php');

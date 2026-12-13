<?php

// Autentikasi dan koneksi database
require_once '../../includes/auth.php';
requireRole('admin');

require_once '../../config/koneksi.php';

// Memeriksa token keamanan
verifyCsrf();

// Mengambil data dari form
$id = (int) ($_POST['id'] ?? 0);
$status = $_POST['status'] ?? '';


// ========================================
// 1. VALIDASI DATA
// ========================================

// Memeriksa ID pengaduan
if ($id <= 0) {

    setFlash('error', 'ID pengaduan tidak valid.');

    redirect('/admin/pengaduan/index.php');
}

// Memeriksa pilihan status
if (!in_array($status, ['Menunggu', 'Diproses', 'Selesai'], true)) {

    setFlash('error', 'Status pengaduan tidak valid.');

    redirect('/admin/pengaduan/detail.php?id=' . $id);
}


// ========================================
// 2. MEMERIKSA DATA PENGADUAN
// ========================================

$stmt = $conn->prepare(
    "SELECT id, status FROM complaints WHERE id = ?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$pengaduan = $stmt->get_result()->fetch_assoc();

// Jika pengaduan tidak ditemukan
if (!$pengaduan) {

    setFlash('error', 'Pengaduan tidak ditemukan.');

    redirect('/admin/pengaduan/index.php');
}

// Jika status tidak berubah
if ($pengaduan['status'] == $status) {

    setFlash('success', 'Tidak ada perubahan status pengaduan.');

    redirect('/admin/pengaduan/detail.php?id=' . $id);
}


// ========================================
// 3. UPDATE STATUS PENGADUAN
// ========================================

$stmt = $conn->prepare(
    "UPDATE complaints SET status = ? WHERE id = ?"
);

$stmt->bind_param("si", $status, $id);

try {

    $stmt->execute();

    setFlash('success', 'Status pengaduan berhasil diperbarui.');
} catch (mysqli_sql_exception $e) {

    setFlash('error', 'Status pengaduan gagal diperbarui.');
}

// Kembali ke halaman detail
redirect('/admin/pengaduan/detail.php?id=' . $id);

<?php

// Autentikasi dan koneksi database
require_once '../../includes/auth.php';
requireRole('admin');

require_once '../../config/koneksi.php';

// Memeriksa token keamanan
verifyCsrf();


// ========================================
// 1. MENGAMBIL DATA DARI FORM
// ========================================

$id = (int) ($_POST['id'] ?? 0);
$nama = trim($_POST['item_name'] ?? '');
$serial = trim($_POST['serial_number'] ?? '');
$kategori = (int) ($_POST['category_id'] ?? 0);
$kondisi = $_POST['condition_status'] ?? '';


// ========================================
// 2. MENGAMBIL DATA BARANG LAMA
// ========================================

$stmt = $conn->prepare(
    "SELECT * FROM items WHERE id = ?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$barang = $stmt->get_result()->fetch_assoc();

if (!$barang) {

    setFlash('error', 'Barang tidak ditemukan.');

    redirect('/admin/barang/index.php');
}

// Menyimpan nama foto lama
$fotoLama = $barang['item_photo'];
$foto = $fotoLama;


// ========================================
// 3. VALIDASI INPUT
// ========================================

if ($nama == '' || $kategori <= 0 || $kondisi == '') {

    setFlash('error', 'Data barang wajib dilengkapi.');

    redirect('/admin/barang/edit.php?id=' . $id);
}

if (strlen($nama) > 255 || strlen($serial) > 150) {

    setFlash('error', 'Nama barang atau nomor seri terlalu panjang.');

    redirect('/admin/barang/edit.php?id=' . $id);
}

// Memeriksa kondisi barang
if (!in_array($kondisi, ['Baik', 'Rusak Ringan', 'Rusak Berat'])) {

    setFlash('error', 'Kondisi barang tidak valid.');

    redirect('/admin/barang/edit.php?id=' . $id);
}

// Memeriksa kategori
$stmt = $conn->prepare(
    "SELECT id FROM categories WHERE id = ?"
);

$stmt->bind_param("i", $kategori);
$stmt->execute();

if ($stmt->get_result()->num_rows == 0) {

    setFlash('error', 'Kategori tidak ditemukan.');

    redirect('/admin/barang/edit.php?id=' . $id);
}


// ========================================
// 4. MEMERIKSA NOMOR SERI
// ========================================

if ($serial != '') {

    // Mengecek nomor seri selain barang yang sedang diedit
    $stmt = $conn->prepare(
        "SELECT id FROM items
         WHERE serial_number = ? AND id != ?"
    );

    $stmt->bind_param("si", $serial, $id);
    $stmt->execute();

    if ($stmt->get_result()->num_rows > 0) {

        setFlash('error', 'Nomor seri sudah digunakan.');

        redirect('/admin/barang/edit.php?id=' . $id);
    }
} else {

    $serial = null;
}


// ========================================
// 5. PROSES GANTI FOTO
// ========================================

$folder = __DIR__ . '/../../assets/uploads/barang/';

if (
    isset($_FILES['item_photo']) &&
    $_FILES['item_photo']['error'] != UPLOAD_ERR_NO_FILE
) {

    // Memeriksa proses upload
    if ($_FILES['item_photo']['error'] != UPLOAD_ERR_OK) {

        setFlash('error', 'Foto gagal diunggah.');

        redirect('/admin/barang/edit.php?id=' . $id);
    }

    $tmp = $_FILES['item_photo']['tmp_name'];
    $ukuran = $_FILES['item_photo']['size'];

    // Validasi ukuran foto
    if ($ukuran > 2000000) {

        setFlash('error', 'Ukuran foto maksimal 2 MB.');

        redirect('/admin/barang/edit.php?id=' . $id);
    }

    // Memeriksa format foto
    $tipe = mime_content_type($tmp);

    if ($tipe == 'image/jpeg') {

        $ekstensi = 'jpg';
    } elseif ($tipe == 'image/png') {

        $ekstensi = 'png';
    } elseif ($tipe == 'image/webp') {

        $ekstensi = 'webp';
    } else {

        setFlash('error', 'Format foto tidak didukung.');

        redirect('/admin/barang/edit.php?id=' . $id);
    }

    // Memastikan file merupakan gambar
    if (!getimagesize($tmp)) {

        setFlash('error', 'File bukan gambar yang valid.');

        redirect('/admin/barang/edit.php?id=' . $id);
    }

    // Membuat nama foto baru
    $foto = uniqid('barang_') . '.' . $ekstensi;

    // Menyimpan foto baru
    if (!move_uploaded_file($tmp, $folder . $foto)) {

        setFlash('error', 'Foto gagal disimpan.');

        redirect('/admin/barang/edit.php?id=' . $id);
    }
}


// ========================================
// 6. UPDATE DATA BARANG
// ========================================

$stmt = $conn->prepare(
    "UPDATE items SET
        item_name = ?,
        serial_number = ?,
        category_id = ?,
        condition_status = ?,
        item_photo = ?
     WHERE id = ?"
);

$stmt->bind_param(
    "ssissi",
    $nama,
    $serial,
    $kategori,
    $kondisi,
    $foto,
    $id
);

try {

    $stmt->execute();
} catch (mysqli_sql_exception $e) {

    // Hapus foto baru jika update gagal
    if ($foto != $fotoLama && !empty($foto)) {

        if (is_file($folder . $foto)) {

            unlink($folder . $foto);
        }
    }

    setFlash('error', 'Barang gagal diperbarui.');

    redirect('/admin/barang/edit.php?id=' . $id);
}

// Hapus foto lama setelah update berhasil
if ($foto != $fotoLama && !empty($fotoLama)) {

    if (is_file($folder . basename($fotoLama))) {

        unlink($folder . basename($fotoLama));
    }
}

// Notifikasi berhasil
setFlash('success', 'Barang berhasil diperbarui.');

redirect('/admin/barang/index.php');

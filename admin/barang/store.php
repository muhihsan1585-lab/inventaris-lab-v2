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

$nama = trim($_POST['item_name'] ?? '');
$serial = trim($_POST['serial_number'] ?? '');
$kategori = (int) ($_POST['category_id'] ?? 0);
$kondisi = $_POST['condition_status'] ?? '';

$foto = null;


// ========================================
// 2. VALIDASI INPUT
// ========================================

if ($nama == '' || $kategori <= 0 || $kondisi == '') {

    setFlash('error', 'Data barang wajib dilengkapi.');

    redirect('/admin/barang/create.php');
}

if (strlen($nama) > 255 || strlen($serial) > 150) {

    setFlash('error', 'Nama barang atau nomor seri terlalu panjang.');

    redirect('/admin/barang/create.php');
}

// Memeriksa kondisi barang
if (!in_array($kondisi, ['Baik', 'Rusak Ringan', 'Rusak Berat'])) {

    setFlash('error', 'Kondisi barang tidak valid.');

    redirect('/admin/barang/create.php');
}

// Memeriksa apakah kategori tersedia
$stmt = $conn->prepare(
    "SELECT id FROM categories WHERE id = ?"
);

$stmt->bind_param("i", $kategori);
$stmt->execute();

if ($stmt->get_result()->num_rows == 0) {

    setFlash('error', 'Kategori tidak ditemukan.');

    redirect('/admin/barang/create.php');
}


// ========================================
// 3. MEMERIKSA NOMOR SERI
// ========================================

if ($serial != '') {

    $stmt = $conn->prepare(
        "SELECT id FROM items WHERE serial_number = ?"
    );

    $stmt->bind_param("s", $serial);
    $stmt->execute();

    $cek = $stmt->get_result();

    if ($cek->num_rows > 0) {

        setFlash('error', 'Nomor seri sudah digunakan.');

        redirect('/admin/barang/create.php');
    }
} else {

    // Jika nomor seri kosong, simpan sebagai NULL
    $serial = null;
}


// ========================================
// 4. PROSES UPLOAD FOTO
// ========================================

if (
    isset($_FILES['item_photo']) &&
    $_FILES['item_photo']['error'] != UPLOAD_ERR_NO_FILE
) {

    // Memeriksa apakah upload berhasil
    if ($_FILES['item_photo']['error'] != UPLOAD_ERR_OK) {

        setFlash('error', 'Foto gagal diunggah.');

        redirect('/admin/barang/create.php');
    }

    $tmp = $_FILES['item_photo']['tmp_name'];
    $ukuran = $_FILES['item_photo']['size'];

    // Memeriksa ukuran foto maksimal 2 MB
    if ($ukuran > 2000000) {

        setFlash('error', 'Ukuran foto maksimal 2 MB.');

        redirect('/admin/barang/create.php');
    }

    // Memeriksa tipe file berdasarkan isi gambar
    $tipe = mime_content_type($tmp);

    if ($tipe == 'image/jpeg') {

        $ekstensi = 'jpg';
    } elseif ($tipe == 'image/png') {

        $ekstensi = 'png';
    } elseif ($tipe == 'image/webp') {

        $ekstensi = 'webp';
    } else {

        setFlash('error', 'Format foto tidak didukung.');

        redirect('/admin/barang/create.php');
    }

    // Memastikan file merupakan gambar
    if (!getimagesize($tmp)) {

        setFlash('error', 'File bukan gambar yang valid.');

        redirect('/admin/barang/create.php');
    }

    // Membuat nama foto yang unik
    $foto = uniqid('barang_') . '.' . $ekstensi;

    // Lokasi penyimpanan foto
    $folder = __DIR__ . '/../../assets/uploads/barang/';

    // Memindahkan foto ke folder upload
    if (!move_uploaded_file($tmp, $folder . $foto)) {

        setFlash('error', 'Foto gagal disimpan.');

        redirect('/admin/barang/create.php');
    }
}


// ========================================
// 5. MENYIMPAN DATA KE DATABASE
// ========================================

$stmt = $conn->prepare(
    "INSERT INTO items
    (item_name, serial_number, category_id,
     condition_status, item_photo)
    VALUES (?, ?, ?, ?, ?)"
);

$stmt->bind_param(
    "ssiss",
    $nama,
    $serial,
    $kategori,
    $kondisi,
    $foto
);

try {

    $stmt->execute();

    setFlash('success', 'Barang berhasil ditambahkan.');

    redirect('/admin/barang/index.php');
} catch (mysqli_sql_exception $e) {

    // Menghapus foto jika data gagal disimpan
    if ($foto != null) {

        unlink($folder . $foto);
    }

    setFlash('error', 'Barang gagal ditambahkan.');

    redirect('/admin/barang/create.php');
}

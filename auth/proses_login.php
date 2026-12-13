<?php

// Memulai session
session_start();

// Menghubungkan program dengan database
require_once '../config/koneksi.php';

// Memastikan halaman hanya menerima request POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

// Mengambil data dari formulir login
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

// Validasi jika username atau password kosong
if (empty($username) || $password === '') {

    $_SESSION['error'] = 'Username dan password wajib diisi.';

    header('Location: login.php');
    exit;
}

// Membuat query untuk mencari username
$sql = "SELECT id, username, password, role
        FROM users
        WHERE username = ?
        LIMIT 1";

// Menyiapkan query menggunakan prepared statement
$stmt = $conn->prepare($sql);

// Memasukkan username ke parameter query
$stmt->bind_param('s', $username);

// Menjalankan query
$stmt->execute();

// Mengambil hasil query
$result = $stmt->get_result();

// Mengubah hasil query menjadi array asosiatif
$user = $result->fetch_assoc();

// Mengecek apakah akun ditemukan dan password sesuai
if ($user && password_verify($password, $user['password'])) {

    // Membuat ID session baru untuk meningkatkan keamanan
    session_regenerate_id(true);

    // Menyimpan informasi pengguna ke dalam session
    $_SESSION['login'] = true;
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role'] = $user['role'];

    // Mengarahkan pengguna berdasarkan role
    if ($user['role'] === 'admin') {

        header('Location: ../admin/dashboard.php');
    } else {

        header('Location: ../user/dashboard.php');
    }

    exit;
} else {

    // Menampilkan pesan jika login gagal
    $_SESSION['error'] = 'Username atau password salah.';

    header('Location: login.php');
    exit;
}

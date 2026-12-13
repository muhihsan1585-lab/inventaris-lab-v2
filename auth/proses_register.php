<?php

// Memulai session
session_start();

// Menghubungkan ke database
require_once '../config/koneksi.php';

// Memastikan request menggunakan metode POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register.php');
    exit;
}

// Memeriksa token keamanan formulir
$token = $_POST['csrf_token'] ?? '';

if (
    empty($_SESSION['register_token']) ||
    !hash_equals($_SESSION['register_token'], $token)
) {
    $_SESSION['error'] = 'Permintaan tidak valid.';
    header('Location: register.php');
    exit;
}

// Mengambil data dari formulir register
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';

// Fungsi untuk menampilkan kesalahan registrasi
function registerError($message)
{

    $_SESSION['error'] = $message;

    header('Location: register.php');
    exit;
}

// Validasi semua input wajib diisi
if (
    empty($username) ||
    $password === '' ||
    $confirm_password === ''
) {
    registerError('Semua kolom wajib diisi.');
}

// Validasi format username
if (!preg_match('/^[a-zA-Z0-9_]{4,30}$/', $username)) {

    registerError(
        'Username harus 4-30 karakter, berupa huruf, angka, atau underscore.'
    );
}

// Validasi panjang password
if (strlen($password) < 8) {

    registerError('Password minimal 8 karakter.');
}

// Membatasi panjang password dalam byte
if (strlen($password) > 72) {

    registerError('Password terlalu panjang.');
}

// Mengecek apakah konfirmasi password sesuai
if ($password !== $confirm_password) {

    registerError('Konfirmasi password tidak sesuai.');
}

// Mengecek apakah username sudah terdaftar
$stmt = $conn->prepare(
    "SELECT id FROM users WHERE username = ?"
);

$stmt->bind_param('s', $username);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows > 0) {

    registerError('Username sudah digunakan.');
}

$stmt->close();

// Mengubah password menjadi hash
$hashed_password = password_hash(
    $password,
    PASSWORD_DEFAULT
);

// Menentukan role secara otomatis
$role = 'user';

// Menyiapkan query untuk menyimpan akun
$stmt = $conn->prepare(
    "INSERT INTO users (username, password, role)
     VALUES (?, ?, ?)"
);

// Memasukkan data ke dalam query
$stmt->bind_param(
    'sss',
    $username,
    $hashed_password,
    $role
);

// Menjalankan query penyimpanan
try {

    $stmt->execute();

    // Menghapus token setelah registrasi berhasil
    unset($_SESSION['register_token']);

    // Menampilkan notifikasi keberhasilan
    $_SESSION['success'] = 'Registrasi berhasil. Silakan login.';

    header('Location: login.php');
    exit;
} catch (mysqli_sql_exception $e) {

    // Menangani username duplikat
    if ($e->getCode() === 1062) {
        registerError('Username sudah digunakan.');
    }

    // Menyimpan detail error pada log server
    error_log($e->getMessage());

    registerError('Registrasi gagal. Silakan coba kembali.');
}

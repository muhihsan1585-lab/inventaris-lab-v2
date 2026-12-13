<?php

// Memulai session jika belum aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Alamat utama project
define('BASE_URL', '/Inventaris_lab_v2');


// ========================================
// 1. AUTENTIKASI PENGGUNA
// ========================================

// Fungsi untuk memastikan pengguna sudah login
function requireLogin()
{
    // Memeriksa session login
    if (empty($_SESSION['login']) || empty($_SESSION['user_id'])) {
        header('Location: ' . BASE_URL . '/auth/login.php');
        exit;
    }

    // Menghubungkan database
    global $conn;
    require_once __DIR__ . '/../config/koneksi.php';

    // Mengambil ID pengguna yang sedang login
    $userId = (int) $_SESSION['user_id'];

    // Mengambil informasi akun terbaru
    $stmt = $conn->prepare(
        "SELECT username, role, photo FROM users WHERE id = ?"
    );

    $stmt->bind_param("i", $userId);
    $stmt->execute();

    $user = $stmt->get_result()->fetch_assoc();

    // Jika akun sudah tidak tersedia
    if (!$user) {

        $_SESSION = [];
        session_destroy();

        header('Location: ' . BASE_URL . '/auth/login.php');
        exit;
    }

    // Memperbarui informasi session
    $_SESSION['username'] = $user['username'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['photo'] = $user['photo'];
}


// Fungsi untuk membatasi akses berdasarkan role
function requireRole($role)
{
    // Pastikan pengguna sudah login
    requireLogin();

    // Periksa apakah role pengguna sesuai
    if (($_SESSION['role'] ?? '') !== $role) {

        header('Location: ' . BASE_URL . '/index.php');
        exit;
    }
}


// ========================================
// 2. KEAMANAN OUTPUT HTML
// ========================================

// Mengamankan output HTML
function e($value)
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}


// ========================================
// 3. TOKEN KEAMANAN LOGOUT
// ========================================

// Membuat token keamanan logout
if (empty($_SESSION['logout_token'])) {

    $_SESSION['logout_token'] = bin2hex(random_bytes(32));
}


// ========================================
// 4. TOKEN KEAMANAN FORMULIR (CSRF)
// ========================================

// Membuat token keamanan formulir
function csrfToken()
{
    if (empty($_SESSION['csrf_token'])) {

        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}


// Memeriksa apakah request formulir valid
function verifyCsrf()
{
    $token = $_POST['csrf_token'] ?? '';

    if (
        $_SERVER['REQUEST_METHOD'] !== 'POST' ||
        !is_string($token) ||
        empty($_SESSION['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $token)
    ) {

        http_response_code(403);
        exit('Permintaan tidak valid.');
    }
}


// ========================================
// 5. FLASH MESSAGE / NOTIFIKASI
// ========================================

// Menyimpan pesan notifikasi ke session
function setFlash($type, $message)
{
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}


// Mengambil pesan dan menghapusnya dari session
function getFlash()
{
    $flash = $_SESSION['flash'] ?? null;

    unset($_SESSION['flash']);

    return $flash;
}


// ========================================
// 6. REDIRECT HALAMAN
// ========================================

// Mengarahkan pengguna ke halaman tertentu
function redirect($path)
{
    header('Location: ' . BASE_URL . $path);
    exit;
}

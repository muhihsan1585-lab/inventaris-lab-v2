<?php

// Memulai session
session_start();

// Memastikan logout dilakukan melalui metode POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

// Memeriksa token keamanan logout
$token = $_POST['csrf_token'] ?? '';

if (
    empty($_SESSION['logout_token']) ||
    !hash_equals($_SESSION['logout_token'], $token)
) {
    http_response_code(403);
    exit('Permintaan tidak valid.');
}

// Menghapus seluruh data session
$_SESSION = [];

// Menghapus cookie session dari browser
if (ini_get('session.use_cookies')) {

    $params = session_get_cookie_params();

    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

// Menghancurkan session pengguna
session_destroy();

// Mengarahkan kembali ke halaman login
header('Location: login.php');
exit;

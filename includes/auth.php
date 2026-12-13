<?php

// Memulai session jika belum aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Alamat utama project
define('BASE_URL', '/Inventaris_lab_v2');

// Fungsi untuk memastikan pengguna sudah login
function requireLogin()
{
    if (empty($_SESSION['login'])) {
        header('Location: ' . BASE_URL . '/auth/login.php');
        exit;
    }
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

// Fungsi untuk mengamankan output HTML
function e($value)
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}

// Membuat token keamanan logout
if (empty($_SESSION['logout_token'])) {
    $_SESSION['logout_token'] = bin2hex(random_bytes(32));
}

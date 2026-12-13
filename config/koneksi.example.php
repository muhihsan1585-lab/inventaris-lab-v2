<?php

// Contoh konfigurasi koneksi database
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'inventaris_lab_v2';

// Mengaktifkan pelaporan error MySQL
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {

    // Membuat koneksi database
    $conn = new mysqli(
        $host,
        $username,
        $password,
        $database
    );

    // Mengatur karakter database
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {

    // Menyimpan informasi error
    error_log($e->getMessage());

    exit('Koneksi database gagal.');
}

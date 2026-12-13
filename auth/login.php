<?php

// Memulai session untuk menyimpan informasi pengguna
session_start();

// Mengecek apakah pengguna sudah login
if (!empty($_SESSION['login'])) {
    header('Location: ../index.php');
    exit;
}

// Mengambil pesan notifikasi dari session
$error = $_SESSION['error'] ?? '';
$success = $_SESSION['success'] ?? '';

// Menghapus pesan agar tidak muncul berulang kali
unset($_SESSION['error'], $_SESSION['success']);

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Login | Inventaris Lab</title>

    <!-- Menghubungkan file CSS -->
    <link rel="stylesheet" href="../assets/css/auth.css">
</head>

<body>

    <div class="auth-container">

        <!-- Bagian identitas website -->
        <div class="auth-banner">
            <div class="brand">LAB SYSTEM.</div>

            <div class="banner-content">
                <span class="tag">INVENTORY MANAGEMENT</span>

                <h1>Manage your laboratory better.</h1>

                <p>
                    Kelola inventaris, pantau kondisi barang,
                    dan laporkan kerusakan dalam satu sistem.
                </p>
            </div>

            <small>Laboratory Inventory System © 2026</small>
        </div>

        <!-- Bagian formulir login -->
        <div class="auth-content">

            <div class="auth-form">

                <span class="eyebrow">SELAMAT DATANG</span>

                <h2>Masuk ke akun</h2>

                <p class="subtitle">
                    Masukkan username dan password Anda.
                </p>

                <!-- Menampilkan pesan kesalahan -->
                <?php if ($error): ?>
                    <div class="alert alert-error">
                        <?= htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <!-- Menampilkan pesan keberhasilan -->
                <?php if ($success): ?>
                    <div class="alert alert-success">
                        <?= htmlspecialchars($success); ?>
                    </div>
                <?php endif; ?>

                <!-- Data dikirim ke proses_login.php -->
                <form action="proses_login.php" method="POST">

                    <div class="form-group">
                        <label for="username">Username</label>

                        <input
                            type="text"
                            id="username"
                            name="username"
                            placeholder="Masukkan username"
                            autocomplete="username"
                            required>
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>

                        <div class="password-wrapper">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Masukkan password"
                                autocomplete="current-password"
                                required>

                            <button
                                type="button"
                                class="toggle-password"
                                onclick="togglePassword()">
                                Lihat
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn-primary">
                        Masuk
                    </button>

                </form>

                <p class="auth-link">
                    Belum memiliki akun?
                    <a href="register.php">Daftar sekarang</a>
                </p>

            </div>

        </div>

    </div>

    <script>
        // Fungsi untuk menampilkan dan menyembunyikan password
        function togglePassword() {

            const password = document.getElementById('password');
            const button = document.querySelector('.toggle-password');

            if (password.type === 'password') {
                password.type = 'text';
                button.textContent = 'Tutup';
            } else {
                password.type = 'password';
                button.textContent = 'Lihat';
            }
        }
    </script>

</body>

</html>
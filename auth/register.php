<?php

// Memulai session
session_start();

// Jika sudah login, arahkan ke halaman utama
if (!empty($_SESSION['login'])) {
    header('Location: ../index.php');
    exit;
}

// Membuat token untuk melindungi formulir registrasi
if (empty($_SESSION['register_token'])) {
    $_SESSION['register_token'] = bin2hex(random_bytes(32));
}

// Mengambil pesan kesalahan
$error = $_SESSION['error'] ?? '';

// Menghapus pesan dari session
unset($_SESSION['error']);

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Register | Inventaris Lab</title>

    <link rel="stylesheet" href="../assets/css/auth.css">
</head>

<body>

    <div class="auth-container">

        <!-- Bagian banner -->
        <div class="auth-banner">

            <div class="brand">LAB SYSTEM.</div>

            <div class="banner-content">

                <span class="tag">INVENTORY MANAGEMENT</span>

                <h1>Everything in one place.</h1>

                <p>
                    Bergabung untuk melihat inventaris
                    dan melaporkan kondisi barang laboratorium.
                </p>

            </div>

            <small>Laboratory Inventory System © 2026</small>

        </div>

        <!-- Bagian formulir register -->
        <div class="auth-content">

            <div class="auth-form">

                <span class="eyebrow">BUAT AKUN BARU</span>

                <h2>Daftar akun</h2>

                <p class="subtitle">
                    Lengkapi informasi akun Anda.
                </p>

                <!-- Menampilkan pesan kesalahan -->
                <?php if ($error): ?>
                    <div class="alert alert-error">
                        <?= htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <form action="proses_register.php" method="POST">

                    <!-- Token keamanan formulir -->
                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= htmlspecialchars($_SESSION['register_token']); ?>">

                    <div class="form-group">

                        <label for="username">Username</label>

                        <input
                            type="text"
                            id="username"
                            name="username"
                            placeholder="Buat username"
                            minlength="4"
                            maxlength="30"
                            autocomplete="username"
                            required>

                    </div>

                    <div class="form-group">

                        <label for="password">Password</label>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Minimal 8 karakter"
                            minlength="8"
                            autocomplete="new-password"
                            required>

                    </div>

                    <div class="form-group">

                        <label for="confirm_password">
                            Konfirmasi password
                        </label>

                        <input
                            type="password"
                            id="confirm_password"
                            name="confirm_password"
                            placeholder="Ulangi password"
                            autocomplete="new-password"
                            required>

                    </div>

                    <button type="submit" class="btn-primary">
                        Daftar
                    </button>

                </form>

                <p class="auth-link">
                    Sudah memiliki akun?
                    <a href="login.php">Masuk sekarang</a>
                </p>

            </div>

        </div>

    </div>

</body>

</html>
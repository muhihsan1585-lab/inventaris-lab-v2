<?php

// Judul default apabila belum ditentukan
$pageTitle = $pageTitle ?? 'Dashboard';

// Mengambil informasi pengguna dari session
$username = $_SESSION['username'] ?? 'Pengguna';
$role = $_SESSION['role'] ?? 'user';

// Mengambil huruf pertama username untuk avatar
$initial = strtoupper(substr($username, 0, 1));

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title><?= e($pageTitle); ?> | Lab System</title>

    <!-- CSS utama dashboard -->
    <link rel="stylesheet"
        href="<?= BASE_URL; ?>/assets/css/dashboard.css">

    <!-- Library icon Lucide -->
    <script src="https://unpkg.com/lucide@0.468.0/dist/umd/lucide.min.js"></script>

</head>

<body>

    <div class="app-layout">

        <!-- Memanggil komponen sidebar -->
        <?php require __DIR__ . '/sidebar.php'; ?>

        <!-- Konten utama website -->
        <main class="main-content" id="mainContent">

            <!-- Navbar bagian atas -->
            <header class="navbar">

                <div class="navbar-left">

                    <!-- Tombol membuka dan menutup sidebar -->
                    <button
                        type="button"
                        class="menu-toggle"
                        id="menuToggle"
                        aria-label="Buka atau tutup sidebar"
                        aria-controls="sidebar"
                        aria-expanded="true">

                        <i data-lucide="menu"></i>

                    </button>

                    <!-- Judul halaman -->
                    <span class="navbar-title">
                        <?= e($pageTitle); ?>
                    </span>

                </div>

                <!-- Informasi akun pengguna -->
                <div class="navbar-profile">

                    <div class="avatar">
                        <?= e($initial); ?>
                    </div>

                    <div class="profile-info">

                        <strong><?= e($username); ?></strong>

                        <small>
                            <?= $role === 'admin'
                                ? 'Administrator'
                                : 'Pengguna'; ?>
                        </small>

                    </div>

                </div>

            </header>

            <!-- Awal konten halaman -->
            <div class="page-content">
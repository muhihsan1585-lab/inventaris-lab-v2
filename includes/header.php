<?php

// Judul default apabila belum ditentukan
$pageTitle = $pageTitle ?? 'Dashboard';

// Mengambil informasi pengguna dari session
$username = $_SESSION['username'] ?? 'Pengguna';
$role = $_SESSION['role'] ?? 'user';
$photo = $_SESSION['photo'] ?? '';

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

    <!-- Library Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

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

                    <!-- Foto profil navbar -->
                    <a href="<?= BASE_URL; ?>/profil/index.php"
                        class="navbar-profile-photo"
                        title="Profil Saya"
                        aria-label="Profil Saya">

                        <?php if (!empty($photo)): ?>

                            <img
                                src="<?= BASE_URL; ?>/assets/uploads/profil/<?= e(basename($photo)); ?>"
                                alt="Foto profil">

                        <?php else: ?>

                            <?= e($initial); ?>

                        <?php endif; ?>

                    </a>

                    <!-- Username dan role -->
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
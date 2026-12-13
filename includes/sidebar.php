<?php

// Menentukan menu berdasarkan role pengguna
if ($_SESSION['role'] == 'admin') {

    $menus = [

        [
            'key' => 'dashboard',
            'label' => 'Dashboard',
            'icon' => 'layout-dashboard',
            'url' => '/admin/dashboard.php',
            'ready' => true
        ],

        [
            'key' => 'barang',
            'label' => 'Data Inventaris',
            'icon' => 'package',
            'url' => '/admin/barang/index.php',
            'ready' => true
        ],

        [
            'key' => 'kategori',
            'label' => 'Kategori Barang',
            'icon' => 'layers',
            'url' => '/admin/kategori/index.php',
            'ready' => true
        ],

        [
            'key' => 'pengguna',
            'label' => 'Data Pengguna',
            'icon' => 'users',
            'url' => '/admin/pengguna/index.php',
            'ready' => true
        ],

        [
            'key' => 'pengaduan',
            'label' => 'Data Pengaduan',
            'icon' => 'message-square',
            'url' => '/admin/pengaduan/index.php',
            'ready' => true
        ],

        [
            'key' => 'profil',
            'label' => 'Profil Saya',
            'icon' => 'user-round',
            'url' => '/profil/index.php',
            'ready' => true
        ]

    ];
} else {

    $menus = [

        [
            'key' => 'dashboard',
            'label' => 'Dashboard',
            'icon' => 'layout-dashboard',
            'url' => '/user/dashboard.php',
            'ready' => true
        ],

        [
            'key' => 'barang',
            'label' => 'Inventaris Barang',
            'icon' => 'package',
            'url' => '/user/barang/index.php',
            'ready' => true
        ],

        [
            'key' => 'pengaduan',
            'label' => 'Pengaduan Saya',
            'icon' => 'message-square',
            'url' => '/user/pengaduan/index.php',
            'ready' => true
        ],

        [
            'key' => 'profil',
            'label' => 'Profil Saya',
            'icon' => 'user-round',
            'url' => '/profil/index.php',
            'ready' => true
        ]

    ];
}

?>

<!-- Overlay sidebar untuk tampilan mobile -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<aside class="sidebar" id="sidebar">

    <!-- Logo dan identitas sistem -->
    <div class="sidebar-brand">

        <div class="brand-icon">
            <i data-lucide="boxes"></i>
        </div>

        <div class="brand-text">
            <h2>LAB SYSTEM.</h2>
            <small>Inventory Management</small>
        </div>

    </div>

    <!-- Menu navigasi -->
    <nav class="sidebar-nav">

        <p class="menu-label">MENU UTAMA</p>

        <!-- Menampilkan seluruh menu menggunakan foreach -->
        <?php foreach ($menus as $menu): ?>

            <?php if ($menu['ready']): ?>

                <a href="<?= BASE_URL . $menu['url']; ?>"
                    class="nav-link <?= $activeMenu === $menu['key']
                                        ? 'active'
                                        : ''; ?>">

                    <i data-lucide="<?= e($menu['icon']); ?>"></i>

                    <span><?= e($menu['label']); ?></span>

                </a>

            <?php else: ?>

                <!-- Menu dinonaktifkan sampai modul selesai -->
                <span class="nav-link disabled"
                    title="Modul belum tersedia"
                    aria-disabled="true">

                    <i data-lucide="<?= e($menu['icon']); ?>"></i>

                    <span><?= e($menu['label']); ?></span>

                </span>

            <?php endif; ?>

        <?php endforeach; ?>

    </nav>

    <!-- Bagian bawah sidebar -->
    <div class="sidebar-footer">

        <!-- Logout menggunakan metode POST -->
        <form action="<?= BASE_URL; ?>/auth/logout.php"
            method="POST">

            <!-- Token keamanan logout -->
            <input type="hidden"
                name="csrf_token"
                value="<?= e($_SESSION['logout_token']); ?>">

            <button type="submit" class="logout-btn">

                <i data-lucide="log-out"></i>

                <span>Keluar</span>

            </button>

        </form>

        <small class="copyright">
            Lab System © 2026
        </small>

    </div>

</aside>
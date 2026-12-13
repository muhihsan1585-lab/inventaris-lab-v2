<?php

// Autentikasi dan koneksi database
require_once '../includes/auth.php';
requireRole('user');

require_once '../config/koneksi.php';

// Judul halaman dan menu aktif
$pageTitle = 'Dashboard User';
$activeMenu = 'dashboard';

// Mengambil ID pengguna yang sedang login
$userId = (int) $_SESSION['user_id'];


// ========================================
// STATISTIK INVENTARIS
// ========================================

// Total barang
$totalBarang = $conn->query(
    "SELECT COUNT(*) AS total FROM items"
)->fetch_assoc()['total'];

// Barang kondisi baik
$totalBaik = $conn->query(
    "SELECT COUNT(*) AS total FROM items
     WHERE condition_status = 'Baik'"
)->fetch_assoc()['total'];

// Barang kondisi rusak
$totalRusak = $conn->query(
    "SELECT COUNT(*) AS total FROM items
     WHERE condition_status IN ('Rusak Ringan', 'Rusak Berat')"
)->fetch_assoc()['total'];


// ========================================
// STATISTIK PENGADUAN SENDIRI
// ========================================

$stmt = $conn->prepare(
    "SELECT COUNT(*) AS total FROM complaints
     WHERE user_id = ?"
);

$stmt->bind_param("i", $userId);
$stmt->execute();

$totalPengaduan = $stmt->get_result()->fetch_assoc()['total'];


// ========================================
// PENGADUAN TERBARU
// ========================================

$stmt = $conn->prepare(
    "SELECT complaints.*, items.item_name
     FROM complaints
     JOIN items ON complaints.item_id = items.id
     WHERE complaints.user_id = ?
     ORDER BY complaints.id DESC
     LIMIT 5"
);

$stmt->bind_param("i", $userId);
$stmt->execute();

$pengaduanTerbaru = $stmt->get_result();

include '../includes/header.php';

?>

<!-- Judul halaman -->
<section class="page-heading">

    <div>

        <span class="page-eyebrow">OVERVIEW</span>

        <h1>Dashboard User</h1>

        <p>Ringkasan informasi inventaris laboratorium.</p>

    </div>

</section>


<!-- Banner selamat datang -->
<section class="user-welcome">

    <div>

        <span>INVENTARIS LAB V2</span>

        <h2>
            Selamat datang, <?= e($_SESSION['username']); ?>!
        </h2>

        <p>
            Lihat informasi inventaris dan laporkan
            permasalahan barang laboratorium dengan mudah.
        </p>

    </div>

    <div class="welcome-icon">

        <i data-lucide="package-check"></i>

    </div>

</section>


<!-- Statistik dashboard -->
<div class="complaint-stat-grid">

    <!-- Total barang -->
    <div class="user-stat-card">

        <div class="user-stat-icon biru">

            <i data-lucide="package"></i>

        </div>

        <p>Total Barang</p>

        <h2><?= $totalBarang; ?></h2>

    </div>

    <!-- Barang baik -->
    <div class="user-stat-card">

        <div class="user-stat-icon hijau">

            <i data-lucide="circle-check"></i>

        </div>

        <p>Barang Baik</p>

        <h2><?= $totalBaik; ?></h2>

    </div>

    <!-- Barang rusak -->
    <div class="user-stat-card">

        <div class="user-stat-icon merah">

            <i data-lucide="triangle-alert"></i>

        </div>

        <p>Barang Rusak</p>

        <h2><?= $totalRusak; ?></h2>

    </div>

    <!-- Pengaduan sendiri -->
    <div class="user-stat-card">

        <div class="user-stat-icon ungu">

            <i data-lucide="message-square"></i>

        </div>

        <p>Pengaduan Saya</p>

        <h2><?= $totalPengaduan; ?></h2>

    </div>

</div>


<!-- Akses cepat -->
<section class="panel">

    <div class="panel-header">
        <div>
            <h3>Akses Cepat</h3>
            <p>Akses fitur utama sistem inventaris.</p>
        </div>
    </div>

    <div class="quick-access-grid">

        <!-- Lihat Inventaris -->
        <a href="barang/index.php" class="quick-access-card">

            <div class="user-stat-icon biru">
                <i data-lucide="package-search"></i>
            </div>

            <div>
                <h4>Lihat Inventaris</h4>
                <p>Lihat informasi barang laboratorium.</p>
            </div>

            <i data-lucide="chevron-right"></i>

        </a>

        <!-- Buat Pengaduan -->
        <a href="pengaduan/create.php" class="quick-access-card">

            <div class="user-stat-icon hijau">
                <i data-lucide="message-square-plus"></i>
            </div>

            <div>
                <h4>Buat Pengaduan</h4>
                <p>Laporkan permasalahan barang.</p>
            </div>

            <i data-lucide="chevron-right"></i>

        </a>

        <!-- Riwayat Pengaduan -->
        <a href="pengaduan/index.php" class="quick-access-card">

            <div class="user-stat-icon ungu">
                <i data-lucide="clipboard-list"></i>
            </div>

            <div>
                <h4>Riwayat Pengaduan</h4>
                <p>Pantau status pengaduan kamu.</p>
            </div>

            <i data-lucide="chevron-right"></i>

        </a>

    </div>

</section>


<!-- Pengaduan terbaru -->
<section class="panel user-recent-panel">

    <div class="panel-header">

        <div>

            <h3>Pengaduan Terbaru Saya</h3>

            <p>Menampilkan lima pengaduan terakhir.</p>

        </div>

        <i data-lucide="history"></i>

    </div>

    <div class="table-responsive">

        <table class="data-table">

            <thead>

                <tr>

                    <th>No.</th>
                    <th>Nama Barang</th>
                    <th>Pengaduan</th>
                    <th>Tanggal</th>
                    <th>Status</th>

                </tr>

            </thead>

            <tbody>

                <?php if ($pengaduanTerbaru->num_rows > 0): ?>

                    <?php $no = 1; ?>

                    <?php while ($data = $pengaduanTerbaru->fetch_assoc()): ?>

                        <tr>

                            <td><?= $no++; ?></td>

                            <td>
                                <?= e($data['item_name']); ?>
                            </td>

                            <td>

                                <div class="complaint-text">

                                    <?= e($data['complaint_text']); ?>

                                </div>

                            </td>

                            <td>

                                <?= date(
                                    'd/m/Y',
                                    strtotime($data['created_at'])
                                ); ?>

                            </td>

                            <td>

                                <span class="complaint-status <?= e(strtolower($data['status'])); ?>">

                                    <?= e($data['status']); ?>

                                </span>

                            </td>

                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>

                        <td colspan="5">

                            <div class="empty-state">

                                <i data-lucide="message-square"></i>

                                <h4>Belum ada pengaduan</h4>

                                <p>
                                    Pengaduan yang kamu kirim
                                    akan ditampilkan di sini.
                                </p>

                            </div>

                        </td>

                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</section>

<?php include '../includes/footer.php'; ?>
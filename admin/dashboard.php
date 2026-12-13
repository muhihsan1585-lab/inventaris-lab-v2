<?php

// ========================================
// 1. AUTENTIKASI DAN KONEKSI DATABASE
// ========================================

// Memanggil file autentikasi
require_once __DIR__ . '/../includes/auth.php';

// Membatasi halaman hanya untuk admin
requireRole('admin');

// Menghubungkan ke database
require_once __DIR__ . '/../config/koneksi.php';

// Menentukan judul dan menu aktif
$pageTitle = 'Dashboard';
$activeMenu = 'dashboard';


// ========================================
// 2. MENGAMBIL DATA STATISTIK
// ========================================

// Menghitung seluruh barang inventaris
$result = $conn->query(
    "SELECT COUNT(*) AS total FROM items"
);

$totalItems = (int) $result->fetch_assoc()['total'];


// Menghitung seluruh kategori
$result = $conn->query(
    "SELECT COUNT(*) AS total FROM categories"
);

$totalCategories = (int) $result->fetch_assoc()['total'];


// Menghitung barang dengan kondisi baik
$result = $conn->query(
    "SELECT COUNT(*) AS total
     FROM items
     WHERE condition_status = 'Baik'"
);

$totalGood = (int) $result->fetch_assoc()['total'];


// Menghitung barang yang mengalami kerusakan
$result = $conn->query(
    "SELECT COUNT(*) AS total
     FROM items
     WHERE condition_status IN (
        'Rusak Ringan',
        'Rusak Berat'
     )"
);

$totalDamaged = (int) $result->fetch_assoc()['total'];


// Menghitung pengaduan yang belum selesai
$result = $conn->query(
    "SELECT COUNT(*) AS total
     FROM complaints
     WHERE status IN ('Menunggu', 'Diproses')"
);

$totalComplaints = (int) $result->fetch_assoc()['total'];


// Menghitung seluruh pengguna biasa
$result = $conn->query(
    "SELECT COUNT(*) AS total
     FROM users
     WHERE role = 'user'"
);

$totalUsers = (int) $result->fetch_assoc()['total'];


// ========================================
// 3. MENGAMBIL INVENTARIS TERBARU
// ========================================

// JOIN digunakan untuk mengambil nama kategori
// berdasarkan category_id pada tabel items

$recentItems = $conn->query(
    "SELECT
        items.id,
        items.item_name,
        items.serial_number,
        items.condition_status,
        categories.category_name
     FROM items
     LEFT JOIN categories
        ON items.category_id = categories.id
     ORDER BY items.created_at DESC, items.id DESC
     LIMIT 5"
);


// ========================================
// 4. MENYIAPKAN DATA KARTU STATISTIK
// ========================================

$statistics = [

    [
        'label' => 'Total Barang',
        'value' => $totalItems,
        'icon' => 'package',
        'color' => 'blue',
        'description' => 'Seluruh inventaris'
    ],

    [
        'label' => 'Total Kategori',
        'value' => $totalCategories,
        'icon' => 'layers',
        'color' => 'purple',
        'description' => 'Kategori terdaftar'
    ],

    [
        'label' => 'Barang Rusak',
        'value' => $totalDamaged,
        'icon' => 'triangle-alert',
        'color' => 'red',
        'description' => 'Memerlukan perhatian'
    ],

    [
        'label' => 'Pengaduan Aktif',
        'value' => $totalComplaints,
        'icon' => 'message-square-warning',
        'color' => 'orange',
        'description' => 'Belum diselesaikan'
    ]

];


// ========================================
// 5. MENGHITUNG PERSENTASE KONDISI BARANG
// ========================================

// Menghindari pembagian dengan angka nol
$goodPercentage = $totalItems > 0
    ? round(($totalGood / $totalItems) * 100)
    : 0;

$damagedPercentage = $totalItems > 0
    ? round(($totalDamaged / $totalItems) * 100)
    : 0;


// Memanggil layout header
require __DIR__ . '/../includes/header.php';

?>

<!-- Judul halaman -->
<section class="page-heading">

    <div>

        <span class="page-eyebrow">OVERVIEW</span>

        <h1>Dashboard</h1>

        <p>
            Selamat datang kembali,
            <?= e($_SESSION['username']); ?>!
            Berikut ringkasan inventaris laboratorium.
        </p>

    </div>

    <!-- Menampilkan tanggal saat ini -->
    <div class="date-box">

        <i data-lucide="calendar-days"></i>

        <span><?= date('d/m/Y'); ?></span>

    </div>

</section>


<!-- =====================================
     KARTU STATISTIK
====================================== -->

<section class="stats-grid">

    <?php foreach ($statistics as $stat): ?>

        <div class="stat-card">

            <div class="stat-icon <?= e($stat['color']); ?>">

                <i data-lucide="<?= e($stat['icon']); ?>"></i>

            </div>

            <p class="stat-label">
                <?= e($stat['label']); ?>
            </p>

            <h2 class="stat-value">
                <?= number_format($stat['value'], 0, ',', '.'); ?>
            </h2>

            <small class="stat-description">
                <?= e($stat['description']); ?>
            </small>

        </div>

    <?php endforeach; ?>

</section>


<!-- =====================================
     RINGKASAN KONDISI DAN PENGGUNA
====================================== -->

<section class="overview-grid">

    <!-- Ringkasan kondisi barang -->
    <div class="panel">

        <div class="panel-header">

            <div>
                <h3>Kondisi Inventaris</h3>
                <p>Ringkasan kondisi barang laboratorium.</p>
            </div>

            <i data-lucide="chart-pie"></i>

        </div>

        <div class="condition-content">

            <!-- Barang kondisi baik -->
            <div class="progress-group">

                <div class="progress-label">

                    <span>Kondisi Baik</span>

                    <strong>
                        <?= $totalGood; ?> barang
                        (<?= $goodPercentage; ?>%)
                    </strong>

                </div>

                <div class="progress-track">

                    <div class="progress-fill green"
                        style="width: <?= $goodPercentage; ?>%">
                    </div>

                </div>

            </div>

            <!-- Barang kondisi rusak -->
            <div class="progress-group">

                <div class="progress-label">

                    <span>Kondisi Rusak</span>

                    <strong>
                        <?= $totalDamaged; ?> barang
                        (<?= $damagedPercentage; ?>%)
                    </strong>

                </div>

                <div class="progress-track">

                    <div class="progress-fill red"
                        style="width: <?= $damagedPercentage; ?>%">
                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- Ringkasan pengguna -->
    <div class="panel">

        <div class="panel-header">

            <div>
                <h3>Pengguna Sistem</h3>
                <p>Akun pengguna yang terdaftar.</p>
            </div>

            <i data-lucide="users"></i>

        </div>

        <div class="user-summary">

            <div class="stat-icon blue">
                <i data-lucide="users"></i>
            </div>

            <div>

                <h2><?= $totalUsers; ?></h2>

                <p>Total pengguna</p>

            </div>

        </div>

    </div>

</section>


<!-- =====================================
     TABEL INVENTARIS TERBARU
====================================== -->

<section class="panel">

    <div class="panel-header">

        <div>

            <h3>Inventaris Terbaru</h3>

            <p>Lima barang terakhir yang ditambahkan.</p>

        </div>

        <i data-lucide="package"></i>

    </div>

    <div class="table-responsive">

        <table class="data-table">

            <thead>

                <tr>
                    <th>No.</th>
                    <th>Nama Barang</th>
                    <th>Nomor Seri</th>
                    <th>Kategori</th>
                    <th>Kondisi</th>
                </tr>

            </thead>

            <tbody>

                <!-- Memeriksa apakah data tersedia -->
                <?php if ($recentItems->num_rows > 0): ?>

                    <?php $no = 1; ?>

                    <!-- Menampilkan data menggunakan while -->
                    <?php while ($item = $recentItems->fetch_assoc()): ?>

                        <?php

                        // Menentukan warna status kondisi
                        $statusClass = 'neutral';

                        if ($item['condition_status'] === 'Baik') {
                            $statusClass = 'success';
                        } elseif ($item['condition_status'] === 'Rusak Ringan') {
                            $statusClass = 'warning';
                        } elseif ($item['condition_status'] === 'Rusak Berat') {
                            $statusClass = 'danger';
                        }

                        ?>

                        <tr>

                            <td><?= $no++; ?></td>

                            <td class="item-name">
                                <?= e($item['item_name']); ?>
                            </td>

                            <td>
                                <?= e($item['serial_number'] ?? '-'); ?>
                            </td>

                            <td>
                                <?= e($item['category_name'] ?? '-'); ?>
                            </td>

                            <td>

                                <span class="status <?= $statusClass; ?>">

                                    <?= e($item['condition_status']); ?>

                                </span>

                            </td>

                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <!-- Tampilan ketika database masih kosong -->
                    <tr>

                        <td colspan="5">

                            <div class="empty-state">

                                <i data-lucide="package-open"></i>

                                <h4>Belum ada data inventaris</h4>

                                <p>
                                    Barang yang ditambahkan
                                    akan muncul di sini.
                                </p>

                            </div>

                        </td>

                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</section>

<?php

// Memanggil layout footer
require __DIR__ . '/../includes/footer.php';

?>
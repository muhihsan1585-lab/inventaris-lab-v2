<?php

// Autentikasi dan koneksi database
require_once '../../includes/auth.php';
requireRole('user');

require_once '../../config/koneksi.php';

// Judul halaman dan menu aktif
$pageTitle = 'Pengaduan Saya';
$activeMenu = 'pengaduan';

$flash = getFlash();

// ID pengguna yang sedang login
$userId = (int) $_SESSION['user_id'];


// ========================================
// STATISTIK PENGADUAN
// ========================================

// Mengambil statistik pengaduan milik sendiri
$stmt = $conn->prepare(
    "SELECT COUNT(*) AS total,
     SUM(status = 'Menunggu') AS menunggu,
     SUM(status = 'Diproses') AS diproses,
     SUM(status = 'Selesai') AS selesai
     FROM complaints
     WHERE user_id = ?"
);

$stmt->bind_param("i", $userId);
$stmt->execute();

$statistik = $stmt->get_result()->fetch_assoc();

$totalPengaduan = $statistik['total'];
$totalMenunggu = $statistik['menunggu'] ?? 0;
$totalDiproses = $statistik['diproses'] ?? 0;
$totalSelesai = $statistik['selesai'] ?? 0;


// ========================================
// PENCARIAN DAN FILTER
// ========================================

$search = trim($_GET['search'] ?? '');
$status = $_GET['status'] ?? '';

$keyword = "%" . $search . "%";

// Validasi pilihan status
if (!in_array($status, ['', 'Menunggu', 'Diproses', 'Selesai'], true)) {

    $status = '';
}

// Mengambil pengaduan milik pengguna
$query = "SELECT complaints.*, items.item_name
          FROM complaints
          JOIN items ON complaints.item_id = items.id
          WHERE complaints.user_id = ?
          AND (
              items.item_name LIKE ?
              OR complaints.complaint_text LIKE ?
          )";

// Menambahkan filter jika status dipilih
if ($status != '') {

    $query .= " AND complaints.status = ?";
}

$query .= " ORDER BY complaints.id DESC";

$stmt = $conn->prepare($query);

if ($status != '') {

    $stmt->bind_param(
        "isss",
        $userId,
        $keyword,
        $keyword,
        $status
    );
} else {

    $stmt->bind_param(
        "iss",
        $userId,
        $keyword,
        $keyword
    );
}

$stmt->execute();

$result = $stmt->get_result();

include '../../includes/header.php';

?>

<!-- Judul halaman -->
<section class="page-heading">

    <div>

        <span class="page-eyebrow">PENGADUAN BARANG</span>

        <h1>Pengaduan Saya</h1>

        <p>Pantau perkembangan pengaduan kamu.</p>

    </div>

    <a href="create.php" class="btn-primary">

        <i data-lucide="plus"></i>

        Buat Pengaduan

    </a>

</section>


<!-- Notifikasi -->
<?php if ($flash): ?>

    <div class="notification <?= e($flash['type']); ?>">

        <span><?= e($flash['message']); ?></span>

        <button type="button"
            class="notification-close"
            onclick="this.parentElement.remove()">

            <i data-lucide="x"></i>

        </button>

    </div>

<?php endif; ?>


<!-- Statistik pengaduan -->
<div class="complaint-stat-grid">

    <div class="user-stat-card">

        <div class="user-stat-icon ungu">

            <i data-lucide="message-square"></i>

        </div>

        <p>Total Pengaduan</p>

        <h2><?= $totalPengaduan; ?></h2>

    </div>

    <div class="user-stat-card">

        <div class="user-stat-icon kuning">

            <i data-lucide="clock"></i>

        </div>

        <p>Menunggu</p>

        <h2><?= $totalMenunggu; ?></h2>

    </div>

    <div class="user-stat-card">

        <div class="user-stat-icon biru">

            <i data-lucide="loader"></i>

        </div>

        <p>Diproses</p>

        <h2><?= $totalDiproses; ?></h2>

    </div>

    <div class="user-stat-card">

        <div class="user-stat-icon hijau">

            <i data-lucide="circle-check"></i>

        </div>

        <p>Selesai</p>

        <h2><?= $totalSelesai; ?></h2>

    </div>

</div>


<!-- Panel riwayat pengaduan -->
<section class="panel">

    <div class="panel-header table-toolbar">

        <div>

            <h3>Riwayat Pengaduan</h3>

            <p><?= $result->num_rows; ?> pengaduan ditampilkan</p>

        </div>

        <!-- Pencarian dan filter -->
        <form method="GET" class="search-form complaint-filter">

            <div class="search-box">

                <i data-lucide="search"></i>

                <input type="text"
                    name="search"
                    placeholder="Cari pengaduan..."
                    value="<?= e($search); ?>">

            </div>

            <select name="status" class="filter-status">

                <option value="">Semua Status</option>

                <option value="Menunggu"
                    <?= $status == 'Menunggu' ? 'selected' : ''; ?>>

                    Menunggu

                </option>

                <option value="Diproses"
                    <?= $status == 'Diproses' ? 'selected' : ''; ?>>

                    Diproses

                </option>

                <option value="Selesai"
                    <?= $status == 'Selesai' ? 'selected' : ''; ?>>

                    Selesai

                </option>

            </select>

            <button type="submit" class="btn-primary">

                Cari

            </button>

            <?php if ($search != '' || $status != ''): ?>

                <a href="index.php" class="btn-secondary">

                    Reset

                </a>

            <?php endif; ?>

        </form>

    </div>


    <!-- Tabel pengaduan -->
    <div class="table-responsive">

        <table class="data-table">

            <thead>

                <tr>

                    <th>No.</th>
                    <th>Nama Barang</th>
                    <th>Pengaduan</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Aksi</th>

                </tr>

            </thead>

            <tbody>

                <?php if ($result->num_rows > 0): ?>

                    <?php $no = 1; ?>

                    <?php while ($pengaduan = $result->fetch_assoc()): ?>

                        <tr>

                            <td><?= $no++; ?></td>

                            <td>

                                <strong>
                                    <?= e($pengaduan['item_name']); ?>
                                </strong>

                            </td>

                            <td>

                                <div class="complaint-text">

                                    <?= e($pengaduan['complaint_text']); ?>

                                </div>

                            </td>

                            <td>

                                <?= date(
                                    'd/m/Y',
                                    strtotime($pengaduan['created_at'])
                                ); ?>

                            </td>

                            <td>

                                <span class="complaint-status <?= e(strtolower($pengaduan['status'])); ?>">

                                    <?= e($pengaduan['status']); ?>

                                </span>

                            </td>

                            <td>

                                <div class="action-buttons">

                                    <a href="detail.php?id=<?= $pengaduan['id']; ?>"
                                        class="btn-icon btn-detail"
                                        title="Detail pengaduan"
                                        aria-label="Detail pengaduan">

                                        <i data-lucide="eye"></i>

                                    </a>

                                </div>

                            </td>

                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>

                        <td colspan="6">

                            <div class="empty-state">

                                <i data-lucide="message-square"></i>

                                <h4>Tidak ada pengaduan</h4>

                                <p>Belum ada pengaduan yang sesuai.</p>

                            </div>

                        </td>

                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</section>

<?php include '../../includes/footer.php'; ?>
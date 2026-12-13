<?php

// Autentikasi dan koneksi database
require_once '../../includes/auth.php';
requireRole('admin');

require_once '../../config/koneksi.php';

// Judul halaman dan menu aktif
$pageTitle = 'Data Pengaduan';
$activeMenu = 'pengaduan';

$flash = getFlash();


// ========================================
// STATISTIK PENGADUAN
// ========================================

$totalPengaduan = $conn->query(
    "SELECT COUNT(*) AS total FROM complaints"
)->fetch_assoc()['total'];

$totalMenunggu = $conn->query(
    "SELECT COUNT(*) AS total FROM complaints
     WHERE status = 'Menunggu'"
)->fetch_assoc()['total'];

$totalDiproses = $conn->query(
    "SELECT COUNT(*) AS total FROM complaints
     WHERE status = 'Diproses'"
)->fetch_assoc()['total'];

$totalSelesai = $conn->query(
    "SELECT COUNT(*) AS total FROM complaints
     WHERE status = 'Selesai'"
)->fetch_assoc()['total'];


// ========================================
// PENCARIAN DAN FILTER
// ========================================

$search = trim($_GET['search'] ?? '');
$status = $_GET['status'] ?? '';

$keyword = "%" . $search . "%";

// Memeriksa pilihan status
if (!in_array($status, ['', 'Menunggu', 'Diproses', 'Selesai'], true)) {
    $status = '';
}

// Mengambil data pengaduan beserta pengguna dan barang
$query = "SELECT complaints.*,
                 users.username,
                 items.item_name
          FROM complaints
          JOIN users ON complaints.user_id = users.id
          JOIN items ON complaints.item_id = items.id
          WHERE (
              users.username LIKE ?
              OR items.item_name LIKE ?
              OR complaints.complaint_text LIKE ?
          )";

// Jika filter status dipilih
if ($status != '') {

    $query .= " AND complaints.status = ?";
}

$query .= " ORDER BY complaints.id DESC";

$stmt = $conn->prepare($query);

// Parameter pencarian dan filter
if ($status != '') {

    $stmt->bind_param(
        "ssss",
        $keyword,
        $keyword,
        $keyword,
        $status
    );
} else {

    $stmt->bind_param(
        "sss",
        $keyword,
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

        <span class="page-eyebrow">MANAJEMEN PENGADUAN</span>

        <h1>Data Pengaduan</h1>

        <p>Kelola laporan permasalahan barang laboratorium.</p>

    </div>

</section>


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


<!-- Panel daftar pengaduan -->
<section class="panel">

    <div class="panel-header table-toolbar">

        <div>

            <h3>Daftar Pengaduan</h3>

            <p><?= $result->num_rows; ?> pengaduan ditampilkan</p>

        </div>

        <!-- Form pencarian dan filter -->
        <form method="GET" class="search-form complaint-filter">

            <div class="search-box">

                <i data-lucide="search"></i>

                <input type="text"
                    name="search"
                    placeholder="Cari pengaduan..."
                    value="<?= e($search); ?>">

            </div>

            <!-- Filter status -->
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

                    <i data-lucide="rotate-ccw"></i>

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
                    <th>Pelapor</th>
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

                            <!-- Nama pelapor -->
                            <td>

                                <div class="user-info">

                                    <div class="user-avatar">

                                        <i data-lucide="user-round"></i>

                                    </div>

                                    <strong>

                                        <?= e($pengaduan['username']); ?>

                                    </strong>

                                </div>

                            </td>

                            <!-- Nama barang -->
                            <td>

                                <?= e($pengaduan['item_name']); ?>

                            </td>

                            <!-- Isi pengaduan -->
                            <td>

                                <div class="complaint-text">

                                    <?= e($pengaduan['complaint_text']); ?>

                                </div>

                            </td>

                            <!-- Tanggal pengaduan -->
                            <td>

                                <?= date(
                                    'd/m/Y',
                                    strtotime($pengaduan['created_at'])
                                ); ?>

                            </td>

                            <!-- Status pengaduan -->
                            <td>

                                <?php if ($pengaduan['status'] == 'Menunggu'): ?>

                                    <span class="complaint-status menunggu">

                                        Menunggu

                                    </span>

                                <?php elseif ($pengaduan['status'] == 'Diproses'): ?>

                                    <span class="complaint-status diproses">

                                        Diproses

                                    </span>

                                <?php else: ?>

                                    <span class="complaint-status selesai">

                                        Selesai

                                    </span>

                                <?php endif; ?>

                            </td>

                            <!-- Tombol aksi -->
                            <td>

                                <div class="action-buttons">

                                    <!-- Detail pengaduan -->
                                    <a href="detail.php?id=<?= $pengaduan['id']; ?>"
                                        class="btn-icon btn-detail"
                                        title="Detail pengaduan">

                                        <i data-lucide="eye"></i>

                                    </a>

                                    <!-- Hapus pengaduan -->
                                    <form action="delete.php"
                                        method="POST"
                                        onsubmit="return confirmDelete(this)">

                                        <input type="hidden"
                                            name="csrf_token"
                                            value="<?= e(csrfToken()); ?>">

                                        <input type="hidden"
                                            name="id"
                                            value="<?= $pengaduan['id']; ?>">

                                        <button type="submit"
                                            class="btn-icon btn-delete"
                                            title="Hapus pengaduan">

                                            <i data-lucide="trash-2"></i>

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>

                        <td colspan="7">

                            <div class="empty-state">

                                <i data-lucide="message-square"></i>

                                <h4>Belum ada pengaduan</h4>

                                <p>Tidak ada pengaduan yang sesuai.</p>

                            </div>

                        </td>

                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</section>


<!-- Modal hapus pengaduan -->
<dialog id="deleteModal" class="modal">

    <div class="modal-icon danger">

        <i data-lucide="trash-2"></i>

    </div>

    <h3>Hapus Pengaduan?</h3>

    <p>
        Apakah kamu yakin ingin menghapus pengaduan ini?
        Data yang dihapus tidak dapat dikembalikan.
    </p>

    <div class="modal-actions">

        <button type="button"
            class="btn-secondary"
            onclick="closeDeleteModal()">

            Batal

        </button>

        <button type="button"
            class="btn-danger"
            onclick="submitDelete()">

            Ya, Hapus

        </button>

    </div>

</dialog>


<script>
    let selectedDeleteForm = null;

    function confirmDelete(form) {

        selectedDeleteForm = form;

        document.getElementById('deleteModal').showModal();

        return false;
    }

    function closeDeleteModal() {

        document.getElementById('deleteModal').close();

        selectedDeleteForm = null;
    }

    function submitDelete() {

        if (selectedDeleteForm) {

            selectedDeleteForm.submit();
        }
    }
</script>

<?php include '../../includes/footer.php'; ?>
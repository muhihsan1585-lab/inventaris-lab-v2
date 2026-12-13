<?php

// Autentikasi dan koneksi database
require_once '../../includes/auth.php';
requireRole('admin');

require_once '../../config/koneksi.php';

// Judul halaman dan menu aktif
$pageTitle = 'Data Pengguna';
$activeMenu = 'pengguna';

// Mengambil notifikasi
$flash = getFlash();


// ========================================
// MENGHITUNG JUMLAH PENGGUNA
// ========================================

// Total seluruh pengguna
$totalUsers = $conn->query(
    "SELECT COUNT(*) AS total FROM users"
)->fetch_assoc()['total'];

// Total admin
$totalAdmin = $conn->query(
    "SELECT COUNT(*) AS total FROM users
     WHERE role = 'admin'"
)->fetch_assoc()['total'];

// Total user
$totalUser = $conn->query(
    "SELECT COUNT(*) AS total FROM users
     WHERE role = 'user'"
)->fetch_assoc()['total'];


// ========================================
// PENCARIAN PENGGUNA
// ========================================

$search = trim($_GET['search'] ?? '');
$keyword = "%" . $search . "%";

// Mengambil data pengguna
$stmt = $conn->prepare(
    "SELECT id, username, photo, role, created_at
     FROM users
     WHERE username LIKE ?
     ORDER BY id DESC"
);

$stmt->bind_param("s", $keyword);
$stmt->execute();

$result = $stmt->get_result();

include '../../includes/header.php';

?>

<!-- Judul halaman -->
<section class="page-heading">

    <div>
        <span class="page-eyebrow">MANAJEMEN AKUN</span>

        <h1>Data Pengguna</h1>

        <p>Kelola akun dan hak akses pengguna sistem.</p>
    </div>

</section>


<!-- Statistik pengguna -->
<div class="user-stat-grid">

    <!-- Total pengguna -->
    <div class="user-stat-card">

        <div class="user-stat-icon biru">
            <i data-lucide="users"></i>
        </div>

        <p>Total Pengguna</p>

        <h2><?= $totalUsers; ?></h2>

    </div>

    <!-- Total admin -->
    <div class="user-stat-card">

        <div class="user-stat-icon ungu">
            <i data-lucide="shield-check"></i>
        </div>

        <p>Administrator</p>

        <h2><?= $totalAdmin; ?></h2>

    </div>

    <!-- Total user -->
    <div class="user-stat-card">

        <div class="user-stat-icon hijau">
            <i data-lucide="user-round"></i>
        </div>

        <p>User</p>

        <h2><?= $totalUser; ?></h2>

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


<!-- Panel daftar pengguna -->
<section class="panel">

    <div class="panel-header table-toolbar">

        <div>

            <h3>Daftar Pengguna</h3>

            <p><?= $result->num_rows; ?> pengguna ditampilkan</p>

        </div>


        <!-- Form pencarian -->
        <form method="GET" class="search-form">

            <div class="search-box">

                <i data-lucide="search"></i>

                <input type="text"
                    name="search"
                    placeholder="Cari pengguna..."
                    value="<?= e($search); ?>">

                <?php if ($search != ''): ?>

                    <a href="index.php" class="search-clear">

                        <i data-lucide="x"></i>

                    </a>

                <?php endif; ?>

            </div>

            <button type="submit" class="btn-primary">

                Cari

            </button>

        </form>

    </div>


    <!-- Tabel pengguna -->
    <div class="table-responsive">

        <table class="data-table">

            <thead>

                <tr>

                    <th>No.</th>
                    <th>Pengguna</th>
                    <th>Role</th>
                    <th>Tanggal Daftar</th>
                    <th>Aksi</th>

                </tr>

            </thead>

            <tbody>

                <?php if ($result->num_rows > 0): ?>

                    <?php $no = 1; ?>

                    <?php while ($user = $result->fetch_assoc()): ?>

                        <tr>

                            <td><?= $no++; ?></td>

                            <!-- Informasi pengguna -->
                            <td>

                                <div class="user-info">

                                    <?php if (!empty($user['photo'])): ?>

                                        <img
                                            src="../../assets/uploads/profil/<?= e(basename($user['photo'])); ?>"
                                            class="user-photo"
                                            alt="Foto profil">

                                    <?php else: ?>

                                        <div class="user-avatar">

                                            <i data-lucide="user-round"></i>

                                        </div>

                                    <?php endif; ?>

                                    <div>

                                        <strong>
                                            <?= e($user['username']); ?>
                                        </strong>

                                        <?php if ($user['id'] == $_SESSION['user_id']): ?>

                                            <small class="current-account">

                                                Akun Anda

                                            </small>

                                        <?php endif; ?>

                                    </div>

                                </div>

                            </td>


                            <!-- Role pengguna -->
                            <td>

                                <?php if ($user['role'] == 'admin'): ?>

                                    <span class="role-label admin">
                                        Admin
                                    </span>

                                <?php else: ?>

                                    <span class="role-label user">
                                        User
                                    </span>

                                <?php endif; ?>

                            </td>


                            <!-- Tanggal daftar -->
                            <td>

                                <?= date('d/m/Y', strtotime($user['created_at'])); ?>

                            </td>


                            <!-- Tombol aksi -->
                            <td>

                                <div class="action-buttons">

                                    <?php if ($user['id'] == $_SESSION['user_id']): ?>

                                        <!-- Akun sendiri tidak bisa diubah role atau dihapus -->

                                        <button type="button"
                                            class="btn-icon btn-edit"
                                            title="Tidak dapat mengubah role sendiri"
                                            disabled>

                                            <i data-lucide="pencil"></i>

                                        </button>

                                        <button type="button"
                                            class="btn-icon btn-delete"
                                            title="Tidak dapat menghapus akun sendiri"
                                            disabled>

                                            <i data-lucide="trash-2"></i>

                                        </button>

                                    <?php else: ?>

                                        <!-- Edit role -->
                                        <a href="edit.php?id=<?= $user['id']; ?>"
                                            class="btn-icon btn-edit"
                                            title="Ubah role">

                                            <i data-lucide="pencil"></i>

                                        </a>

                                        <!-- Hapus pengguna -->
                                        <form action="delete.php"
                                            method="POST"
                                            onsubmit="return confirmDelete(this)">

                                            <input type="hidden"
                                                name="csrf_token"
                                                value="<?= e(csrfToken()); ?>">

                                            <input type="hidden"
                                                name="id"
                                                value="<?= $user['id']; ?>">

                                            <button type="submit"
                                                class="btn-icon btn-delete"
                                                title="Hapus pengguna">

                                                <i data-lucide="trash-2"></i>

                                            </button>

                                        </form>

                                    <?php endif; ?>

                                </div>

                            </td>

                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>

                        <td colspan="5">

                            <div class="empty-state">

                                <i data-lucide="users"></i>

                                <h4>Pengguna tidak ditemukan</h4>

                                <p>Coba gunakan kata kunci lainnya.</p>

                            </div>

                        </td>

                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</section>


<!-- Modal hapus pengguna -->
<dialog id="deleteModal" class="modal">

    <div class="modal-icon danger">

        <i data-lucide="trash-2"></i>

    </div>

    <h3>Hapus Pengguna?</h3>

    <p>
        Apakah kamu yakin ingin menghapus akun pengguna ini?
        Akun yang dihapus tidak dapat dikembalikan.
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

    // Membuka modal hapus
    function confirmDelete(form) {

        selectedDeleteForm = form;

        document.getElementById('deleteModal').showModal();

        return false;
    }

    // Menutup modal
    function closeDeleteModal() {

        document.getElementById('deleteModal').close();

        selectedDeleteForm = null;
    }

    // Mengirim form hapus
    function submitDelete() {

        if (selectedDeleteForm) {

            selectedDeleteForm.submit();
        }
    }
</script>

<?php include '../../includes/footer.php'; ?>
<?php

// Autentikasi dan koneksi database
require_once '../../includes/auth.php';
requireRole('admin');

require_once '../../config/koneksi.php';

// Mengambil ID pengguna
$id = (int) ($_GET['id'] ?? 0);

// Mencegah admin mengubah role sendiri
if ($id == $_SESSION['user_id']) {

    setFlash('error', 'Anda tidak dapat mengubah role sendiri.');

    redirect('/admin/pengguna/index.php');
}

// Mengambil data pengguna
$stmt = $conn->prepare(
    "SELECT id, username, photo, role, created_at
     FROM users WHERE id = ?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$user = $stmt->get_result()->fetch_assoc();

// Jika pengguna tidak ditemukan
if (!$user) {

    setFlash('error', 'Pengguna tidak ditemukan.');

    redirect('/admin/pengguna/index.php');
}

// Judul halaman dan menu aktif
$pageTitle = 'Ubah Role Pengguna';
$activeMenu = 'pengguna';

// Mengambil notifikasi
$flash = getFlash();

include '../../includes/header.php';

?>

<!-- Judul halaman -->
<section class="page-heading">

    <div>

        <span class="page-eyebrow">MANAJEMEN AKUN</span>

        <h1>Ubah Role Pengguna</h1>

        <p>Atur hak akses pengguna sistem.</p>

    </div>

    <a href="index.php" class="btn-secondary">

        <i data-lucide="arrow-left"></i>

        Kembali

    </a>

</section>


<!-- Notifikasi -->
<?php if ($flash): ?>

    <div class="notification <?= e($flash['type']); ?>">

        <?= e($flash['message']); ?>

    </div>

<?php endif; ?>


<!-- Panel edit pengguna -->
<section class="panel form-panel">

    <div class="panel-header">

        <div>

            <h3>Informasi Pengguna</h3>

            <p>Ubah hak akses akun pengguna.</p>

        </div>

        <i data-lucide="shield-check"></i>

    </div>


    <form action="update.php"
        method="POST"
        class="crud-form">

        <!-- Token keamanan -->
        <input type="hidden"
            name="csrf_token"
            value="<?= e(csrfToken()); ?>">

        <!-- ID pengguna -->
        <input type="hidden"
            name="id"
            value="<?= $user['id']; ?>">


        <!-- Informasi profil pengguna -->
        <div class="edit-user-profile">

            <?php if (!empty($user['photo'])): ?>

                <img
                    src="../../assets/uploads/profil/<?= e(basename($user['photo'])); ?>"
                    class="edit-user-photo"
                    alt="Foto profil">

            <?php else: ?>

                <div class="edit-user-avatar">

                    <i data-lucide="user-round"></i>

                </div>

            <?php endif; ?>

            <div>

                <h3><?= e($user['username']); ?></h3>

                <small>

                    Terdaftar sejak

                    <?= date('d/m/Y', strtotime($user['created_at'])); ?>

                </small>

            </div>

        </div>


        <!-- Username -->
        <div class="form-group">

            <label>Username</label>

            <input type="text"
                value="<?= e($user['username']); ?>"
                readonly>

        </div>


        <!-- Pilihan role -->
        <div class="form-group">

            <label for="role">

                Role Pengguna <span class="required">*</span>

            </label>

            <select id="role" name="role" required>

                <option value="admin"
                    <?= $user['role'] == 'admin' ? 'selected' : ''; ?>>

                    Admin

                </option>

                <option value="user"
                    <?= $user['role'] == 'user' ? 'selected' : ''; ?>>

                    User

                </option>

            </select>

            <small class="form-help">

                Pilih hak akses yang akan diberikan kepada pengguna.

            </small>

        </div>


        <!-- Penjelasan role -->
        <div class="role-information">

            <div class="role-description">

                <div class="role-icon admin">

                    <i data-lucide="shield-check"></i>

                </div>

                <div>

                    <strong>Admin</strong>

                    <p>
                        Memiliki akses untuk mengelola
                        sistem inventaris laboratorium.
                    </p>

                </div>

            </div>

            <div class="role-description">

                <div class="role-icon user">

                    <i data-lucide="user-round"></i>

                </div>

                <div>

                    <strong>User</strong>

                    <p>
                        Memiliki akses untuk melihat inventaris
                        dan mengirim pengaduan.
                    </p>

                </div>

            </div>

        </div>


        <!-- Tombol aksi -->
        <div class="form-actions">

            <a href="index.php" class="btn-secondary">

                Batal

            </a>

            <button type="submit" class="btn-primary">

                <i data-lucide="save"></i>

                Simpan Perubahan

            </button>

        </div>

    </form>

</section>

<?php include '../../includes/footer.php'; ?>
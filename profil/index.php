<?php

// Autentikasi dan koneksi database
require_once '../includes/auth.php';
requireLogin();

require_once '../config/koneksi.php';

// Judul halaman
$pageTitle = 'Profil Saya';
$activeMenu = 'profil';

$flash = getFlash();

// Mengambil ID pengguna yang sedang login
$userId = (int) $_SESSION['user_id'];

// Mengambil informasi akun
$stmt = $conn->prepare(
    "SELECT id, username, photo, role, created_at
     FROM users
     WHERE id = ?"
);

$stmt->bind_param("i", $userId);
$stmt->execute();

$user = $stmt->get_result()->fetch_assoc();

include '../includes/header.php';

?>

<!-- Judul halaman -->
<section class="page-heading">

    <div>
        <span class="page-eyebrow">PENGATURAN AKUN</span>

        <h1>Profil Saya</h1>

        <p>Kelola informasi dan keamanan akun kamu.</p>
    </div>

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


<!-- Informasi profil -->
<section class="panel form-panel">

    <div class="profile-summary">

        <!-- Foto profil -->
        <?php if (!empty($user['photo'])): ?>

            <img
                src="../assets/uploads/profil/<?= e(basename($user['photo'])); ?>"
                class="profile-photo"
                alt="Foto profil">

        <?php else: ?>

            <div class="profile-avatar">

                <i data-lucide="user-round"></i>

            </div>

        <?php endif; ?>

        <!-- Informasi akun -->
        <div class="profile-identity">

            <h2><?= e($user['username']); ?></h2>

            <span class="role-badge <?= e($user['role']); ?>">

                <?= e(ucfirst($user['role'])); ?>

            </span>

            <p>

                Bergabung sejak
                <?= date('d/m/Y', strtotime($user['created_at'])); ?>

            </p>

        </div>

    </div>


    <div class="panel-header">

        <div>
            <h3>Informasi Profil</h3>

            <p>Perbarui username dan foto profil kamu.</p>
        </div>

    </div>


    <!-- Form edit profil -->
    <form action="update.php"
        method="POST"
        enctype="multipart/form-data"
        class="crud-form">

        <!-- Token keamanan -->
        <input type="hidden"
            name="csrf_token"
            value="<?= e(csrfToken()); ?>">

        <!-- Username -->
        <div class="form-group">

            <label for="username">Username</label>

            <input type="text"
                name="username"
                id="username"
                value="<?= e($user['username']); ?>"
                minlength="4"
                maxlength="30"
                required>

            <small class="form-help">

                Username terdiri dari 4 sampai 30 karakter.

            </small>

        </div>


        <!-- Foto profil -->
        <div class="form-group">

            <label for="photo">Foto Profil</label>

            <input type="file"
                name="photo"
                id="photo"
                accept=".jpg,.jpeg,.png,.webp">

            <small class="form-help">

                Format JPG, PNG, atau WEBP.
                Maksimal 2 MB.
                Kosongkan jika tidak ingin mengganti foto.

            </small>

        </div>


        <!-- Tombol simpan -->
        <div class="form-actions">

            <button type="submit" class="btn-primary">

                <i data-lucide="save"></i>

                Simpan Perubahan

            </button>

        </div>

    </form>

</section>


<!-- Keamanan akun -->
<section class="panel form-panel profile-security">

    <div class="security-content">

        <div class="user-stat-icon kuning">

            <i data-lucide="lock-keyhole"></i>

        </div>

        <div class="security-info">

            <h3>Keamanan Akun</h3>

            <p>Kelola password akun kamu.</p>

        </div>

        <!-- Tombol ubah password -->
        <a href="password.php" class="btn-secondary">

            <i data-lucide="key-round"></i>

            Ubah Password

        </a>

    </div>

</section>

<?php include '../includes/footer.php'; ?>
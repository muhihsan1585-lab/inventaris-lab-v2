<?php

// Autentikasi
require_once '../includes/auth.php';
requireLogin();

// Judul halaman dan menu aktif
$pageTitle = 'Ubah Password';
$activeMenu = 'profil';

$flash = getFlash();

include '../includes/header.php';

?>

<!-- Judul halaman -->
<section class="page-heading">

    <div>
        <span class="page-eyebrow">KEAMANAN AKUN</span>

        <h1>Ubah Password</h1>

        <p>Perbarui password untuk menjaga keamanan akun.</p>
    </div>

    <a href="index.php" class="btn-secondary">

        <i data-lucide="arrow-left"></i>

        Kembali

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


<!-- Form ubah password -->
<section class="panel form-panel">

    <div class="panel-header">

        <div>
            <h3>Pengaturan Password</h3>

            <p>Masukkan password lama dan password baru.</p>
        </div>

        <i data-lucide="lock-keyhole"></i>

    </div>

    <form action="update_password.php"
        method="POST"
        class="crud-form">

        <!-- Token keamanan -->
        <input type="hidden"
            name="csrf_token"
            value="<?= e(csrfToken()); ?>">

        <!-- Password lama -->
        <div class="form-group">

            <label for="old_password">

                Password Lama <span class="required">*</span>

            </label>

            <div class="password-wrapper">

                <input type="password"
                    name="old_password"
                    id="old_password"
                    autocomplete="current-password"
                    placeholder="Masukkan password lama"
                    required>

                <button type="button"
                    class="password-toggle"
                    aria-label="Tampilkan atau sembunyikan password lama"
                    onclick="togglePassword('old_password', this)">

                    <i data-lucide="eye"></i>

                </button>

            </div>

        </div>


        <!-- Password baru -->
        <div class="form-group">

            <label for="new_password">

                Password Baru <span class="required">*</span>

            </label>

            <div class="password-wrapper">

                <input type="password"
                    name="new_password"
                    id="new_password"
                    autocomplete="new-password"
                    minlength="8"
                    maxlength="72"
                    placeholder="Masukkan password baru"
                    required>

                <button type="button"
                    class="password-toggle"
                    aria-label="Tampilkan atau sembunyikan password baru"
                    onclick="togglePassword('new_password', this)">

                    <i data-lucide="eye"></i>

                </button>

            </div>

            <small class="form-help">

                Password baru minimal 8 karakter.

            </small>

        </div>


        <!-- Konfirmasi password -->
        <div class="form-group">

            <label for="confirm_password">

                Konfirmasi Password Baru
                <span class="required">*</span>

            </label>

            <div class="password-wrapper">

                <input type="password"
                    name="confirm_password"
                    id="confirm_password"
                    autocomplete="new-password"
                    placeholder="Ulangi password baru"
                    required>

                <button type="button"
                    class="password-toggle"
                    aria-label="Tampilkan atau sembunyikan konfirmasi password"
                    onclick="togglePassword('confirm_password', this)">

                    <i data-lucide="eye"></i>

                </button>

            </div>

        </div>


        <!-- Tombol aksi -->
        <div class="form-actions">

            <a href="index.php" class="btn-secondary">
                Batal
            </a>

            <button type="submit" class="btn-primary">

                <i data-lucide="save"></i>

                Simpan Password

            </button>

        </div>

    </form>

</section>


<!-- JavaScript tampilkan password -->
<script>
    function togglePassword(id, button) {

        const input = document.getElementById(id);

        if (input.type === 'password') {

            input.type = 'text';

            button.innerHTML = '<i data-lucide="eye-off"></i>';

        } else {

            input.type = 'password';

            button.innerHTML = '<i data-lucide="eye"></i>';

        }

        lucide.createIcons();
    }
</script>

<?php include '../includes/footer.php'; ?>
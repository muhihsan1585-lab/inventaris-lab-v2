<?php

// ========================================
// 1. AUTENTIKASI
// ========================================

require_once __DIR__ . '/../../includes/auth.php';

requireRole('admin');

// Menentukan judul halaman
$pageTitle = 'Tambah Kategori';
$activeMenu = 'kategori';

// Mengambil notifikasi dan input sebelumnya
$flash = getFlash();

$oldName = $_SESSION['old_category_name'] ?? '';

unset($_SESSION['old_category_name']);

// Memanggil layout header
require __DIR__ . '/../../includes/header.php';

?>

<!-- Judul halaman -->
<section class="page-heading">

    <div>

        <span class="page-eyebrow">MASTER DATA</span>

        <h1>Tambah Kategori</h1>

        <p>Tambahkan kategori inventaris baru.</p>

    </div>

    <!-- Tombol kembali -->
    <a href="index.php" class="btn-secondary">

        <i data-lucide="arrow-left"></i>

        Kembali

    </a>

</section>


<!-- Menampilkan notifikasi error -->
<?php if ($flash): ?>

    <div class="notification error" role="alert">

        <i data-lucide="circle-alert"></i>

        <span><?= e($flash['message']); ?></span>

    </div>

<?php endif; ?>


<!-- =====================================
     FORM TAMBAH KATEGORI
====================================== -->

<section class="panel form-panel">

    <div class="panel-header">

        <div>

            <h3>Informasi Kategori</h3>

            <p>
                Lengkapi informasi kategori di bawah ini.
            </p>

        </div>

        <div class="category-icon">

            <i data-lucide="layers"></i>

        </div>

    </div>

    <form action="store.php"
        method="POST"
        class="crud-form">

        <!-- Token keamanan -->
        <input
            type="hidden"
            name="csrf_token"
            value="<?= e(csrfToken()); ?>">

        <!-- Input nama kategori -->
        <div class="form-group">

            <label for="category_name">

                Nama Kategori

                <span class="required">*</span>

            </label>

            <input
                type="text"
                id="category_name"
                name="category_name"
                placeholder="Contoh: Perangkat Komputer"
                value="<?= e($oldName); ?>"
                minlength="2"
                maxlength="150"
                required
                autofocus>

            <small class="form-help">
                Masukkan nama kategori yang mudah dikenali.
            </small>

        </div>

        <!-- Tombol aksi formulir -->
        <div class="form-actions">

            <a href="index.php" class="btn-secondary">

                Batal

            </a>

            <button type="submit" class="btn-primary">

                <i data-lucide="save"></i>

                Simpan Kategori

            </button>

        </div>

    </form>

</section>

<?php

require __DIR__ . '/../../includes/footer.php';

?>
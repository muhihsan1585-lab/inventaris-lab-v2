<?php

// ========================================
// 1. AUTENTIKASI DAN KONEKSI DATABASE
// ========================================

require_once __DIR__ . '/../../includes/auth.php';

requireRole('admin');

require_once __DIR__ . '/../../config/koneksi.php';

// Menentukan judul dan menu aktif
$pageTitle = 'Edit Kategori';
$activeMenu = 'kategori';


// ========================================
// 2. MENGAMBIL ID KATEGORI
// ========================================

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// Memastikan ID valid
if (!$id || $id < 1) {

    setFlash('error', 'ID kategori tidak valid.');

    redirect('/admin/kategori/index.php');
}


// ========================================
// 3. MENGAMBIL DATA KATEGORI
// ========================================

$stmt = $conn->prepare(
    "SELECT id, category_name
     FROM categories
     WHERE id = ?"
);

$stmt->bind_param('i', $id);

$stmt->execute();

$category = $stmt->get_result()->fetch_assoc();

// Jika kategori tidak ditemukan
if (!$category) {

    setFlash('error', 'Kategori tidak ditemukan.');

    redirect('/admin/kategori/index.php');
}


// ========================================
// 4. MENGAMBIL NOTIFIKASI DAN INPUT LAMA
// ========================================

$flash = getFlash();

$oldName = $_SESSION['old_edit_category'][$id]
    ?? $category['category_name'];

unset($_SESSION['old_edit_category'][$id]);


// Memanggil layout header
require __DIR__ . '/../../includes/header.php';

?>

<!-- Judul halaman -->
<section class="page-heading">

    <div>

        <span class="page-eyebrow">MASTER DATA</span>

        <h1>Edit Kategori</h1>

        <p>Perbarui informasi kategori inventaris.</p>

    </div>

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
     FORM EDIT KATEGORI
====================================== -->

<section class="panel form-panel">

    <div class="panel-header">

        <div>

            <h3>Informasi Kategori</h3>

            <p>Ubah nama kategori sesuai kebutuhan.</p>

        </div>

        <div class="category-icon">

            <i data-lucide="pencil"></i>

        </div>

    </div>

    <form action="update.php"
        method="POST"
        class="crud-form">

        <!-- Token keamanan -->
        <input
            type="hidden"
            name="csrf_token"
            value="<?= e(csrfToken()); ?>">

        <!-- ID kategori yang akan diperbarui -->
        <input
            type="hidden"
            name="id"
            value="<?= (int) $category['id']; ?>">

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
                value="<?= e($oldName); ?>"
                minlength="2"
                maxlength="150"
                required
                autofocus>

            <small class="form-help">
                Perubahan akan diterapkan pada kategori terkait.
            </small>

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

<?php

require __DIR__ . '/../../includes/footer.php';

?>
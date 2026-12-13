<?php

// Autentikasi dan koneksi database
require_once '../../includes/auth.php';
requireRole('admin');

require_once '../../config/koneksi.php';

// Judul halaman dan menu aktif
$pageTitle = 'Tambah Barang';
$activeMenu = 'barang';

// Mengambil notifikasi
$flash = getFlash();

// Mengambil data kategori dari database
$categories = $conn->query(
    "SELECT * FROM categories ORDER BY category_name ASC"
);

include '../../includes/header.php';

?>

<!-- Judul halaman -->
<section class="page-heading">

    <div>
        <span class="page-eyebrow">MASTER DATA</span>
        <h1>Tambah Barang</h1>
        <p>Tambahkan data inventaris laboratorium.</p>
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


<!-- Form tambah barang -->
<section class="panel form-panel">

    <div class="panel-header">

        <div>
            <h3>Informasi Barang</h3>
            <p>Lengkapi data barang di bawah ini.</p>
        </div>

        <i data-lucide="package"></i>

    </div>

    <form action="store.php"
        method="POST"
        enctype="multipart/form-data"
        class="crud-form">

        <!-- Token keamanan -->
        <input type="hidden"
            name="csrf_token"
            value="<?= e(csrfToken()); ?>">


        <!-- Nama barang -->
        <div class="form-group">

            <label for="item_name">
                Nama Barang <span class="required">*</span>
            </label>

            <input type="text"
                id="item_name"
                name="item_name"
                placeholder="Masukkan nama barang"
                maxlength="255"
                required>

        </div>


        <!-- Nomor seri -->
        <div class="form-group">

            <label for="serial_number">
                Nomor Seri
            </label>

            <input type="text"
                id="serial_number"
                name="serial_number"
                placeholder="Contoh: PC-001"
                maxlength="150">

        </div>


        <!-- Kategori barang -->
        <div class="form-group">

            <label for="category_id">
                Kategori Barang <span class="required">*</span>
            </label>

            <select id="category_id"
                name="category_id"
                required>

                <option value="">Pilih Kategori</option>

                <?php while ($kategori = $categories->fetch_assoc()): ?>

                    <option value="<?= $kategori['id']; ?>">

                        <?= e($kategori['category_name']); ?>

                    </option>

                <?php endwhile; ?>

            </select>

        </div>


        <!-- Kondisi barang -->
        <div class="form-group">

            <label for="condition_status">
                Kondisi Barang <span class="required">*</span>
            </label>

            <select id="condition_status"
                name="condition_status"
                required>

                <option value="Baik">Baik</option>

                <option value="Rusak Ringan">
                    Rusak Ringan
                </option>

                <option value="Rusak Berat">
                    Rusak Berat
                </option>

            </select>

        </div>


        <!-- Foto barang -->
        <div class="form-group">

            <label for="item_photo">Foto Barang</label>

            <input type="file"
                id="item_photo"
                name="item_photo"
                accept="image/jpeg,image/png,image/webp">

            <small class="form-help">
                Format JPG, PNG, atau WEBP. Maksimal 2 MB.
            </small>

        </div>


        <!-- Tombol simpan dan batal -->
        <div class="form-actions">

            <a href="index.php" class="btn-secondary">
                Batal
            </a>

            <button type="submit" class="btn-primary">

                <i data-lucide="save"></i>

                Simpan Barang

            </button>

        </div>

    </form>

</section>

<?php include '../../includes/footer.php'; ?>
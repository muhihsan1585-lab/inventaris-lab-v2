<?php

// Autentikasi dan koneksi database
require_once '../../includes/auth.php';
requireRole('admin');

require_once '../../config/koneksi.php';

// Mengambil ID barang
$id = (int) ($_GET['id'] ?? 0);

// Mengambil data barang berdasarkan ID
$stmt = $conn->prepare(
    "SELECT * FROM items WHERE id = ?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$barang = $result->fetch_assoc();

// Jika barang tidak ditemukan
if (!$barang) {

    setFlash('error', 'Barang tidak ditemukan.');

    redirect('/admin/barang/index.php');
}

// Mengambil data kategori
$categories = $conn->query(
    "SELECT * FROM categories ORDER BY category_name ASC"
);

// Judul halaman dan menu aktif
$pageTitle = 'Edit Barang';
$activeMenu = 'barang';

// Mengambil notifikasi
$flash = getFlash();

include '../../includes/header.php';

?>

<!-- Judul halaman -->
<section class="page-heading">

    <div>
        <span class="page-eyebrow">MASTER DATA</span>
        <h1>Edit Barang</h1>
        <p>Perbarui informasi barang inventaris.</p>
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


<!-- Form edit barang -->
<section class="panel form-panel">

    <div class="panel-header">

        <div>
            <h3>Informasi Barang</h3>
            <p>Ubah data barang sesuai kebutuhan.</p>
        </div>

        <i data-lucide="pencil"></i>

    </div>

    <form action="update.php"
        method="POST"
        enctype="multipart/form-data"
        class="crud-form">

        <!-- Token keamanan -->
        <input type="hidden"
            name="csrf_token"
            value="<?= e(csrfToken()); ?>">

        <!-- ID barang -->
        <input type="hidden"
            name="id"
            value="<?= $barang['id']; ?>">


        <!-- Nama barang -->
        <div class="form-group">

            <label for="item_name">
                Nama Barang <span class="required">*</span>
            </label>

            <input type="text"
                id="item_name"
                name="item_name"
                value="<?= e($barang['item_name']); ?>"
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
                value="<?= e($barang['serial_number'] ?? ''); ?>"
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

                <?php while ($kategori = $categories->fetch_assoc()): ?>

                    <option value="<?= $kategori['id']; ?>"

                        <?php if ($kategori['id'] == $barang['category_id']) {
                            echo 'selected';
                        } ?>>

                        <?= e($kategori['category_name']); ?>

                    </option>

                <?php endwhile; ?>

            </select>

        </div>


        <!-- Kondisi barang -->
        <div class="form-group">

            <label for="condition_status">
                Kondisi Barang
            </label>

            <select id="condition_status"
                name="condition_status"
                required>

                <option value="Baik"
                    <?= $barang['condition_status'] == 'Baik' ? 'selected' : ''; ?>>
                    Baik
                </option>

                <option value="Rusak Ringan"
                    <?= $barang['condition_status'] == 'Rusak Ringan' ? 'selected' : ''; ?>>
                    Rusak Ringan
                </option>

                <option value="Rusak Berat"
                    <?= $barang['condition_status'] == 'Rusak Berat' ? 'selected' : ''; ?>>
                    Rusak Berat
                </option>

            </select>

        </div>


        <!-- Foto lama -->
        <div class="form-group">

            <label>Foto Saat Ini</label>

            <?php if (!empty($barang['item_photo'])): ?>

                <img src="../../assets/uploads/barang/<?= e($barang['item_photo']); ?>"
                    class="foto-edit"
                    alt="Foto barang">

            <?php else: ?>

                <div class="foto-kosong">
                    <i data-lucide="package"></i>
                </div>

                <small class="form-help">
                    Barang belum memiliki foto.
                </small>

            <?php endif; ?>

        </div>


        <!-- Ganti foto -->
        <div class="form-group">

            <label for="item_photo">
                Ganti Foto Barang
            </label>

            <input type="file"
                id="item_photo"
                name="item_photo"
                accept="image/jpeg,image/png,image/webp">

            <small class="form-help">
                Kosongkan apabila tidak ingin mengganti foto.
                Maksimal 2 MB.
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

<?php include '../../includes/footer.php'; ?>
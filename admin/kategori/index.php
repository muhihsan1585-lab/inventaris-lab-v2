<?php

// ========================================
// 1. AUTENTIKASI DAN KONEKSI DATABASE
// ========================================

require_once __DIR__ . '/../../includes/auth.php';

// Membatasi akses hanya untuk admin
requireRole('admin');

require_once __DIR__ . '/../../config/koneksi.php';

// Menentukan judul halaman dan menu aktif
$pageTitle = 'Kategori Barang';
$activeMenu = 'kategori';


// ========================================
// 2. MENGAMBIL NOTIFIKASI
// ========================================

$flash = getFlash();


// ========================================
// 3. MENGAMBIL KEYWORD PENCARIAN
// ========================================

$search = trim((string) ($_GET['search'] ?? ''));


// ========================================
// 4. QUERY DATA KATEGORI
// ========================================

// Mengambil kategori beserta jumlah barang
// LEFT JOIN tetap menampilkan kategori
// meskipun belum memiliki barang

$sql = "SELECT
            categories.id,
            categories.category_name,
            COUNT(items.id) AS total_items
        FROM categories
        LEFT JOIN items
            ON categories.id = items.category_id
        WHERE categories.category_name LIKE ?
        GROUP BY categories.id, categories.category_name
        ORDER BY categories.id DESC";

// Menambahkan wildcard untuk pencarian
$keyword = '%' . $search . '%';

// Menyiapkan dan menjalankan query
$stmt = $conn->prepare($sql);
$stmt->bind_param('s', $keyword);
$stmt->execute();

// Mengambil hasil query
$categories = $stmt->get_result();

// Menghitung jumlah kategori yang ditampilkan
$totalCategories = $categories->num_rows;


// Memanggil layout header
require __DIR__ . '/../../includes/header.php';

?>

<!-- =====================================
     JUDUL HALAMAN
====================================== -->

<section class="page-heading">

    <div>

        <span class="page-eyebrow">MASTER DATA</span>

        <h1>Kategori Barang</h1>

        <p>
            Kelola pengelompokan inventaris laboratorium.
        </p>

    </div>

    <!-- Tombol tambah kategori -->
    <a href="create.php" class="btn-primary">

        <i data-lucide="plus"></i>

        Tambah Kategori

    </a>

</section>


<!-- =====================================
     NOTIFIKASI
====================================== -->

<?php if ($flash): ?>

    <div class="notification <?= $flash['type'] === 'success'
                                    ? 'success'
                                    : 'error'; ?>"
        role="status">

        <i data-lucide="<?= $flash['type'] === 'success'
                            ? 'circle-check'
                            : 'circle-alert'; ?>">
        </i>

        <span><?= e($flash['message']); ?></span>

        <!-- Tombol menutup notifikasi -->
        <button type="button"
            class="notification-close"
            aria-label="Tutup notifikasi"
            onclick="this.parentElement.remove()">

            <i data-lucide="x"></i>

        </button>

    </div>

<?php endif; ?>


<!-- =====================================
     PANEL DAFTAR KATEGORI
====================================== -->

<section class="panel">

    <div class="panel-header table-toolbar">

        <div>

            <h3>Daftar Kategori</h3>

            <p>
                <?= $totalCategories; ?> kategori ditampilkan
            </p>

        </div>

        <!-- Form pencarian kategori -->
        <form method="GET" class="search-form">

            <div class="search-box">

                <i data-lucide="search"></i>

                <input
                    type="text"
                    name="search"
                    placeholder="Cari kategori..."
                    aria-label="Cari kategori"
                    value="<?= e($search); ?>">

                <!-- Tombol reset pencarian -->
                <?php if ($search !== ''): ?>

                    <a href="index.php"
                        class="search-clear"
                        title="Reset pencarian"
                        aria-label="Reset pencarian">

                        <i data-lucide="x"></i>

                    </a>

                <?php endif; ?>

            </div>

            <button type="submit" class="btn-primary">
                Cari
            </button>

        </form>

    </div>


    <!-- =================================
         TABEL KATEGORI
    ================================== -->

    <div class="table-responsive">

        <table class="data-table">

            <thead>

                <tr>
                    <th>No.</th>
                    <th>Nama Kategori</th>
                    <th>Jumlah Barang</th>
                    <th>Aksi</th>
                </tr>

            </thead>

            <tbody>

                <?php if ($categories->num_rows > 0): ?>

                    <?php $no = 1; ?>

                    <!-- Perulangan data kategori -->
                    <?php while ($category = $categories->fetch_assoc()): ?>

                        <tr>

                            <!-- Nomor urut -->
                            <td><?= $no++; ?></td>

                            <!-- Nama kategori -->
                            <td>

                                <div class="category-info">

                                    <div class="category-icon">

                                        <i data-lucide="layers"></i>

                                    </div>

                                    <strong>
                                        <?= e($category['category_name']); ?>
                                    </strong>

                                </div>

                            </td>

                            <!-- Jumlah barang pada kategori -->
                            <td>

                                <span class="count-label">

                                    <?= (int) $category['total_items']; ?>
                                    barang

                                </span>

                            </td>


                            <!-- =================================
                                 TOMBOL AKSI
                            ================================== -->

                            <td>

                                <div class="action-buttons">

                                    <!-- Tombol edit menggunakan icon -->
                                    <a href="edit.php?id=<?= (int) $category['id']; ?>"
                                        class="btn-icon btn-edit"
                                        title="Edit kategori"
                                        aria-label="Edit kategori">

                                        <i data-lucide="pencil"></i>

                                    </a>

                                    <!-- Tombol hapus menggunakan icon -->
                                    <form action="delete.php"
                                        method="POST"
                                        onsubmit="return confirmDelete(this)">

                                        <!-- Token keamanan -->
                                        <input
                                            type="hidden"
                                            name="csrf_token"
                                            value="<?= e(csrfToken()); ?>">

                                        <!-- ID kategori -->
                                        <input
                                            type="hidden"
                                            name="id"
                                            value="<?= (int) $category['id']; ?>">

                                        <button
                                            type="submit"
                                            class="btn-icon btn-delete"
                                            title="Hapus kategori"
                                            aria-label="Hapus kategori"
                                            <?= (int) $category['total_items'] > 0
                                                ? 'disabled'
                                                : ''; ?>>

                                            <i data-lucide="trash-2"></i>

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <!-- Tampilan ketika data kosong -->
                    <tr>

                        <td colspan="4">

                            <div class="empty-state">

                                <i data-lucide="layers"></i>

                                <h4>
                                    <?= $search !== ''
                                        ? 'Kategori tidak ditemukan'
                                        : 'Belum ada kategori'; ?>
                                </h4>

                                <p>
                                    <?= $search !== ''
                                        ? 'Coba gunakan kata kunci lainnya.'
                                        : 'Tambahkan kategori barang terlebih dahulu.'; ?>
                                </p>

                            </div>

                        </td>

                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</section>


<!-- =====================================
     MODAL KONFIRMASI HAPUS
====================================== -->

<dialog id="deleteModal" class="modal">

    <div class="modal-icon danger">

        <i data-lucide="trash-2"></i>

    </div>

    <h3>Hapus kategori?</h3>

    <p>
        Kategori yang dihapus tidak dapat dikembalikan.
        Apakah Anda yakin ingin melanjutkan?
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
    // Menyimpan form yang akan dikirim
    let selectedDeleteForm = null;

    // Menampilkan modal konfirmasi hapus
    function confirmDelete(form) {

        selectedDeleteForm = form;

        document.getElementById('deleteModal').showModal();

        // Mencegah form langsung dikirim
        return false;
    }

    // Menutup modal konfirmasi
    function closeDeleteModal() {

        document.getElementById('deleteModal').close();

        selectedDeleteForm = null;
    }

    // Mengirim form setelah pengguna menyetujui
    function submitDelete() {

        if (selectedDeleteForm) {
            selectedDeleteForm.submit();
        }
    }
</script>

<?php

// Memanggil layout footer
require __DIR__ . '/../../includes/footer.php';

?>
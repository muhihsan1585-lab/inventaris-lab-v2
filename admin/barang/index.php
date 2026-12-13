<?php

// Memanggil autentikasi dan koneksi database
require_once '../../includes/auth.php';
requireRole('admin');

require_once '../../config/koneksi.php';

// Judul halaman dan menu aktif
$pageTitle = 'Data Inventaris';
$activeMenu = 'barang';

// Mengambil notifikasi
$flash = getFlash();

// Mengambil kata kunci pencarian
$search = trim($_GET['search'] ?? '');
$keyword = "%" . $search . "%";

// Mengambil data barang dan nama kategorinya
$query = "SELECT items.*, categories.category_name
          FROM items
          LEFT JOIN categories
          ON items.category_id = categories.id
          WHERE items.item_name LIKE ?
          OR items.serial_number LIKE ?
          ORDER BY items.id DESC";

// Menjalankan query pencarian
$stmt = $conn->prepare($query);
$stmt->bind_param("ss", $keyword, $keyword);
$stmt->execute();

$result = $stmt->get_result();

// Memanggil header
include '../../includes/header.php';

?>

<!-- Judul halaman -->
<section class="page-heading">

    <div>
        <span class="page-eyebrow">MASTER DATA</span>
        <h1>Data Inventaris</h1>
        <p>Kelola seluruh barang inventaris laboratorium.</p>
    </div>

    <a href="create.php" class="btn-primary">
        <i data-lucide="plus"></i>
        Tambah Barang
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


<!-- Panel data barang -->
<section class="panel">

    <div class="panel-header table-toolbar">

        <div>
            <h3>Daftar Inventaris</h3>
            <p><?= $result->num_rows; ?> barang ditampilkan</p>
        </div>

        <!-- Form pencarian -->
        <form method="GET" class="search-form">

            <div class="search-box">

                <i data-lucide="search"></i>

                <input type="text"
                    name="search"
                    placeholder="Cari barang..."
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


    <!-- Tabel barang -->
    <div class="table-responsive">

        <table class="data-table">

            <thead>
                <tr>
                    <th>No.</th>
                    <th>Foto</th>
                    <th>Nama Barang</th>
                    <th>Nomor Seri</th>
                    <th>Kategori</th>
                    <th>Kondisi</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                <?php if ($result->num_rows > 0): ?>

                    <?php $no = 1; ?>

                    <?php while ($barang = $result->fetch_assoc()): ?>

                        <tr>

                            <td><?= $no++; ?></td>

                            <!-- Menampilkan foto barang -->
                            <td>

                                <?php if (!empty($barang['item_photo'])): ?>

                                    <img
                                        src="../../assets/uploads/barang/<?= e($barang['item_photo']); ?>"
                                        class="foto-barang"
                                        alt="Foto barang">

                                <?php else: ?>

                                    <div class="foto-kosong">
                                        <i data-lucide="package"></i>
                                    </div>

                                <?php endif; ?>

                            </td>

                            <!-- Nama barang -->
                            <td>
                                <strong>
                                    <?= e($barang['item_name']); ?>
                                </strong>
                            </td>

                            <!-- Nomor seri -->
                            <td>
                                <?= e($barang['serial_number'] ?: '-'); ?>
                            </td>

                            <!-- Kategori -->
                            <td>
                                <?= e($barang['category_name']); ?>
                            </td>

                            <!-- Kondisi barang -->
                            <td>

                                <?php if ($barang['condition_status'] == 'Baik'): ?>

                                    <span class="kondisi baik">
                                        Baik
                                    </span>

                                <?php elseif ($barang['condition_status'] == 'Rusak Ringan'): ?>

                                    <span class="kondisi ringan">
                                        Rusak Ringan
                                    </span>

                                <?php else: ?>

                                    <span class="kondisi berat">
                                        Rusak Berat
                                    </span>

                                <?php endif; ?>

                            </td>

                            <!-- Tombol aksi -->
                            <td>

                                <div class="action-buttons">

                                    <!-- Detail barang -->
                                    <a href="detail.php?id=<?= $barang['id']; ?>"
                                        class="btn-icon btn-detail"
                                        title="Detail barang">

                                        <i data-lucide="eye"></i>

                                    </a>

                                    <!-- Edit barang -->
                                    <a href="edit.php?id=<?= $barang['id']; ?>"
                                        class="btn-icon btn-edit"
                                        title="Edit barang">

                                        <i data-lucide="pencil"></i>

                                    </a>

                                    <!-- Hapus barang -->
                                    <form action="delete.php"
                                        method="POST"
                                        onsubmit="return confirmDelete(this)">

                                        <input type="hidden"
                                            name="csrf_token"
                                            value="<?= e(csrfToken()); ?>">

                                        <input type="hidden"
                                            name="id"
                                            value="<?= $barang['id']; ?>">

                                        <button type="submit"
                                            class="btn-icon btn-delete"
                                            title="Hapus barang">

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

                                <i data-lucide="package-open"></i>

                                <h4>Data barang tidak ditemukan</h4>

                                <p>Silakan tambahkan barang terlebih dahulu.</p>

                            </div>

                        </td>

                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</section>

<!-- Modal konfirmasi hapus barang -->
<dialog id="deleteModal" class="modal">

    <div class="modal-icon danger">
        <i data-lucide="trash-2"></i>
    </div>

    <h3>Hapus Barang?</h3>

    <p>
        Apakah kamu yakin ingin menghapus barang ini?
        Data dan foto barang yang dihapus tidak dapat dikembalikan.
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
    // Menyimpan form barang yang akan dihapus
    let selectedDeleteForm = null;

    // Membuka modal konfirmasi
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

    // Mengirim form hapus barang
    function submitDelete() {

        if (selectedDeleteForm) {

            selectedDeleteForm.submit();
        }
    }
</script>

<?php include '../../includes/footer.php'; ?>
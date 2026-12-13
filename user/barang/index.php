<?php

// Autentikasi dan koneksi database
require_once '../../includes/auth.php';
requireRole('user');

require_once '../../config/koneksi.php';

// Judul halaman dan menu aktif
$pageTitle = 'Inventaris Barang';
$activeMenu = 'barang';

$flash = getFlash();

// Mengambil kata kunci pencarian
$search = trim($_GET['search'] ?? '');
$keyword = "%" . $search . "%";

// Mengambil data barang dan kategori
$stmt = $conn->prepare(
    "SELECT items.*, categories.category_name
     FROM items
     LEFT JOIN categories
     ON items.category_id = categories.id
     WHERE items.item_name LIKE ?
     OR items.serial_number LIKE ?
     OR categories.category_name LIKE ?
     ORDER BY items.id DESC"
);

$stmt->bind_param("sss", $keyword, $keyword, $keyword);
$stmt->execute();

$result = $stmt->get_result();

include '../../includes/header.php';

?>

<!-- Judul halaman -->
<section class="page-heading">

    <div>

        <span class="page-eyebrow">
            INVENTARIS LABORATORIUM
        </span>

        <h1>Inventaris Barang</h1>

        <p>Lihat informasi dan kondisi barang laboratorium.</p>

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


<!-- Panel daftar barang -->
<section class="panel">

    <div class="panel-header table-toolbar">

        <div>

            <h3>Daftar Barang</h3>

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

                            <!-- Foto barang -->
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
                                        title="Detail barang"
                                        aria-label="Detail barang">

                                        <i data-lucide="eye"></i>

                                    </a>

                                    <!-- Laporkan barang -->
                                    <a href="../pengaduan/create.php?item_id=<?= $barang['id']; ?>"
                                        class="btn-icon btn-report"
                                        title="Laporkan barang"
                                        aria-label="Laporkan barang">

                                        <i data-lucide="message-square-plus"></i>

                                    </a>

                                </div>

                            </td>

                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>

                        <td colspan="7">

                            <div class="empty-state">

                                <i data-lucide="package-search"></i>

                                <h4>Barang tidak ditemukan</h4>

                                <p>Coba gunakan kata kunci lainnya.</p>

                            </div>

                        </td>

                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</section>

<?php include '../../includes/footer.php'; ?>
<?php

// Autentikasi dan koneksi database
require_once '../../includes/auth.php';
requireRole('user');

require_once '../../config/koneksi.php';

// Mengambil ID barang
$id = (int) ($_GET['id'] ?? 0);

// Mengambil informasi barang
$stmt = $conn->prepare(
    "SELECT items.*, categories.category_name
     FROM items
     LEFT JOIN categories
     ON items.category_id = categories.id
     WHERE items.id = ?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$barang = $stmt->get_result()->fetch_assoc();

// Jika barang tidak ditemukan
if (!$barang) {

    setFlash('error', 'Barang tidak ditemukan.');

    redirect('/user/barang/index.php');
}

// Judul halaman dan menu aktif
$pageTitle = 'Detail Barang';
$activeMenu = 'barang';

include '../../includes/header.php';

?>

<!-- Judul halaman -->
<section class="page-heading">

    <div>

        <span class="page-eyebrow">
            INVENTARIS LABORATORIUM
        </span>

        <h1>Detail Barang</h1>

        <p>Informasi lengkap barang laboratorium.</p>

    </div>

    <a href="index.php" class="btn-secondary">

        <i data-lucide="arrow-left"></i>

        Kembali

    </a>

</section>


<!-- Panel detail barang -->
<section class="panel">

    <div class="panel-header">

        <div>

            <h3>Informasi Barang</h3>

            <p>Detail data inventaris laboratorium.</p>

        </div>

        <i data-lucide="package"></i>

    </div>

    <div class="detail-barang">

        <!-- Foto barang -->
        <div class="detail-foto">

            <?php if (!empty($barang['item_photo'])): ?>

                <img
                    src="../../assets/uploads/barang/<?= e($barang['item_photo']); ?>"
                    alt="Foto barang">

            <?php else: ?>

                <div class="detail-foto-kosong">

                    <i data-lucide="package"></i>

                    <p>Tidak ada foto barang</p>

                </div>

            <?php endif; ?>

        </div>


        <!-- Informasi barang -->
        <div class="detail-info">

            <h2><?= e($barang['item_name']); ?></h2>

            <!-- Nomor seri -->
            <div class="detail-item">

                <span>Nomor Seri</span>

                <strong>

                    <?= e($barang['serial_number'] ?: '-'); ?>

                </strong>

            </div>

            <!-- Kategori -->
            <div class="detail-item">

                <span>Kategori</span>

                <strong>

                    <?= e($barang['category_name']); ?>

                </strong>

            </div>

            <!-- Kondisi barang -->
            <div class="detail-item">

                <span>Kondisi Barang</span>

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

            </div>

            <!-- Tanggal ditambahkan -->
            <div class="detail-item">

                <span>Tanggal Ditambahkan</span>

                <strong>

                    <?= date(
                        'd/m/Y',
                        strtotime($barang['created_at'])
                    ); ?>

                </strong>

            </div>


            <!-- Informasi pengaduan -->
            <div class="report-information">

                <i data-lucide="info"></i>

                <div>

                    <strong>Barang mengalami masalah?</strong>

                    <p>
                        Laporkan permasalahan barang agar
                        dapat segera ditangani oleh admin.
                    </p>

                </div>

            </div>


            <!-- Tombol pengaduan -->
            <div class="detail-actions">

                <a href="../pengaduan/create.php?item_id=<?= $barang['id']; ?>"
                    class="btn-primary">

                    <i data-lucide="message-square-plus"></i>

                    Laporkan Barang

                </a>

            </div>

        </div>

    </div>

</section>

<?php include '../../includes/footer.php'; ?>
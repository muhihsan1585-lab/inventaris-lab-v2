<?php

// Autentikasi dan koneksi database
require_once '../../includes/auth.php';
requireRole('user');

require_once '../../config/koneksi.php';

// Mengambil ID pengaduan dan pengguna
$id = (int) ($_GET['id'] ?? 0);
$userId = (int) $_SESSION['user_id'];

// Mengambil detail pengaduan milik sendiri
$stmt = $conn->prepare(
    "SELECT complaints.*,
            users.username,
            items.item_name,
            items.serial_number,
            items.condition_status
     FROM complaints
     JOIN users ON complaints.user_id = users.id
     JOIN items ON complaints.item_id = items.id
     WHERE complaints.id = ?
     AND complaints.user_id = ?"
);

$stmt->bind_param("ii", $id, $userId);
$stmt->execute();

$pengaduan = $stmt->get_result()->fetch_assoc();

// Jika pengaduan tidak ditemukan
if (!$pengaduan) {

    setFlash('error', 'Pengaduan tidak ditemukan.');

    redirect('/user/pengaduan/index.php');
}

// Judul halaman dan menu aktif
$pageTitle = 'Detail Pengaduan';
$activeMenu = 'pengaduan';

include '../../includes/header.php';

?>

<!-- Judul halaman -->
<section class="page-heading">

    <div>

        <span class="page-eyebrow">PENGADUAN BARANG</span>

        <h1>Detail Pengaduan</h1>

        <p>Informasi dan perkembangan pengaduan kamu.</p>

    </div>

    <a href="index.php" class="btn-secondary">

        <i data-lucide="arrow-left"></i>

        Kembali

    </a>

</section>


<!-- Informasi pengaduan -->
<section class="panel">

    <div class="panel-header">

        <div>

            <h3>Informasi Pengaduan</h3>

            <p>Detail laporan yang telah dikirim.</p>

        </div>

        <span class="complaint-status <?= e(strtolower($pengaduan['status'])); ?>">

            <?= e($pengaduan['status']); ?>

        </span>

    </div>

    <div class="complaint-detail">

        <div class="detail-item">

            <span>Nama Pelapor</span>

            <strong><?= e($pengaduan['username']); ?></strong>

        </div>

        <div class="detail-item">

            <span>Nama Barang</span>

            <strong><?= e($pengaduan['item_name']); ?></strong>

        </div>

        <div class="detail-item">

            <span>Nomor Seri</span>

            <strong>

                <?= e($pengaduan['serial_number'] ?: '-'); ?>

            </strong>

        </div>

        <div class="detail-item">

            <span>Kondisi Barang Saat Ini</span>

            <?php if ($pengaduan['condition_status'] == 'Baik'): ?>

                <span class="kondisi baik">Baik</span>

            <?php elseif ($pengaduan['condition_status'] == 'Rusak Ringan'): ?>

                <span class="kondisi ringan">Rusak Ringan</span>

            <?php else: ?>

                <span class="kondisi berat">Rusak Berat</span>

            <?php endif; ?>

        </div>

        <div class="detail-item">

            <span>Tanggal Pengaduan</span>

            <strong>

                <?= date(
                    'd/m/Y H:i',
                    strtotime($pengaduan['created_at'])
                ); ?>

            </strong>

        </div>

        <div class="complaint-message">

            <h4>Isi Pengaduan</h4>

            <div class="complaint-message-box">

                <?= nl2br(e($pengaduan['complaint_text'])); ?>

            </div>

        </div>

    </div>

</section>


<!-- Perkembangan pengaduan -->
<section class="panel complaint-update-panel">

    <div class="panel-header">

        <div>

            <h3>Perkembangan Pengaduan</h3>

            <p>Pantau status penanganan laporan kamu.</p>

        </div>

        <i data-lucide="clipboard-check"></i>

    </div>

    <div class="complaint-detail">

        <div class="report-information">

            <?php if ($pengaduan['status'] == 'Menunggu'): ?>

                <i data-lucide="clock"></i>

                <div>

                    <strong>Menunggu Penanganan</strong>

                    <p>
                        Pengaduan telah dikirim dan sedang
                        menunggu pemeriksaan dari admin.
                    </p>

                </div>

            <?php elseif ($pengaduan['status'] == 'Diproses'): ?>

                <i data-lucide="loader"></i>

                <div>

                    <strong>Sedang Diproses</strong>

                    <p>
                        Pengaduan sedang dalam proses
                        penanganan oleh admin.
                    </p>

                </div>

            <?php else: ?>

                <i data-lucide="circle-check"></i>

                <div>

                    <strong>Pengaduan Selesai</strong>

                    <p>
                        Admin telah menandai pengaduan
                        kamu sebagai selesai.
                    </p>

                </div>

            <?php endif; ?>

        </div>

    </div>

</section>

<?php include '../../includes/footer.php'; ?>
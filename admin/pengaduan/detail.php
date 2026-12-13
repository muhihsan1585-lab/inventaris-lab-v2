<?php

// Autentikasi dan koneksi database
require_once '../../includes/auth.php';
requireRole('admin');

require_once '../../config/koneksi.php';

// Mengambil ID pengaduan
$id = (int) ($_GET['id'] ?? 0);

// Mengambil data pengaduan
$stmt = $conn->prepare(
    "SELECT complaints.*,
            users.username,
            items.item_name,
            items.serial_number,
            items.condition_status
     FROM complaints
     JOIN users ON complaints.user_id = users.id
     JOIN items ON complaints.item_id = items.id
     WHERE complaints.id = ?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$pengaduan = $stmt->get_result()->fetch_assoc();

// Jika pengaduan tidak ditemukan
if (!$pengaduan) {

    setFlash('error', 'Pengaduan tidak ditemukan.');

    redirect('/admin/pengaduan/index.php');
}

// Judul halaman dan menu aktif
$pageTitle = 'Detail Pengaduan';
$activeMenu = 'pengaduan';

$flash = getFlash();

include '../../includes/header.php';

?>

<!-- Judul halaman -->
<section class="page-heading">

    <div>

        <span class="page-eyebrow">MANAJEMEN PENGADUAN</span>

        <h1>Detail Pengaduan</h1>

        <p>Informasi laporan permasalahan barang.</p>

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


<!-- Informasi pengaduan -->
<section class="panel">

    <div class="panel-header">

        <div>

            <h3>Informasi Pengaduan</h3>

            <p>Detail laporan yang dikirim pengguna.</p>

        </div>

        <!-- Status pengaduan -->
        <span class="complaint-status <?= strtolower($pengaduan['status']); ?>">

            <?= e($pengaduan['status']); ?>

        </span>

    </div>


    <div class="complaint-detail">

        <!-- Nama pelapor -->
        <div class="detail-item">

            <span>Nama Pelapor</span>

            <strong>
                <?= e($pengaduan['username']); ?>
            </strong>

        </div>

        <!-- Nama barang -->
        <div class="detail-item">

            <span>Nama Barang</span>

            <strong>
                <?= e($pengaduan['item_name']); ?>
            </strong>

        </div>

        <!-- Nomor seri -->
        <div class="detail-item">

            <span>Nomor Seri</span>

            <strong>
                <?= e($pengaduan['serial_number'] ?: '-'); ?>
            </strong>

        </div>

        <!-- Kondisi barang -->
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

        <!-- Tanggal pengaduan -->
        <div class="detail-item">

            <span>Tanggal Pengaduan</span>

            <strong>

                <?= date(
                    'd/m/Y H:i',
                    strtotime($pengaduan['created_at'])
                ); ?>

            </strong>

        </div>

        <!-- Isi pengaduan -->
        <div class="complaint-message">

            <h4>Isi Pengaduan</h4>

            <div class="complaint-message-box">

                <?= nl2br(e($pengaduan['complaint_text'])); ?>

            </div>

        </div>

    </div>

</section>


<!-- Panel update status -->
<section class="panel complaint-update-panel">

    <div class="panel-header">

        <div>

            <h3>Perbarui Status Pengaduan</h3>

            <p>Ubah status sesuai perkembangan penanganan.</p>

        </div>

        <i data-lucide="clipboard-check"></i>

    </div>

    <form action="update.php"
        method="POST"
        class="crud-form">

        <!-- Token keamanan -->
        <input type="hidden"
            name="csrf_token"
            value="<?= e(csrfToken()); ?>">

        <!-- ID pengaduan -->
        <input type="hidden"
            name="id"
            value="<?= $pengaduan['id']; ?>">

        <!-- Pilihan status -->
        <div class="form-group">

            <label for="status">Status Pengaduan</label>

            <select name="status" id="status" required>

                <option value="Menunggu"
                    <?= $pengaduan['status'] == 'Menunggu' ? 'selected' : ''; ?>>

                    Menunggu

                </option>

                <option value="Diproses"
                    <?= $pengaduan['status'] == 'Diproses' ? 'selected' : ''; ?>>

                    Diproses

                </option>

                <option value="Selesai"
                    <?= $pengaduan['status'] == 'Selesai' ? 'selected' : ''; ?>>

                    Selesai

                </option>

            </select>

            <small class="form-help">

                Pilih status sesuai perkembangan pengaduan.

            </small>

        </div>

        <!-- Tombol simpan -->
        <div class="form-actions">

            <button type="submit" class="btn-primary">

                <i data-lucide="save"></i>

                Simpan Status

            </button>

        </div>

    </form>

</section>

<?php include '../../includes/footer.php'; ?>
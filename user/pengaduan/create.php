<?php

// Autentikasi dan koneksi database
require_once '../../includes/auth.php';
requireRole('user');

require_once '../../config/koneksi.php';

// Judul halaman dan menu aktif
$pageTitle = 'Buat Pengaduan';
$activeMenu = 'pengaduan';

$flash = getFlash();

// Mengambil ID barang dari halaman inventaris
$itemId = (int) ($_GET['item_id'] ?? 0);

// Mengambil seluruh data barang
$items = $conn->query(
    "SELECT id, item_name, serial_number
     FROM items
     ORDER BY item_name ASC"
);

include '../../includes/header.php';

?>

<!-- Judul halaman -->
<section class="page-heading">

    <div>

        <span class="page-eyebrow">PENGADUAN BARANG</span>

        <h1>Buat Pengaduan</h1>

        <p>Laporkan permasalahan barang laboratorium.</p>

    </div>

    <a href="../barang/index.php" class="btn-secondary">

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


<!-- Form pengaduan -->
<section class="panel form-panel">

    <div class="panel-header">

        <div>

            <h3>Form Pengaduan</h3>

            <p>Lengkapi informasi pengaduan di bawah ini.</p>

        </div>

    </div>

    <form action="store.php"
        method="POST"
        class="crud-form">

        <!-- Token keamanan -->
        <input type="hidden"
            name="csrf_token"
            value="<?= e(csrfToken()); ?>">

        <!-- Nama pelapor -->
        <div class="form-group">

            <label>Nama Pelapor</label>

            <input type="text"
                value="<?= e($_SESSION['username']); ?>"
                readonly>

        </div>

        <!-- Pilihan barang -->
        <div class="form-group">

            <label for="item_id">

                Pilih Barang <span class="required">*</span>

            </label>

            <select name="item_id" id="item_id" required>

                <option value="">-- Pilih Barang --</option>

                <?php while ($barang = $items->fetch_assoc()): ?>

                    <option value="<?= $barang['id']; ?>"
                        <?= $itemId == $barang['id'] ? 'selected' : ''; ?>>

                        <?= e($barang['item_name']); ?>

                        (<?= e($barang['serial_number'] ?: '-'); ?>)

                    </option>

                <?php endwhile; ?>

            </select>

        </div>

        <!-- Isi pengaduan -->
        <div class="form-group">

            <label for="complaint_text">

                Isi Pengaduan <span class="required">*</span>

            </label>

            <textarea name="complaint_text"
                id="complaint_text"
                rows="6"
                minlength="10"
                maxlength="1000"
                placeholder="Jelaskan permasalahan barang..."
                required></textarea>

            <small class="form-help">

                Minimal 10 karakter dan maksimal 1000 karakter.

            </small>

        </div>

        <!-- Informasi pengaduan -->
        <div class="report-information">

            <i data-lucide="info"></i>

            <div>

                <strong>Informasi Pengaduan</strong>

                <p>
                    Pengaduan yang dikirim akan diperiksa oleh admin
                    dengan status awal Menunggu.
                </p>

            </div>

        </div>

        <!-- Tombol aksi -->
        <div class="form-actions">

            <a href="index.php" class="btn-secondary">
                Batal
            </a>

            <button type="submit" class="btn-primary">

                <i data-lucide="send"></i>

                Kirim Pengaduan

            </button>

        </div>

    </form>

</section>

<?php include '../../includes/footer.php'; ?>
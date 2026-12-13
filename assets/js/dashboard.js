// Menjalankan program setelah HTML selesai dimuat
document.addEventListener('DOMContentLoaded', function () {

    // Mengambil elemen yang dibutuhkan
    const body = document.body;
    const menuToggle = document.getElementById('menuToggle');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');

    // Memeriksa apakah elemen tersedia
    if (!menuToggle || !sidebar || !overlay) {
        return;
    }

    // Fungsi untuk mengetahui ukuran layar mobile
    function isMobile() {
        return window.innerWidth <= 768;
    }

    // Fungsi untuk memperbarui status tombol dan sidebar
    function updateSidebarState() {

        const isOpen = isMobile()
            ? body.classList.contains('sidebar-open')
            : !body.classList.contains('sidebar-collapsed');

        menuToggle.setAttribute('aria-expanded', isOpen);

        // Mencegah menu tersembunyi menerima fokus keyboard
        sidebar.inert = !isOpen;
    }

    // Mengambil pengaturan sidebar yang tersimpan
    if (!isMobile()) {

        const savedState = localStorage.getItem('sidebarCollapsed');

        if (savedState === 'true') {
            body.classList.add('sidebar-collapsed');
        }
    }

    updateSidebarState();

    // Menangani klik tombol menu
    menuToggle.addEventListener('click', function () {

        if (isMobile()) {

            // Membuka atau menutup sidebar pada HP
            body.classList.toggle('sidebar-open');

        } else {

            // Membuka atau menutup sidebar pada desktop
            body.classList.toggle('sidebar-collapsed');

            // Menyimpan kondisi sidebar
            localStorage.setItem(
                'sidebarCollapsed',
                body.classList.contains('sidebar-collapsed')
            );
        }

        updateSidebarState();
    });

    // Menutup sidebar ketika overlay diklik
    overlay.addEventListener('click', function () {

        body.classList.remove('sidebar-open');

        updateSidebarState();
    });

    // Menutup sidebar mobile menggunakan tombol Escape
    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape' && isMobile()) {

            body.classList.remove('sidebar-open');

            updateSidebarState();

            menuToggle.focus();
        }
    });

    // Menyesuaikan sidebar ketika ukuran layar berubah
    window.addEventListener('resize', function () {

        if (!isMobile()) {

            body.classList.remove('sidebar-open');

            body.classList.toggle(
                'sidebar-collapsed',
                localStorage.getItem('sidebarCollapsed') === 'true'
            );

        } else {

            body.classList.remove('sidebar-collapsed');
        }

        updateSidebarState();
    });

});
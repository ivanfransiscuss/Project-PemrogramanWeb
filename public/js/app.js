document.addEventListener('DOMContentLoaded', function () {
    // 1. Toggle buka/tutup sidebar untuk layar kecil
    const tombolSidebar = document.getElementById('btn-toggle-sidebar');
    const sidebar = document.getElementById('app-sidebar');
    const overlay = document.getElementById('sidebar-overlay');

    function tutupSidebar() {
        if (!sidebar || !overlay) {
            return;
        }
        sidebar.classList.remove('terbuka');
        overlay.classList.remove('aktif');
        if (tombolSidebar) {
            tombolSidebar.setAttribute('aria-expanded', 'false');
        }
    }

    function bukaAtauTutupSidebar() {
        if (!sidebar || !overlay) {
            return;
        }
        const sedangTerbuka = sidebar.classList.toggle('terbuka');
        overlay.classList.toggle('aktif', sedangTerbuka);
        if (tombolSidebar) {
            tombolSidebar.setAttribute('aria-expanded', sedangTerbuka ? 'true' : 'false');
        }
    }

    if (tombolSidebar) {
        tombolSidebar.addEventListener('click', bukaAtauTutupSidebar);
    }

    if (overlay) {
        overlay.addEventListener('click', tutupSidebar);
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            tutupSidebar();
        }
    });

    // 2. Tombol tutup pesan notifikasi (alert)
    const tombolTutupAlert = document.querySelectorAll('.alert-close');
    tombolTutupAlert.forEach(function (tombol) {
        tombol.addEventListener('click', function () {
            const kotakAlert = tombol.closest('.alert');
            if (kotakAlert) {
                kotakAlert.remove();
            }
        });
    });

    // 3. Fungsi tampil/sembunyi kata sandi (toggle password)
    const tombolTogglePassword = document.querySelectorAll('[data-toggle-password]');
    tombolTogglePassword.forEach(function (tombol) {
        tombol.addEventListener('click', function () {
            const targetId = tombol.getAttribute('data-toggle-password');
            const inputPassword = document.getElementById(targetId);

            if (!inputPassword) {
                return;
            }

            if (inputPassword.type === 'password') {
                inputPassword.type = 'text';
                tombol.textContent = 'Sembunyikan';
                tombol.setAttribute('aria-pressed', 'true');
            } else {
                inputPassword.type = 'password';
                tombol.textContent = 'Lihat';
                tombol.setAttribute('aria-pressed', 'false');
            }
        });
    });

    // 4. Konfirmasi sebelum aksi hapus atau aksi sensitif dijalankan
    const formKonfirmasi = document.querySelectorAll('form[data-konfirmasi]');
    formKonfirmasi.forEach(function (form) {
        form.addEventListener('submit', function (event) {
            const pesan = form.getAttribute('data-konfirmasi') || 'Apakah Anda yakin ingin melanjutkan tindakan ini?';
            if (!window.confirm(pesan)) {
                event.preventDefault();
            }
        });
    });

    const aksiKonfirmasi = document.querySelectorAll('[data-konfirmasi]:not(form)');
    aksiKonfirmasi.forEach(function (elemen) {
        elemen.addEventListener('click', function (event) {
            const pesan = elemen.getAttribute('data-konfirmasi') || 'Apakah Anda yakin ingin melanjutkan tindakan ini?';
            if (!window.confirm(pesan)) {
                event.preventDefault();
            }
        });
    });

    // 5. Akordeon buka/tutup pertanyaan pada halaman FAQ
    const tombolFaq = document.querySelectorAll('.faq-question');
    tombolFaq.forEach(function (tombol) {
        tombol.addEventListener('click', function () {
            const itemFaq = tombol.closest('.faq-item');
            if (!itemFaq) {
                return;
            }

            const sedangTerbuka = itemFaq.classList.toggle('terbuka');
            tombol.setAttribute('aria-expanded', sedangTerbuka ? 'true' : 'false');

            const indikator = tombol.querySelector('.faq-indicator');
            if (indikator) {
                indikator.textContent = sedangTerbuka ? '-' : '+';
            }
        });
    });
});

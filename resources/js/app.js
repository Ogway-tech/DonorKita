(function () {
    'use strict';

    function ready(callback) {
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', callback);
        } else {
            callback();
        }
    }

    ready(function () {
        // Menu navigasi mobile (pengguna & publik)
        document.querySelectorAll('[data-nav-toggle]').forEach(function (button) {
            button.addEventListener('click', function () {
                var menu = document.getElementById('mobile-menu');

                if (!menu) {
                    return;
                }

                var isHidden = menu.classList.toggle('hidden');
                button.setAttribute('aria-expanded', isHidden ? 'false' : 'true');
            });
        });

        // Sidebar admin (drawer pada layar kecil)
        var sidebar = document.getElementById('admin-sidebar');
        var overlay = document.getElementById('admin-overlay');

        function setAdminSidebar(open) {
            if (!sidebar) {
                return;
            }

            sidebar.classList.toggle('-translate-x-full', !open);

            if (overlay) {
                overlay.classList.toggle('hidden', !open);
            }
        }

        document.querySelectorAll('[data-admin-toggle]').forEach(function (button) {
            button.addEventListener('click', function () {
                if (!sidebar) {
                    return;
                }

                var isClosed = sidebar.classList.contains('-translate-x-full');
                setAdminSidebar(isClosed);
            });
        });

        document.querySelectorAll('[data-admin-close]').forEach(function (element) {
            element.addEventListener('click', function () {
                setAdminSidebar(false);
            });
        });

        // Tutup flash notification
        document.querySelectorAll('[data-dismiss="flash"]').forEach(function (button) {
            button.addEventListener('click', function () {
                var flash = button.closest('[data-flash]');

                if (flash) {
                    flash.remove();
                }
            });
        });

        // Konfirmasi sebelum submit form berbahaya (hapus, dll.)
        document.querySelectorAll('form[data-confirm]').forEach(function (form) {
            form.addEventListener('submit', function (event) {
                var message = form.getAttribute('data-confirm') || 'Apakah Anda yakin?';

                if (!window.confirm(message)) {
                    event.preventDefault();
                }
            });
        });

        // Tutup sidebar admin dengan tombol Escape
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                setAdminSidebar(false);
            }
        });
    });
})();

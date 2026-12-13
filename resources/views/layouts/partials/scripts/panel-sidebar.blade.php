<script>
    document.addEventListener('DOMContentLoaded', function () {
        const sidebar = document.querySelector('[data-panel-sidebar]');
        const backdrop = document.querySelector('[data-panel-sidebar-backdrop="' + sidebar.id + '"]');
        const openButton = document.querySelector('[data-panel-sidebar-open="' + sidebar.id + '"]');
        const closeButton = sidebar.querySelector('[data-panel-sidebar-close]');

        function setSidebarOpen(isOpen) {
            sidebar.classList.toggle('is-open', isOpen);
            backdrop.classList.toggle('is-open', isOpen);
            openButton.setAttribute('aria-expanded', String(isOpen));
        }

        openButton.addEventListener('click', function () {
            setSidebarOpen(true);
        });

        closeButton.addEventListener('click', function () {
            setSidebarOpen(false);
        });

        backdrop.addEventListener('click', function () {
            setSidebarOpen(false);
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                setSidebarOpen(false);
            }
        });
    });
</script>

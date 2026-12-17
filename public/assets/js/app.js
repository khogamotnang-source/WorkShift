document.addEventListener('DOMContentLoaded', function () {
    const toggleBtn = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('appSidebar');
    const backdrop = document.getElementById('sidebarBackdrop');

    if (!toggleBtn || !sidebar || !backdrop) {
        return;
    }

    const closeSidebar = function () {
        sidebar.classList.remove('open');
        backdrop.classList.remove('show');
    };

    toggleBtn.addEventListener('click', function () {
        sidebar.classList.toggle('open');
        backdrop.classList.toggle('show');
    });

    backdrop.addEventListener('click', closeSidebar);
});

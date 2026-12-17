document.addEventListener('DOMContentLoaded', function () {
    const toggleBtn = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('appSidebar');
    const backdrop = document.getElementById('sidebarBackdrop');

    if (toggleBtn && sidebar && backdrop) {
        const closeSidebar = function () {
            sidebar.classList.remove('open');
            backdrop.classList.remove('show');
        };

        toggleBtn.addEventListener('click', function () {
            sidebar.classList.toggle('open');
            backdrop.classList.toggle('show');
        });

        backdrop.addEventListener('click', closeSidebar);
    }

    const notifWrapper = document.getElementById('notifWrapper');
    const notifBellBtn = document.getElementById('notifBellBtn');
    const notifDropdown = document.getElementById('notifDropdown');

    if (notifWrapper && notifBellBtn && notifDropdown) {
        notifBellBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            notifDropdown.classList.toggle('open');
        });

        document.addEventListener('click', function (e) {
            if (!notifWrapper.contains(e.target)) {
                notifDropdown.classList.remove('open');
            }
        });
    }
});

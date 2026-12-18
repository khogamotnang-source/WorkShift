document.addEventListener('DOMContentLoaded', function () {
    if (window.__workshiftAppInitialized) {
        return;
    }
    window.__workshiftAppInitialized = true;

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

    const sidebarMenu = document.querySelector('#appSidebar .sidebar-menu');
    if (sidebarMenu) {
        const saveScroll = function () {
            try {
                sessionStorage.setItem('workshift_sidebar_scroll', String(sidebarMenu.scrollTop));
            } catch (e) {}
        };

        sidebarMenu.addEventListener('scroll', saveScroll, { passive: true });
        sidebarMenu.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', saveScroll);
        });
        window.addEventListener('beforeunload', saveScroll);
    }

    initPasswordToggles();
});

function initPasswordToggles() {
    const eyeIcon = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>';
    const eyeOffIcon = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c6.5 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3.5 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" x2="22" y1="2" y2="22"/></svg>';

    document.querySelectorAll('input[type="password"]').forEach(function (input) {
        if (input.closest('.password-field')) {
            return;
        }

        const wrapper = document.createElement('div');
        wrapper.className = 'password-field';
        input.parentNode.insertBefore(wrapper, input);
        wrapper.appendChild(input);

        const toggleBtn = document.createElement('button');
        toggleBtn.type = 'button';
        toggleBtn.className = 'password-toggle';
        toggleBtn.setAttribute('aria-label', 'Hiện mật khẩu');
        toggleBtn.setAttribute('aria-pressed', 'false');
        toggleBtn.title = 'Hiện mật khẩu';
        toggleBtn.innerHTML = eyeIcon;

        toggleBtn.addEventListener('click', function () {
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            toggleBtn.innerHTML = isHidden ? eyeOffIcon : eyeIcon;
            const label = isHidden ? 'Ẩn mật khẩu' : 'Hiện mật khẩu';
            toggleBtn.setAttribute('aria-label', label);
            toggleBtn.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
            toggleBtn.title = label;
        });

        wrapper.appendChild(toggleBtn);
    });
}

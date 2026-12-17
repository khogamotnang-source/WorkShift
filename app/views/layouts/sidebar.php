<?php
$currentPage = $_GET['page'] ?? 'dashboard';
$currentAction = $_GET['action'] ?? 'index';
$userRole = $_SESSION['user_role'] ?? '';

$isAdminOrHr = in_array($userRole, ['admin', 'hr'], true);
$isManager = ($userRole === 'manager');
$hasSelfService = in_array($userRole, ['hr', 'manager', 'employee'], true);
?>

<div id="sidebarBackdrop" class="sidebar-backdrop"></div>

<aside id="appSidebar" class="sidebar">

    <div class="brand">
        WorkShift<span>.</span>
    </div>

    <nav class="sidebar-menu">

        <div class="sidebar-label">TỔNG QUAN</div>
        <a href="<?= BASE_URL ?>/?page=dashboard"
           class="<?= $currentPage === 'dashboard' ? 'active' : '' ?>">
            <i class="fa-solid fa-gauge-high"></i>
            <span>Dashboard</span>
        </a>

        <div class="sidebar-label">TỔ CHỨC &amp; NHÂN SỰ</div>
        <?php if ($isAdminOrHr || $isManager): ?>
            <a href="<?= BASE_URL ?>/?page=employees"
               class="<?= ($currentPage === 'employees' && $currentAction !== 'myProfile') ? 'active' : '' ?>">
                <i class="fa-solid fa-users"></i>
                <span>Quản lý nhân viên</span>
            </a>
        <?php endif; ?>

        <?php if ($isAdminOrHr): ?>
            <a href="<?= BASE_URL ?>/?page=personnel"
               class="<?= $currentPage === 'personnel' ? 'active' : '' ?>">
                <i class="fa-solid fa-id-card-clip"></i>
                <span>Quản lý nhân sự</span>
            </a>
        <?php endif; ?>

        <a href="<?= BASE_URL ?>/?page=departments"
           class="<?= $currentPage === 'departments' ? 'active' : '' ?>">
            <i class="fa-solid fa-building"></i>
            <span>Phòng ban</span>
        </a>

        <?php if ($isAdminOrHr): ?>
            <a href="<?= BASE_URL ?>/?page=positions"
               class="<?= $currentPage === 'positions' ? 'active' : '' ?>">
                <i class="fa-solid fa-briefcase"></i>
                <span>Chức vụ</span>
            </a>

            <a href="<?= BASE_URL ?>/?page=contracts"
               class="<?= $currentPage === 'contracts' ? 'active' : '' ?>">
                <i class="fa-solid fa-file-contract"></i>
                <span>Hợp đồng lao động</span>
            </a>
        <?php endif; ?>

        <?php if ($isAdminOrHr || $isManager): ?>
            <div class="sidebar-label">CHẤM CÔNG &amp; CA LÀM</div>

            <a href="<?= BASE_URL ?>/?page=attendances"
               class="<?= ($currentPage === 'attendances' && $currentAction !== 'myAttendance') ? 'active' : '' ?>">
                <i class="fa-solid fa-clock"></i>
                <span>Quản lý chấm công</span>
            </a>

            <a href="<?= BASE_URL ?>/?page=attendance-requests"
               class="<?= ($currentPage === 'attendance-requests' && $currentAction !== 'myRequests') ? 'active' : '' ?>">
                <i class="fa-solid fa-user-clock"></i>
                <span>Duyệt giải trình &amp; OT</span>
            </a>

            <a href="<?= BASE_URL ?>/?page=shifts"
               class="<?= ($currentPage === 'shifts' && $currentAction !== 'myShifts') ? 'active' : '' ?>">
                <i class="fa-solid fa-business-time"></i>
                <span>Quản lý ca làm việc</span>
            </a>

            <a href="<?= BASE_URL ?>/?page=leaves"
               class="<?= ($currentPage === 'leaves' && !in_array($currentAction, ['create', 'myLeaves'], true)) ? 'active' : '' ?>">
                <i class="fa-solid fa-calendar-check"></i>
                <span>Quản lý nghỉ phép</span>
            </a>
        <?php endif; ?>

        <?php if ($isAdminOrHr): ?>
            <div class="sidebar-label">TIỀN LƯƠNG &amp; BÁO CÁO</div>

            <a href="<?= BASE_URL ?>/?page=payrolls"
               class="<?= ($currentPage === 'payrolls' && !in_array($currentAction, ['myPayrolls', 'payslip'], true)) ? 'active' : '' ?>">
                <i class="fa-solid fa-money-bill-wave"></i>
                <span>Quản lý tiền lương</span>
            </a>

            <a href="<?= BASE_URL ?>/?page=payroll-reports"
               class="<?= $currentPage === 'payroll-reports' ? 'active' : '' ?>">
                <i class="fa-solid fa-chart-pie"></i>
                <span>Báo cáo tiền lương</span>
            </a>
        <?php endif; ?>

        <?php if ($hasSelfService): ?>
            <div class="sidebar-label">CỔNG CÁ NHÂN</div>

            <a href="<?= BASE_URL ?>/?page=employees&action=myProfile"
               class="<?= ($currentPage === 'employees' && $currentAction === 'myProfile') ? 'active' : '' ?>">
                <i class="fa-solid fa-id-badge"></i>
                <span>Hồ sơ của tôi</span>
            </a>

            <a href="<?= BASE_URL ?>/?page=shifts&action=myShifts"
               class="<?= ($currentPage === 'shifts' && $currentAction === 'myShifts') ? 'active' : '' ?>">
                <i class="fa-solid fa-calendar-day"></i>
                <span>Ca làm việc của tôi</span>
            </a>

            <a href="<?= BASE_URL ?>/?page=attendances&action=myAttendance"
               class="<?= ($currentPage === 'attendances' && $currentAction === 'myAttendance') ? 'active' : '' ?>">
                <i class="fa-solid fa-fingerprint"></i>
                <span>Chấm công của tôi</span>
            </a>

            <a href="<?= BASE_URL ?>/?page=attendance-requests&action=myRequests"
               class="<?= ($currentPage === 'attendance-requests' && $currentAction === 'myRequests') ? 'active' : '' ?>">
                <i class="fa-solid fa-file-pen"></i>
                <span>Giải trình &amp; Đăng ký OT</span>
            </a>

            <a href="<?= BASE_URL ?>/?page=leaves&action=myLeaves"
               class="<?= ($currentPage === 'leaves' && $currentAction === 'myLeaves') ? 'active' : '' ?>">
                <i class="fa-solid fa-list-check"></i>
                <span>Đơn nghỉ của tôi</span>
            </a>

            <a href="<?= BASE_URL ?>/?page=leaves&action=create"
               class="<?= ($currentPage === 'leaves' && $currentAction === 'create') ? 'active' : '' ?>">
                <i class="fa-solid fa-paper-plane"></i>
                <span>Gửi đơn nghỉ phép</span>
            </a>

            <a href="<?= BASE_URL ?>/?page=payrolls&action=myPayrolls"
               class="<?= ($currentPage === 'payrolls' && $currentAction === 'myPayrolls') ? 'active' : '' ?>">
                <i class="fa-solid fa-file-invoice-dollar"></i>
                <span>Phiếu lương của tôi</span>
            </a>
        <?php endif; ?>

        <div class="sidebar-label">HỆ THỐNG</div>
        <?php if ($isAdminOrHr): ?>
            <a href="<?= BASE_URL ?>/?page=users"
               class="<?= ($currentPage === 'users' && $currentAction !== 'changePassword') ? 'active' : '' ?>">
                <i class="fa-solid fa-users-gear"></i>
                <span>Tài khoản người dùng</span>
            </a>

            <a href="<?= BASE_URL ?>/?page=activity-logs"
               class="<?= $currentPage === 'activity-logs' ? 'active' : '' ?>">
                <i class="fa-solid fa-clock-rotate-left"></i>
                <span>Nhật ký hoạt động</span>
            </a>
        <?php endif; ?>

        <a href="<?= BASE_URL ?>/?page=users&action=profile"
           class="<?= ($currentPage === 'users' && $currentAction === 'profile') ? 'active' : '' ?>">
            <i class="fa-solid fa-circle-user"></i>
            <span>Thông tin tài khoản</span>
        </a>

        <a href="<?= BASE_URL ?>/?page=users&action=changePassword"
           class="<?= ($currentPage === 'users' && $currentAction === 'changePassword') ? 'active' : '' ?>">
            <i class="fa-solid fa-key"></i>
            <span>Đổi mật khẩu</span>
        </a>

    </nav>

    <div class="sidebar-bottom">
        <strong>WORKSHIFT HRM</strong>
        <p>Human Resource System</p>
        <small>Version 2.0</small>
    </div>

</aside>
<script>
(function () {
    var menu = document.querySelector('#appSidebar .sidebar-menu');
    if (!menu) return;
    try {
        var saved = sessionStorage.getItem('workshift_sidebar_scroll');
        if (saved !== null) {
            menu.scrollTop = parseInt(saved, 10) || 0;
        } else {
            var activeLink = menu.querySelector('a.active');
            if (activeLink && activeLink.offsetTop > menu.clientHeight - 60) {
                menu.scrollTop = activeLink.offsetTop - Math.floor(menu.clientHeight / 2);
            }
        }
    } catch (e) {}
})();
</script>

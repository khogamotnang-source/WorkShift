
<?php
$currentPage = $_GET['page'] ?? 'dashboard';
$userRole = $_SESSION['user_role'] ?? '';

$isAdminOrHr = in_array($userRole, ['admin', 'hr'], true);
$isManager = ($userRole === 'manager');
?>

<div id="sidebarBackdrop" class="sidebar-backdrop"></div>

<aside id="appSidebar" class="sidebar">

    <div class="brand">
        WorkShip<span>.</span>
    </div>

    <div class="sidebar-label">
        MAIN MENU
    </div>

    <nav class="sidebar-menu">

        <a href="<?= BASE_URL ?>/?page=dashboard"
           class="<?= $currentPage === 'dashboard' ? 'active' : '' ?>">
            <span class="menu-icon">▦</span>
            Dashboard
        </a>

        <?php if (in_array($userRole, ['admin', 'hr', 'manager'], true)): ?>
            <a href="<?= BASE_URL ?>/?page=employees"
               class="<?= $currentPage === 'employees' ? 'active' : '' ?>">
                <span class="menu-icon">♙</span>
                Quản lý nhân viên
            </a>
        <?php endif; ?>

        <?php if ($isAdminOrHr): ?>
            <a href="<?= BASE_URL ?>/?page=personnel"
               class="<?= $currentPage === 'personnel' ? 'active' : '' ?>">
                <span class="menu-icon">▤</span>
                Quản lý nhân sự
            </a>
        <?php endif; ?>

        <a href="<?= BASE_URL ?>/?page=departments"
           class="<?= $currentPage === 'departments' ? 'active' : '' ?>">
            <span class="menu-icon">▥</span>
            Quản lý phòng ban
        </a>

        <?php if ($isAdminOrHr): ?>

            <a href="<?= BASE_URL ?>/?page=positions"
               class="<?= $currentPage === 'positions' ? 'active' : '' ?>">
                <i class="fa-solid fa-briefcase"></i>
                <span>Quản lý chức vụ</span>
            </a>

        <?php endif; ?>

        <?php if ($isAdminOrHr || $isManager): ?>

            <a href="<?= BASE_URL ?>/?page=leaves"
               class="<?= ($currentPage === 'leaves' && !in_array($_GET['action'] ?? 'index', ['create', 'myLeaves'], true)) ? 'active' : '' ?>">
                <i class="fa-solid fa-calendar-check"></i>
                <span>Quản lý nghỉ phép</span>
            </a>

            <a href="<?= BASE_URL ?>/?page=attendances"
               class="<?= ($currentPage === 'attendances' && ($_GET['action'] ?? 'index') !== 'myAttendance') ? 'active' : '' ?>">
                <i class="fa-solid fa-clock"></i>
                <span>Quản lý chấm công</span>
            </a>

            <a href="<?= BASE_URL ?>/?page=attendance-requests"
               class="<?= ($currentPage === 'attendance-requests' && ($_GET['action'] ?? 'index') !== 'myRequests') ? 'active' : '' ?>">
                <i class="fa-solid fa-user-clock"></i>
                <span>Duyệt giải trình & OT</span>
            </a>

            <a href="<?= BASE_URL ?>/?page=shifts"
               class="<?= ($currentPage === 'shifts' && ($_GET['action'] ?? 'index') !== 'myShifts') ? 'active' : '' ?>">
                <i class="fa-solid fa-business-time"></i>
                <span>Quản lý ca làm việc</span>
            </a>

        <?php endif; ?>

        <?php if ($isAdminOrHr): ?>

            <a href="<?= BASE_URL ?>/?page=contracts"
               class="<?= $currentPage === 'contracts' ? 'active' : '' ?>">
                <i class="fa-solid fa-file-contract"></i>
                <span>Quản lý hợp đồng</span>
            </a>

            <a href="<?= BASE_URL ?>/?page=users"
               class="<?= $currentPage === 'users' ? 'active' : '' ?>">
                <i class="fa-solid fa-users-gear"></i>
                <span>Quản lý tài khoản</span>
            </a>

            <a href="<?= BASE_URL ?>/?page=payrolls"
               class="<?= ($currentPage === 'payrolls' && ($_GET['action'] ?? 'index') !== 'myPayrolls') ? 'active' : '' ?>">
                <i class="fa-solid fa-money-bill-wave"></i>
                <span>Quản lý tiền lương</span>
            </a>

            <a href="<?= BASE_URL ?>/?page=payroll-reports"
               class="<?= $currentPage === 'payroll-reports' ? 'active' : '' ?>">
                <i class="fa-solid fa-chart-pie"></i>
                <span>Báo cáo tiền lương</span>
            </a>

            <a href="<?= BASE_URL ?>/?page=activity-logs"
               class="<?= $currentPage === 'activity-logs' ? 'active' : '' ?>">
                <i class="fa-solid fa-clock-rotate-left"></i>
                <span>Nhật ký hoạt động</span>
            </a>

        <?php endif; ?>

        <?php if (in_array($userRole, ['hr', 'manager', 'employee'], true)): ?>

            <a href="<?= BASE_URL ?>/?page=shifts&action=myShifts"
               class="<?= ($currentPage === 'shifts' && ($_GET['action'] ?? 'index') === 'myShifts') ? 'active' : '' ?>">
                <i class="fa-solid fa-calendar-day"></i>
                <span>Ca làm việc của tôi</span>
            </a>

            <a href="<?= BASE_URL ?>/?page=leaves&action=create"
               class="<?= ($currentPage === 'leaves' && ($_GET['action'] ?? 'index') === 'create') ? 'active' : '' ?>">
                <i class="fa-solid fa-paper-plane"></i>
                <span>Gửi đơn nghỉ phép</span>
            </a>

            <a href="<?= BASE_URL ?>/?page=leaves&action=myLeaves"
               class="<?= ($currentPage === 'leaves' && ($_GET['action'] ?? 'index') === 'myLeaves') ? 'active' : '' ?>">
                <i class="fa-solid fa-list-check"></i>
                <span>Đơn nghỉ của tôi</span>
            </a>

            <a href="<?= BASE_URL ?>/?page=attendances&action=myAttendance"
               class="<?= ($currentPage === 'attendances' && ($_GET['action'] ?? 'index') === 'myAttendance') ? 'active' : '' ?>">
                <i class="fa-solid fa-fingerprint"></i>
                <span>Chấm công của tôi</span>
            </a>

            <a href="<?= BASE_URL ?>/?page=attendance-requests&action=myRequests"
               class="<?= ($currentPage === 'attendance-requests' && ($_GET['action'] ?? 'index') === 'myRequests') ? 'active' : '' ?>">
                <i class="fa-solid fa-file-pen"></i>
                <span>Giải trình & Đăng ký OT</span>
            </a>

            <a href="<?= BASE_URL ?>/?page=payrolls&action=myPayrolls"
               class="<?= ($currentPage === 'payrolls' && ($_GET['action'] ?? 'index') === 'myPayrolls') ? 'active' : '' ?>">
                <i class="fa-solid fa-file-invoice-dollar"></i>
                <span>Phiếu lương của tôi</span>
            </a>

        <?php endif; ?>

        <a href="<?= BASE_URL ?>/?page=users&action=changePassword"
           class="<?= ($currentPage === 'users' && ($_GET['action'] ?? 'index') === 'changePassword') ? 'active' : '' ?>">
            <i class="fa-solid fa-key"></i>
            <span>Đổi mật khẩu</span>
        </a>

    </nav>

    <div class="sidebar-bottom">
        <strong>WORKSHIP HRM</strong>
        <p>Human Resource System</p>
        <small>Version 1.0</small>
    </div>

</aside>

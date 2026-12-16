
<?php
$formatMoney = function ($amount) {
    return number_format((float)$amount, 0, ',', '.') . ' đ';
};

$isAdminOrHr = !empty($isAdminOrHr);
$attendanceStats = $attendanceStats ?? [];
$payrollStats = $payrollStats ?? [];
$departmentStats = $departmentStats ?? [];

$presentToday = (int)($attendanceStats['present'] ?? 0);
$lateToday = (int)($attendanceStats['late'] ?? 0);
$absentToday = (int)($attendanceStats['absent'] ?? 0);

$totalSalary = (float)($payrollStats['total_salary'] ?? 0);
$paidSalary = (float)($payrollStats['paid_salary'] ?? 0);
$unpaidSalary = (float)($payrollStats['unpaid_salary'] ?? 0);

$departmentLabels = [];
$departmentValues = [];

foreach ($departmentStats as $department) {
    $departmentLabels[] = $department['department_name'];
    $departmentValues[] = (int)$department['total_employees'];
}
?>

<div class="page-heading">
    <div>
        <h1>Dashboard</h1>
        <p>Chào mừng đến với hệ thống quản lý nhân sự WorkShip.</p>
    </div>

    <div class="today">
        <i class="fa-regular fa-calendar"></i>
        <?= date('d/m/Y') ?>
    </div>
</div>

<!-- THỐNG KÊ TỔNG QUAN -->
<div class="stats-grid">

    <div class="stat-card">
        <div class="stat-top">
            <span>Nhân viên</span>
            <div class="stat-icon"><i class="fa-solid fa-users"></i></div>
        </div>
        <h2><?= number_format($totalEmployees) ?></h2>
        <p>Nhân viên đang làm việc</p>
    </div>

    <div class="stat-card">
        <div class="stat-top">
            <span>Phòng ban</span>
            <div class="stat-icon"><i class="fa-solid fa-building"></i></div>
        </div>
        <h2><?= number_format($totalDepartments) ?></h2>
        <p>Tổng số phòng ban</p>
    </div>

    <div class="stat-card">
        <div class="stat-top">
            <span>Chấm công hôm nay</span>
            <div class="stat-icon"><i class="fa-solid fa-clock"></i></div>
        </div>
        <h2><?= number_format($totalAttendance) ?></h2>
        <p>Lượt chấm công trong ngày</p>
    </div>

    <?php if ($isAdminOrHr): ?>
        <div class="stat-card">
            <div class="stat-top">
                <span>Tài khoản</span>
                <div class="stat-icon"><i class="fa-solid fa-user-shield"></i></div>
            </div>
            <h2><?= number_format($totalUsers) ?></h2>
            <p>Tổng tài khoản hệ thống</p>
        </div>
    <?php else: ?>
        <div class="stat-card">
            <div class="stat-top">
                <span>Ngày công tháng <?= date('m') ?></span>
                <div class="stat-icon"><i class="fa-solid fa-calendar-day"></i></div>
            </div>
            <h2><?= number_format((int)($myAttendanceDays ?? 0)) ?></h2>
            <p>Ngày đã chấm công của bạn</p>
        </div>
    <?php endif; ?>

</div>

<!-- CHẤM CÔNG VÀ NGHỈ PHÉP -->
<div class="dashboard-grid">

    <div class="content-card">
        <div class="section-heading">
            <div>
                <h3>Chấm công hôm nay</h3>
                <p>Tình hình chấm công trong ngày</p>
            </div>
            <i class="fa-solid fa-calendar-check"></i>
        </div>

        <div class="dashboard-mini-stats">
            <div>
                <span class="mini-label">Có mặt đúng giờ</span>
                <strong><?= number_format($presentToday) ?></strong>
            </div>

            <div>
                <span class="mini-label">Đi muộn</span>
                <strong><?= number_format($lateToday) ?></strong>
            </div>

            <div>
                <span class="mini-label">Vắng mặt</span>
                <strong><?= number_format($absentToday) ?></strong>
            </div>
        </div>
    </div>

    <div class="content-card">
        <div class="section-heading">
            <div>
                <h3>Đơn nghỉ phép</h3>
                <p>Đơn đang chờ xử lý</p>
            </div>
            <i class="fa-solid fa-envelope-open-text"></i>
        </div>

        <div class="leave-summary">
            <strong><?= number_format($pendingLeaves) ?></strong>
            <span>Đơn chờ duyệt</span>
        </div>

        <?php if (in_array($_SESSION['user_role'] ?? '', ['admin', 'hr'], true)): ?>
            <a href="<?= BASE_URL ?>/?page=leaves"
               class="dashboard-link">
                Xem danh sách đơn nghỉ phép
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        <?php elseif (($_SESSION['user_role'] ?? '') === 'employee'): ?>
            <a href="<?= BASE_URL ?>/?page=leaves&action=create"
               class="dashboard-link">
                Gửi đơn nghỉ phép
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        <?php endif; ?>
    </div>

</div>

<!-- BIỂU ĐỒ VÀ TIỀN LƯƠNG -->
<div class="dashboard-grid dashboard-grid-large">

    <div class="content-card">
        <div class="section-heading">
            <div>
                <h3>Nhân viên theo phòng ban</h3>
                <p>Phân bổ nhân sự đang làm việc</p>
            </div>
            <i class="fa-solid fa-chart-pie"></i>
        </div>

        <div class="dashboard-chart">
            <canvas id="departmentChart"></canvas>
        </div>
    </div>

    <?php if ($isAdminOrHr): ?>
        <div class="content-card">
            <div class="section-heading">
                <div>
                    <h3>Tiền lương tháng <?= date('m/Y') ?></h3>
                    <p>Tổng quan thanh toán lương</p>
                </div>
                <i class="fa-solid fa-wallet"></i>
            </div>

            <div class="salary-total">
                <span>Tổng quỹ lương</span>
                <strong><?= $formatMoney($totalSalary) ?></strong>
            </div>

            <div class="salary-row">
                <span>Đã thanh toán</span>
                <strong class="text-success">
                    <?= $formatMoney($paidSalary) ?>
                </strong>
            </div>

            <div class="salary-row">
                <span>Chưa thanh toán</span>
                <strong class="text-warning">
                    <?= $formatMoney($unpaidSalary) ?>
                </strong>
            </div>

            <a href="<?= BASE_URL ?>/?page=payrolls"
               class="dashboard-link">
                Xem bảng lương
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

        <div class="content-card">
            <div class="section-heading">
                <div>
                    <h3>Hợp đồng lao động</h3>
                    <p>Tự động cập nhật trạng thái hết hạn</p>
                </div>
                <i class="fa-solid fa-file-contract"></i>
            </div>

            <div class="salary-row">
                <span>Đang hiệu lực</span>
                <strong class="text-success">
                    <?= number_format((int)($contractStats['active_count'] ?? 0)) ?>
                </strong>
            </div>

            <div class="salary-row">
                <span>Sắp hết hạn (30 ngày)</span>
                <strong class="text-warning">
                    <?= number_format((int)($contractStats['expiring_count'] ?? 0)) ?>
                </strong>
            </div>

            <div class="salary-row">
                <span>Đã hết hạn</span>
                <strong>
                    <?= number_format((int)($contractStats['expired_count'] ?? 0)) ?>
                </strong>
            </div>

            <a href="<?= BASE_URL ?>/?page=contracts"
               class="dashboard-link">
                Quản lý hợp đồng
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>
    <?php endif; ?>

</div>

<!-- LỜI CHÀO -->
<div class="welcome-card">
    <div>
        <span class="welcome-label">WORKSHIP MANAGEMENT</span>

        <h2>Quản lý nhân sự thông minh</h2>

        <p>
            Quản lý nhân viên, hồ sơ nhân sự, phòng ban,
            chấm công, nghỉ phép và tiền lương tập trung
            trên một hệ thống.
        </p>
    </div>

    <div class="welcome-symbol">W.</div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const chartElement = document.getElementById('departmentChart');

    if (!chartElement || typeof Chart === 'undefined') {
        return;
    }

    const labels = <?= json_encode($departmentLabels, JSON_UNESCAPED_UNICODE) ?>;
    const values = <?= json_encode($departmentValues) ?>;

    new Chart(chartElement, {
        type: 'doughnut',
        data: {
            labels: labels,
            datasets: [{
                data: values,
                backgroundColor: [
                    '#263D5A',
                    '#4F7298',
                    '#D6B77A',
                    '#75A9A0',
                    '#A8B8C8'
                ],
                borderWidth: 2,
                borderColor: '#ffffff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
});
</script>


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
        <p>Chào mừng đến với hệ thống quản lý nhân sự WorkShift.</p>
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
                <h3>Đơn từ chờ duyệt</h3>
                <p>Nghỉ phép &amp; Giải trình / Tăng ca (OT)</p>
            </div>
            <i class="fa-solid fa-envelope-open-text"></i>
        </div>

        <div class="dashboard-mini-stats" style="margin-bottom: 12px;">
            <div>
                <span class="mini-label">Đơn nghỉ phép</span>
                <strong><?= number_format($pendingLeaves) ?></strong>
            </div>
            <div>
                <span class="mini-label">Giải trình &amp; OT</span>
                <strong><?= number_format((int)($pendingAttendanceRequests ?? 0)) ?></strong>
            </div>
        </div>

        <?php if (in_array($_SESSION['user_role'] ?? '', ['admin', 'hr', 'manager'], true)): ?>
            <div style="display:flex; gap:14px; flex-wrap:wrap;">
                <a href="<?= BASE_URL ?>/?page=leaves" class="dashboard-link">
                    Duyệt nghỉ phép <i class="fa-solid fa-arrow-right"></i>
                </a>
                <a href="<?= BASE_URL ?>/?page=attendance-requests" class="dashboard-link">
                    Duyệt giải trình &amp; OT <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        <?php else: ?>
            <a href="<?= BASE_URL ?>/?page=leaves&action=create" class="dashboard-link">
                Gửi đơn nghỉ phép <i class="fa-solid fa-arrow-right"></i>
            </a>
        <?php endif; ?>
    </div>

</div>

<?php if (($_SESSION['user_role'] ?? '') !== 'admin' && !empty($_SESSION['employee_id'])): ?>
    <div class="content-card" style="margin-bottom: 24px;">
        <div class="section-heading">
            <div>
                <h3>Chấm công nhanh &amp; Ca làm việc hôm nay</h3>
                <p>
                    <?php if (!empty($todayShift)): ?>
                        Ca hôm nay: <strong><?= htmlspecialchars($todayShift['shift_name']) ?></strong>
                        (<?= substr((string)$todayShift['start_time'], 0, 5) ?> - <?= substr((string)$todayShift['end_time'], 0, 5) ?>)
                    <?php else: ?>
                        Hôm nay bạn chưa được phân ca cố định
                    <?php endif; ?>
                    <?php if ($remainingLeaveDays !== null): ?>
                        · Phép năm còn lại: <strong style="color:#16a34a;"><?= number_format((float)$remainingLeaveDays, 1) ?> ngày</strong>
                    <?php endif; ?>
                </p>
            </div>
            <i class="fa-solid fa-fingerprint"></i>
        </div>

        <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:14px;">
            <div style="display:flex; gap:20px; flex-wrap:wrap; font-size:14px;">
                <div>
                    <span style="color:#64748b;">Giờ vào:</span>
                    <strong><?= !empty($todayAttendance['check_in']) ? substr((string)$todayAttendance['check_in'], 0, 5) : '—' ?></strong>
                </div>
                <div>
                    <span style="color:#64748b;">Giờ ra:</span>
                    <strong><?= !empty($todayAttendance['check_out']) ? substr((string)$todayAttendance['check_out'], 0, 5) : '—' ?></strong>
                </div>
            </div>

            <div style="display:flex; gap:10px; flex-wrap:wrap;">
                <?php if (empty($todayAttendance) || empty($todayAttendance['check_in'])): ?>
                    <form method="post" action="<?= BASE_URL ?>/?page=attendances&action=checkIn" style="margin:0;">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa-solid fa-right-to-bracket"></i> Check-in ngay
                        </button>
                    </form>
                <?php elseif (empty($todayAttendance['check_out'])): ?>
                    <form method="post" action="<?= BASE_URL ?>/?page=attendances&action=checkOut" style="margin:0;">
                        <button type="submit" class="btn btn-success">
                            <i class="fa-solid fa-right-from-bracket"></i> Check-out ngay
                        </button>
                    </form>
                <?php else: ?>
                    <span class="badge badge-success" style="padding: 8px 14px; font-size: 13px;">
                        <i class="fa-solid fa-check"></i> Đã hoàn thành chấm công hôm nay
                    </span>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php endif; ?>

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

<?php if ($isAdminOrHr && !empty($recentLogs)): ?>
    <div class="content-card" style="margin-top: 24px; margin-bottom: 24px;">
        <div class="section-heading">
            <div>
                <h3>Hoạt động hệ thống gần đây</h3>
                <p>Nhật ký thao tác mới nhất</p>
            </div>
            <a href="<?= BASE_URL ?>/?page=activity-logs" class="dashboard-link" style="margin:0;">
                Xem tất cả <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Thời gian</th>
                        <th>Người thực hiện</th>
                        <th>Hành động</th>
                        <th>Chi tiết</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentLogs as $log): ?>
                        <tr>
                            <td style="white-space: nowrap;"><?= date('d/m H:i', strtotime($log['created_at'])) ?></td>
                            <td><strong><?= htmlspecialchars($log['full_name'] ?? 'Hệ thống') ?></strong></td>
                            <td><?= htmlspecialchars($log['action']) ?></td>
                            <td><?= htmlspecialchars($log['description'] ?? '') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<!-- LỜI CHÀO -->
<div class="welcome-card">
    <div>
        <span class="welcome-label">WORKSHIFT MANAGEMENT</span>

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

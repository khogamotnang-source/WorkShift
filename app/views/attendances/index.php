

<div class="page-heading">
    <div>
        <h1>Quản lý chấm công</h1>
        <p>Theo dõi thời gian làm việc và tình trạng chấm công của nhân viên</p>
    </div>

    <div style="display:flex; gap:10px; flex-wrap:wrap;">
        <a href="<?= BASE_URL ?>/?page=attendances&action=summary" class="btn btn-secondary">
            <i class="fa-solid fa-table"></i>
            Bảng công tổng hợp tháng
        </a>
        <a href="<?= BASE_URL ?>/?page=attendances&action=create" class="btn-primary">
            <i class="fa-solid fa-plus"></i>
            Thêm chấm công
        </a>
    </div>
</div>


<?php
$total = (int)($statistics['total'] ?? 0);
$present = (int)($statistics['present'] ?? 0);
$late = (int)($statistics['late'] ?? 0);
$absent = (int)($statistics['absent'] ?? 0);
$leave = (int)($statistics['leave_count'] ?? 0);
?>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-info">
            <span>Tổng lượt chấm công</span>
            <h2><?= $total ?></h2>
        </div>
        <div class="stat-icon">
            <i class="fa-solid fa-clipboard-list"></i>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-info">
            <span>Có mặt</span>
            <h2><?= $present ?></h2>
        </div>
        <div class="stat-icon">
            <i class="fa-solid fa-user-check"></i>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-info">
            <span>Đi muộn</span>
            <h2><?= $late ?></h2>
        </div>
        <div class="stat-icon">
            <i class="fa-solid fa-clock"></i>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-info">
            <span>Vắng mặt</span>
            <h2><?= $absent ?></h2>
        </div>
        <div class="stat-icon">
            <i class="fa-solid fa-user-xmark"></i>
        </div>
    </div>
</div>

<?php
$selectedMonth = (int)($month ?? date('m'));
$selectedYear = (int)($year ?? date('Y'));
$standardDays = 25;
?>

<div class="content-card" style="margin-bottom: 24px;">
    <div class="page-heading">
        <div>
            <h2>Thống kê công theo tháng</h2>
            <p>Định mức chuẩn: 25 công mỗi nhân viên/tháng</p>
        </div>
    </div>

    <form method="GET" action="<?= BASE_URL ?>/" style="margin-bottom: 20px;">
        <input type="hidden" name="page" value="attendances">

        <div class="filter-row">
            <select name="month">
                <?php for ($m = 1; $m <= 12; $m++): ?>
                    <option value="<?= $m ?>"
                        <?= $selectedMonth === $m ? 'selected' : '' ?>>
                        Tháng <?= $m ?>
                    </option>
                <?php endfor; ?>
            </select>

            <select name="year">
                <?php for ($y = 2025; $y <= 2030; $y++): ?>
                    <option value="<?= $y ?>"
                        <?= $selectedYear === $y ? 'selected' : '' ?>>
                        Năm <?= $y ?>
                    </option>
                <?php endfor; ?>
            </select>

            <button type="submit" class="btn-primary">
                <i class="fa-solid fa-chart-column"></i>
                Xem thống kê
            </button>
        </div>
    </form>

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Mã nhân viên</th>
                    <th>Họ và tên</th>
                    <th>Có mặt</th>
                    <th>Đi muộn</th>
                    <th>Vắng mặt</th>
                    <th>Nghỉ phép</th>
                    <th>Nửa ngày</th>
                    <th>Tiến độ 25 công</th>
                </tr>
            </thead>

            <tbody>
                <?php if (!empty($monthlySummary)): ?>
                    <?php foreach ($monthlySummary as $employee): ?>
                        <?php
                        $presentDays = (int)$employee->present_days;
                        $lateDays = (int)$employee->late_days;
                        $absentDays = (int)$employee->absent_days;
                        $leaveDays = (int)$employee->leave_days;
                        $halfDays = (int)$employee->half_days;

                        $progress = min(
                            100,
                            round(($presentDays / $standardDays) * 100)
                        );

                        $completed = $presentDays >= $standardDays;
                        ?>

                        <tr>
                            <td>
                                <strong>
                                    <?= htmlspecialchars($employee->employee_code) ?>
                                </strong>
                            </td>

                            <td>
                                <?= htmlspecialchars($employee->full_name) ?>
                            </td>

                            <td>
                                <span class="status-badge success">
                                    <?= $presentDays ?> công
                                </span>
                            </td>

                            <td><?= $lateDays ?></td>
                            <td><?= $absentDays ?></td>
                            <td><?= $leaveDays ?></td>
                            <td><?= $halfDays ?></td>

                            <td style="min-width: 160px;">
                                <div style="display:flex;justify-content:space-between;margin-bottom:6px;">
                                    <strong><?= $presentDays ?>/25</strong>

                                    <span class="status-badge <?= $completed ? 'success' : 'warning' ?>">
                                        <?= $completed ? 'Đủ công' : 'Chưa đủ' ?>
                                    </span>
                                </div>

                                <div style="height:8px;background:#e5e7eb;border-radius:10px;overflow:hidden;">
                                    <div style="
                                        width:<?= $progress ?>%;
                                        height:100%;
                                        background:<?= $completed ? '#16a34a' : '#d4a84b' ?>;
                                        border-radius:10px;
                                    "></div>
                                </div>

                                <small><?= $progress ?>%</small>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" style="text-align:center;padding:25px;">
                            Chưa có dữ liệu thống kê trong tháng này.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>


<div class="content-card">
    <div class="page-heading">
        <div>
            <h2>Danh sách chấm công</h2>
            <p>Tra cứu và theo dõi dữ liệu chấm công nhân viên</p>
        </div>
    </div>

    <form method="GET" action="<?= BASE_URL ?>/">
        <input type="hidden" name="page" value="attendances">

        <div class="filter-row">
            <input
                type="text"
                name="keyword"
                placeholder="Tìm mã hoặc tên nhân viên..."
                value="<?= htmlspecialchars($keyword ?? '') ?>"
            >

            <input
                type="date"
                name="date"
                value="<?= htmlspecialchars($date ?? '') ?>"
            >

            <select name="department_id">
                <option value="">Tất cả phòng ban</option>

                <?php foreach ($departments as $department): ?>
                    <option
                        value="<?= $department['id'] ?>"
                        <?= (string)$departmentId === (string)$department['id'] ? 'selected' : '' ?>
                    >
                        <?= htmlspecialchars($department['department_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <select name="status">
                <option value="">Tất cả trạng thái</option>
                <option value="present" <?= $status === 'present' ? 'selected' : '' ?>>Có mặt</option>
                <option value="late" <?= $status === 'late' ? 'selected' : '' ?>>Đi muộn</option>
                <option value="half_day" <?= $status === 'half_day' ? 'selected' : '' ?>>Làm nửa ngày</option>
                <option value="absent" <?= $status === 'absent' ? 'selected' : '' ?>>Vắng mặt</option>
                <option value="leave" <?= $status === 'leave' ? 'selected' : '' ?>>Nghỉ phép</option>
            </select>

            <button type="submit" class="btn-primary">
                <i class="fa-solid fa-filter"></i>
                Lọc dữ liệu
            </button>

            <a href="<?= BASE_URL ?>/?page=attendances" class="btn-secondary">
                Làm mới
            </a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Mã nhân viên</th>
                    <th>Họ và tên</th>
                    <th>Phòng ban</th>
                    <th>Ngày chấm công</th>
                    <th>Giờ vào</th>
                    <th>Giờ ra</th>
                    <th>Trạng thái</th>
                    <th>Ghi chú</th>
                    <th>Thao tác</th>
                </tr>
            </thead>

            <tbody>
                <?php if (!empty($attendances)): ?>
                    <?php foreach ($attendances as $item): ?>
                        <?php
                        $labels = [
                            'present' => 'Có mặt',
                            'late' => 'Đi muộn',
                            'half_day' => 'Làm nửa ngày',
                            'absent' => 'Vắng mặt',
                            'leave' => 'Nghỉ phép'
                        ];

                        $classes = [
                            'present' => 'success',
                            'late' => 'warning',
                            'half_day' => 'warning',
                            'absent' => 'danger',
                            'leave' => 'warning'
                        ];

                        $currentStatus = $item['status'] ?? '';
                        ?>

                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($item['employee_code'] ?? '') ?></strong>
                            </td>

                            <td><?= htmlspecialchars($item['full_name'] ?? '') ?></td>

                            <td><?= htmlspecialchars($item['department_name'] ?? 'Chưa phân phòng ban') ?></td>

                            <td>
                                <?= !empty($item['attendance_date'])
                                    ? date('d/m/Y', strtotime($item['attendance_date']))
                                    : '—' ?>
                            </td>

                            <td><?= htmlspecialchars($item['check_in'] ?? '—') ?></td>

                            <td><?= htmlspecialchars($item['check_out'] ?? '—') ?></td>

                            <td>
                                <span class="status-badge <?= $classes[$currentStatus] ?? '' ?>">
                                    <?= $labels[$currentStatus] ?? 'Không xác định' ?>
                                </span>
                            </td>

                            <td><?= htmlspecialchars($item['note'] ?? '') ?></td>

                            <td>
                                <div class="employee-actions">
                                    <a href="<?= BASE_URL ?>/?page=attendances&action=edit&id=<?= (int)$item['id'] ?>"
                                       class="btn-secondary"
                                       title="Sửa chấm công">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>

                                    <form method="POST"
                                          action="<?= BASE_URL ?>/?page=attendances&action=delete"
                                          style="display:inline;"
                                          onsubmit="return confirm('Bạn có chắc chắn muốn xóa bản ghi chấm công này?');">
                                        <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
                                        <button type="submit" class="btn-secondary" title="Xóa chấm công">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="9" style="text-align:center;padding:30px;">
                            Chưa có dữ liệu chấm công trong ngày này.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

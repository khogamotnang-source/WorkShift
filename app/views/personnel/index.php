
<div class="page-heading">
    <div>
        <h1>Quản lý nhân sự</h1>
        <p>Quản lý hồ sơ và theo dõi tình trạng nhân sự trong WorkShip</p>
    </div>
</div>

<?php
$total = (int)($statistics['total'] ?? 0);
$working = (int)($statistics['working'] ?? 0);
$onLeave = (int)($statistics['on_leave'] ?? 0);
$resigned = (int)($statistics['resigned'] ?? 0);
?>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-info">
            <span>Tổng nhân sự</span>
            <h2><?= $total ?></h2>
        </div>
        <div class="stat-icon"><i class="fa-solid fa-users"></i></div>
    </div>

    <div class="stat-card">
        <div class="stat-info">
            <span>Đang làm việc</span>
            <h2><?= $working ?></h2>
        </div>
        <div class="stat-icon"><i class="fa-solid fa-user-check"></i></div>
    </div>

    <div class="stat-card">
        <div class="stat-info">
            <span>Đang nghỉ phép</span>
            <h2><?= $onLeave ?></h2>
        </div>
        <div class="stat-icon"><i class="fa-solid fa-calendar-minus"></i></div>
    </div>

    <div class="stat-card">
        <div class="stat-info">
            <span>Đã nghỉ việc</span>
            <h2><?= $resigned ?></h2>
        </div>
        <div class="stat-icon"><i class="fa-solid fa-user-minus"></i></div>
    </div>
</div>

<div class="content-card">
    <div class="page-heading">
        <div>
            <h2>Danh sách hồ sơ nhân sự</h2>
            <p>Tra cứu và lọc thông tin nhân viên</p>
        </div>
    </div>

    <form method="GET" action="<?= BASE_URL ?>/">
        <input type="hidden" name="page" value="personnel">

        <div class="filter-row">
            <input
                type="text"
                name="keyword"
                placeholder="Tìm mã, tên, email hoặc số điện thoại..."
                value="<?= htmlspecialchars($keyword ?? '') ?>"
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
                <option value="working" <?= $status === 'working' ? 'selected' : '' ?>>
                    Đang làm việc
                </option>
                <option value="on_leave" <?= $status === 'on_leave' ? 'selected' : '' ?>>
                    Đang nghỉ phép
                </option>
                <option value="resigned" <?= $status === 'resigned' ? 'selected' : '' ?>>
                    Đã nghỉ việc
                </option>
            </select>

            <button type="submit" class="btn-primary">
                <i class="fa-solid fa-filter"></i> Lọc dữ liệu
            </button>

            <a href="<?= BASE_URL ?>/?page=personnel" class="btn-secondary">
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
                    <th>Email</th>
                    <th>Số điện thoại</th>
                    <th>Phòng ban</th>
                    <th>Chức vụ</th>
                    <th>Ngày vào làm</th>
                    <th>Trạng thái</th>
                </tr>
            </thead>

            <tbody>
                <?php if (!empty($employees)): ?>
                    <?php foreach ($employees as $employee): ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($employee['employee_code'] ?? '') ?></strong>
                            </td>

                            <td><?= htmlspecialchars($employee['full_name'] ?? '') ?></td>

                            <td><?= htmlspecialchars($employee['email'] ?? '') ?></td>

                            <td><?= htmlspecialchars($employee['phone'] ?? '') ?></td>

                            <td><?= htmlspecialchars($employee['department_name'] ?? 'Chưa phân phòng ban') ?></td>

                            <td><?= htmlspecialchars($employee['position_name'] ?? 'Chưa có chức vụ') ?></td>

                            <td>
                                <?= !empty($employee['hire_date'])
                                    ? date('d/m/Y', strtotime($employee['hire_date']))
                                    : '—' ?>
                            </td>

                            <td>
                                <?php
                                $statusLabels = [
                                    'working' => 'Đang làm việc',
                                    'on_leave' => 'Đang nghỉ phép',
                                    'resigned' => 'Đã nghỉ việc'
                                ];

                                $statusClass = [
                                    'working' => 'success',
                                    'on_leave' => 'warning',
                                    'resigned' => 'danger'
                                ];

                                $currentStatus = $employee['employment_status'] ?? '';
                                ?>

                                <span class="status-badge <?= $statusClass[$currentStatus] ?? '' ?>">
                                    <?= $statusLabels[$currentStatus] ?? 'Không xác định' ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" style="text-align:center;padding:30px;">
                            Không tìm thấy hồ sơ nhân sự.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

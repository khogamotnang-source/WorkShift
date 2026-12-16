
<?php
$totalEmployees = (int)($statistics->total_employees ?? 0);
$totalSalary = (float)($statistics->total_salary ?? 0);
$paidSalary = (float)($statistics->paid_salary ?? 0);
$unpaidSalary = (float)($statistics->unpaid_salary ?? 0);

$formatMoney = function ($amount) {
    return number_format((float)$amount, 0, ',', '.') . ' đ';
};
?>


<div class="page-heading">
    <div>
        <h1>Quản lý tiền lương</h1>
        <p>Theo dõi và quản lý bảng lương nhân viên</p>
    </div>

    <div style="display:flex; gap:10px; flex-wrap:wrap;">
        <form method="POST"
              action="<?= BASE_URL ?>/?page=payrolls&action=bulkCreate"
              onsubmit="return confirm('Bạn có chắc chắn muốn tạo bảng lương cho tháng <?= (int)$month ?>/<?= (int)$year ?> không?');"
              style="display:flex; gap:8px; align-items:center;">

            <input type="hidden" name="payroll_month"
                   value="<?= htmlspecialchars((string)$month) ?>">

            <input type="hidden" name="payroll_year"
                   value="<?= htmlspecialchars((string)$year) ?>">

            <button type="submit" class="btn-success">
                <i class="fa-solid fa-calculator"></i>
                Tạo lương hàng loạt
            </button>
        </form>

        <a href="<?= BASE_URL ?>/?page=payrolls&action=create"
           class="btn-primary">
            <i class="fa-solid fa-plus"></i>
            Tạo lương thủ công
        </a>

        <a href="<?= BASE_URL ?>/?page=payrolls&action=export&month=<?= (int)$month ?>&year=<?= (int)$year ?>&keyword=<?= urlencode((string)$keyword) ?>&status=<?= urlencode((string)$status) ?>"
           class="btn-secondary">
            <i class="fa-solid fa-file-excel"></i>
            Xuất Excel (CSV)
        </a>
    </div>
</div>

<!-- Thống kê -->
<div class="stats-grid">

    <div class="stat-card">
        <div class="stat-icon">
            <i class="fa-solid fa-users"></i>
        </div>
        <div class="stat-info">
            <span>Số nhân viên</span>
            <h3><?= $totalEmployees ?></h3>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon">
            <i class="fa-solid fa-wallet"></i>
        </div>
        <div class="stat-info">
            <span>Tổng quỹ lương</span>
            <h3><?= $formatMoney($totalSalary) ?></h3>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon">
            <i class="fa-solid fa-circle-check"></i>
        </div>
        <div class="stat-info">
            <span>Đã thanh toán</span>
            <h3><?= $formatMoney($paidSalary) ?></h3>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon">
            <i class="fa-solid fa-clock"></i>
        </div>
        <div class="stat-info">
            <span>Chưa thanh toán</span>
            <h3><?= $formatMoney($unpaidSalary) ?></h3>
        </div>
    </div>

</div>

<!-- Bộ lọc -->
<div class="content-card">

    <form method="GET" action="<?= BASE_URL ?>/" class="filter-row">

        <input type="hidden" name="page" value="payrolls">

        <div class="form-group">
            <label>Tháng</label>
            <select name="month">
                <?php for ($i = 1; $i <= 12; $i++): ?>
                    <option value="<?= $i ?>" <?= (int)$month === $i ? 'selected' : '' ?>>
                        Tháng <?= $i ?>
                    </option>
                <?php endfor; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Năm</label>
            <select name="year">
                <?php for ($i = (int)date('Y') - 2; $i <= (int)date('Y') + 1; $i++): ?>
                    <option value="<?= $i ?>" <?= (int)$year === $i ? 'selected' : '' ?>>
                        <?= $i ?>
                    </option>
                <?php endfor; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Tìm nhân viên</label>
            <input
                type="text"
                name="keyword"
                value="<?= htmlspecialchars($keyword ?? '') ?>"
                placeholder="Tên hoặc mã nhân viên..."
            >
        </div>

        <div class="form-group">
            <label>Trạng thái</label>
            <select name="status">
                <option value="">Tất cả</option>
                <option value="paid" <?= $status === 'paid' ? 'selected' : '' ?>>
                    Đã thanh toán
                </option>
                <option value="unpaid" <?= $status === 'unpaid' ? 'selected' : '' ?>>
                    Chưa thanh toán
                </option>
            </select>
        </div>

        <button type="submit" class="btn-primary">
            <i class="fa-solid fa-filter"></i>
            Lọc
        </button>

    </form>

</div>

<!-- Danh sách bảng lương -->
<div class="content-card">

    <div class="section-heading">
        <h3>
            Bảng lương tháng <?= htmlspecialchars((string)$month) ?>/<?= htmlspecialchars((string)$year) ?>
        </h3>
    </div>

    <div class="table-responsive">
        <table class="data-table">

            <thead>
                <tr>
                    <th>STT</th>
                    <th>Mã nhân viên</th>
                    <th>Nhân viên</th>
                    <th>Lương cơ bản</th>
                    <th>Tăng ca (OT)</th>
                    <th>Phụ cấp</th>
                    <th>Thưởng</th>
                    <th>BHXH</th>
                    <th>Thuế TNCN</th>
                    <th>Khấu trừ</th>
                    <th>Thực nhận</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>
            </thead>

            <tbody>

                <?php if (!empty($payrolls)): ?>

                    <?php foreach ($payrolls as $index => $payroll): ?>

                        <tr>
                            <td><?= $index + 1 ?></td>

                            <td>
                                <strong>
                                    <?= htmlspecialchars($payroll->employee_code) ?>
                                </strong>
                            </td>

                            <td>
                                <?= htmlspecialchars($payroll->full_name) ?>
                            </td>

                            <td><?= $formatMoney($payroll->base_salary) ?></td>

                            <td>
                                <?= $formatMoney($payroll->overtime_pay ?? 0) ?>
                                <?php if ((float)($payroll->overtime_hours ?? 0) > 0): ?>
                                    <br><small>(<?= (float)$payroll->overtime_hours ?>h)</small>
                                <?php endif; ?>
                            </td>

                            <td><?= $formatMoney($payroll->allowance) ?></td>

                            <td><?= $formatMoney($payroll->bonus) ?></td>

                            <td><?= $formatMoney($payroll->social_insurance ?? 0) ?></td>

                            <td><?= $formatMoney($payroll->personal_income_tax ?? 0) ?></td>

                            <td><?= $formatMoney($payroll->deduction) ?></td>

                            <td>
                                <strong>
                                    <?= $formatMoney($payroll->total_salary) ?>
                                </strong>
                            </td>

                            <td>
                                <?php if ($payroll->payment_status === 'paid'): ?>
                                    <span class="status-badge status-active">
                                        Đã thanh toán
                                    </span>
                                <?php else: ?>
                                    <span class="status-badge status-warning">
                                        Chưa thanh toán
                                    </span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <div class="employee-actions">

    <?php if ($payroll->payment_status === 'unpaid'): ?>

        <!-- Chỉnh sửa bảng lương -->
        <a
            href="<?= BASE_URL ?>/?page=payrolls&action=edit&id=<?= $payroll->id ?>"
            class="btn-secondary"
            title="Chỉnh sửa bảng lương"
        >
            <i class="fa-solid fa-pen-to-square"></i>
        </a>

        <!-- Xác nhận thanh toán (gửi bằng POST, không dùng link GET) -->
        <form
            method="POST"
            action="<?= BASE_URL ?>/?page=payrolls&action=payment"
            style="display:inline;"
            onsubmit="return confirm('Xác nhận đã thanh toán lương cho nhân viên này?')"
        >
            <input type="hidden" name="id" value="<?= (int)$payroll->id ?>">

            <button type="submit" class="btn-success" title="Thanh toán">
                <i class="fa-solid fa-money-bill-transfer"></i>
            </button>
        </form>

    <?php else: ?>

        <span class="status-badge status-active">
            Đã hoàn tất
        </span>

    <?php endif; ?>

</div>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="13" style="text-align:center; padding:30px;">
                            <i class="fa-solid fa-money-bill-wave"></i>
                            <p>Chưa có bảng lương trong tháng này.</p>
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>
    </div>

</div>

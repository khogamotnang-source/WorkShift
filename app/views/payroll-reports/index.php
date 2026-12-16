
<?php
$formatMoney = function ($amount) {
    return number_format((float)$amount, 0, ',', '.') . ' đ';
};

$totalEmployees = (int)($statistics->total_employees ?? 0);
$totalSalary = (float)($statistics->total_salary ?? 0);
$paidSalary = (float)($statistics->paid_salary ?? 0);
$unpaidSalary = (float)($statistics->unpaid_salary ?? 0);
$paidEmployees = (int)($statistics->paid_employees ?? 0);
$unpaidEmployees = (int)($statistics->unpaid_employees ?? 0);

$months = [
    1 => 'Tháng 1', 2 => 'Tháng 2', 3 => 'Tháng 3',
    4 => 'Tháng 4', 5 => 'Tháng 5', 6 => 'Tháng 6',
    7 => 'Tháng 7', 8 => 'Tháng 8', 9 => 'Tháng 9',
    10 => 'Tháng 10', 11 => 'Tháng 11', 12 => 'Tháng 12'
];

$yearLabels = [];
$totalSalaryData = [];
$paidSalaryData = [];
$unpaidSalaryData = [];

foreach ($yearlyStatistics as $item) {
    $yearLabels[] = 'Tháng ' . $item->payroll_month;
    $totalSalaryData[] = (float)$item->total_salary;
    $paidSalaryData[] = (float)$item->paid_salary;
    $unpaidSalaryData[] = (float)$item->unpaid_salary;
}

$departmentLabels = [];
$departmentSalaryData = [];

foreach ($departmentStatistics as $item) {
    $departmentLabels[] = $item->department_name ?? 'Chưa phân phòng ban';
    $departmentSalaryData[] = (float)$item->total_salary;
}
?>

<div class="page-heading">
    <div>
        <h1>Báo cáo tiền lương</h1>
        <p>Tổng quan quỹ lương và tình hình thanh toán nhân sự</p>
    </div>
</div>

<!-- BỘ LỌC -->
<div class="content-card">
    <form method="GET" action="<?= BASE_URL ?>/" class="filter-row">

        <input type="hidden" name="page" value="payroll-reports">

        <div class="form-group">
            <label>Tháng</label>
            <select name="month">
                <?php foreach ($months as $number => $label): ?>
                    <option value="<?= $number ?>"
                        <?= (int)$month === $number ? 'selected' : '' ?>>
                        <?= $label ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Năm</label>
            <input type="number"
                   name="year"
                   value="<?= (int)$year ?>"
                   min="2020"
                   max="2100">
        </div>

        <button type="submit" class="btn-primary">
            <i class="fa-solid fa-filter"></i>
            Xem báo cáo
        </button>

        <a href="<?= BASE_URL ?>/?page=payroll-reports&action=export&month=<?= (int)$month ?>&year=<?= (int)$year ?>"
           class="btn-secondary">
            <i class="fa-solid fa-file-excel"></i>
            Xuất Excel (CSV)
        </a>

    </form>
</div>

<!-- THỐNG KÊ -->
<div class="stats-grid">

    <div class="stat-card">
        <div class="stat-icon">
            <i class="fa-solid fa-users"></i>
        </div>
        <div class="stat-info">
            <span>Tổng nhân viên</span>
            <h3><?= number_format($totalEmployees) ?></h3>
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
            <small><?= $paidEmployees ?> nhân viên</small>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon">
            <i class="fa-solid fa-clock"></i>
        </div>
        <div class="stat-info">
            <span>Chưa thanh toán</span>
            <h3><?= $formatMoney($unpaidSalary) ?></h3>
            <small><?= $unpaidEmployees ?> nhân viên</small>
        </div>
    </div>

</div>

<!-- BIỂU ĐỒ QUỸ LƯƠNG THEO NĂM -->
<div class="content-card">

    <div class="section-heading">
        <div>
            <h3>Biến động quỹ lương năm <?= (int)$year ?></h3>
            <p>Theo dõi tổng lương, đã trả và chưa trả qua các tháng</p>
        </div>
    </div>

    <div class="payroll-chart-box">
        <canvas id="yearlyPayrollChart"></canvas>
    </div>

    <div style="margin-top:16px; padding:12px 16px; background:#f8fafc; border-radius:6px; border:1px solid #e2e8f0; display:flex; gap:24px; flex-wrap:wrap;">
        <div>
            <span>Tổng quỹ lương năm <?= (int)$year ?>:</span>
            <strong><?= $formatMoney($yearlyTotalSalary ?? 0) ?></strong>
        </div>

        <?php if (!empty($peakMonth)): ?>
            <div>
                <span>Tháng chi phí cao nhất:</span>
                <strong>
                    Tháng <?= (int)$peakMonth->payroll_month ?>/<?= (int)$year ?>
                    (<?= $formatMoney($peakMonth->total_salary) ?> - <?= (int)$peakMonth->total_employees ?> nhân viên)
                </strong>
            </div>
        <?php endif; ?>
    </div>

    <?php if (!empty($yearlyStatistics)): ?>
        <div class="table-responsive" style="margin-top:16px;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Tháng</th>
                        <th>Số nhân viên</th>
                        <th>Tổng quỹ lương</th>
                        <th>Đã thanh toán</th>
                        <th>Chưa thanh toán</th>
                        <th>So với tháng trước</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($yearlyStatistics as $row): ?>
                        <?php
                        $isPeak = !empty($peakMonth)
                            && (int)$row->payroll_month === (int)$peakMonth->payroll_month;
                        ?>
                        <tr>
                            <td>
                                <strong>Tháng <?= (int)$row->payroll_month ?></strong>
                                <?php if ($isPeak): ?>
                                    <span class="status-badge status-active" style="margin-left:6px;">Cao nhất</span>
                                <?php endif; ?>
                            </td>
                            <td><?= (int)$row->total_employees ?></td>
                            <td><strong><?= $formatMoney($row->total_salary) ?></strong></td>
                            <td><?= $formatMoney($row->paid_salary) ?></td>
                            <td><?= $formatMoney($row->unpaid_salary) ?></td>
                            <td>
                                <?php if ($row->diff_amount === null): ?>
                                    —
                                <?php else: ?>
                                    <?php
                                    $sign = $row->diff_amount > 0 ? '+' : '';
                                    $pct = $row->diff_percent !== null ? " ({$sign}{$row->diff_percent}%)" : '';
                                    ?>
                                    <?= $sign . $formatMoney($row->diff_amount) . $pct ?>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

</div>

<!-- QUỸ LƯƠNG THEO PHÒNG BAN -->
<div class="content-card">

    <div class="section-heading">
        <div>
            <h3>Quỹ lương theo phòng ban</h3>
            <p>
                Chi tiết tiền lương trong
                <?= $months[$month] ?>
                năm <?= (int)$year ?>
            </p>
        </div>
    </div>

    <div class="payroll-chart-box payroll-chart-box-small">
        <canvas id="departmentPayrollChart"></canvas>
    </div>

    <div class="table-responsive">
        <table class="data-table">

            <thead>
                <tr>
                    <th>Phòng ban</th>
                    <th>Số nhân viên</th>
                    <th>Lương cơ bản</th>
                    <th>Phụ cấp</th>
                    <th>Thưởng</th>
                    <th>Khấu trừ</th>
                    <th>Tổng lương</th>
                    <th>Đã trả</th>
                    <th>Chưa trả</th>
                </tr>
            </thead>

            <tbody>

                <?php if (empty($departmentStatistics)): ?>

                    <tr>
                        <td colspan="9" style="text-align:center; padding:30px;">
                            Chưa có dữ liệu bảng lương trong tháng này.
                        </td>
                    </tr>

                <?php else: ?>

                    <?php foreach ($departmentStatistics as $department): ?>

                        <tr>
                            <td>
                                <strong>
                                    <?= htmlspecialchars($department->department_name ?? 'Chưa phân phòng ban') ?>
                                </strong>
                            </td>

                            <td><?= (int)$department->total_employees ?></td>

                            <td><?= $formatMoney($department->base_salary) ?></td>

                            <td><?= $formatMoney($department->allowance) ?></td>

                            <td><?= $formatMoney($department->bonus) ?></td>

                            <td><?= $formatMoney($department->deduction) ?></td>

                            <td>
                                <strong>
                                    <?= $formatMoney($department->total_salary) ?>
                                </strong>
                            </td>

                            <td><?= $formatMoney($department->paid_salary) ?></td>

                            <td><?= $formatMoney($department->unpaid_salary) ?></td>
                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

            </tbody>

        </table>
    </div>

</div>

<!-- CHART.JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const yearlyLabels = <?= json_encode($yearLabels, JSON_UNESCAPED_UNICODE) ?>;
const totalSalaryData = <?= json_encode($totalSalaryData) ?>;
const paidSalaryData = <?= json_encode($paidSalaryData) ?>;
const unpaidSalaryData = <?= json_encode($unpaidSalaryData) ?>;

const departmentLabels = <?= json_encode($departmentLabels, JSON_UNESCAPED_UNICODE) ?>;
const departmentSalaryData = <?= json_encode($departmentSalaryData) ?>;

const moneyFormat = value =>
    new Intl.NumberFormat('vi-VN').format(value) + ' đ';

// BIỂU ĐỒ QUỸ LƯƠNG THEO THÁNG
new Chart(document.getElementById('yearlyPayrollChart'), {
    type: 'line',

    data: {
        labels: yearlyLabels,

        datasets: [
            {
                label: 'Tổng quỹ lương',
                data: totalSalaryData,
                borderColor: '#243B64',
                backgroundColor: 'rgba(36,59,100,0.10)',
                fill: true,
                tension: 0.35
            },
            {
                label: 'Đã thanh toán',
                data: paidSalaryData,
                borderColor: '#198754',
                tension: 0.35
            },
            {
                label: 'Chưa thanh toán',
                data: unpaidSalaryData,
                borderColor: '#D5A64A',
                tension: 0.35
            }
        ]
    },

    options: {
        responsive: true,
        maintainAspectRatio: false,

        interaction: {
            intersect: false,
            mode: 'index'
        },

        plugins: {
            tooltip: {
                callbacks: {
                    label: context =>
                        context.dataset.label + ': ' + moneyFormat(context.raw)
                }
            }
        },

        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: value => moneyFormat(value)
                }
            }
        }
    }
});

// BIỂU ĐỒ QUỸ LƯƠNG THEO PHÒNG BAN
new Chart(document.getElementById('departmentPayrollChart'), {
    type: 'bar',

    data: {
        labels: departmentLabels,

        datasets: [{
            label: 'Tổng quỹ lương',
            data: departmentSalaryData,
            backgroundColor: '#243B64',
            borderRadius: 7
        }]
    },

    options: {
        responsive: true,
        maintainAspectRatio: false,

        plugins: {
            tooltip: {
                callbacks: {
                    label: context => moneyFormat(context.raw)
                }
            },

            legend: {
                display: false
            }
        },

        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: value => moneyFormat(value)
                }
            }
        }
    }
});
</script>

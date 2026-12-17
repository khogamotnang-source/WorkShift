<?php
$formatMoney = function ($amount) {
    return number_format((float)$amount, 0, ',', '.') . ' đ';
};
$gross = (float)$payroll->base_salary + (float)($payroll->overtime_pay ?? 0) + (float)$payroll->allowance + (float)$payroll->bonus;
$totalDeductions = (float)($payroll->social_insurance ?? 0) + (float)($payroll->personal_income_tax ?? 0) + (float)$payroll->deduction;
$backUrl = !empty($isAdminOrHr)
    ? '/?page=payrolls&month=' . (int)$payroll->payroll_month . '&year=' . (int)$payroll->payroll_year
    : '/?page=payrolls&action=myPayrolls';
?>

<div class="page-heading no-print">
    <div>
        <h1>Phiếu lương chi tiết</h1>
        <p>Kỳ lương tháng <?= str_pad((string)$payroll->payroll_month, 2, '0', STR_PAD_LEFT) ?>/<?= (int)$payroll->payroll_year ?></p>
    </div>

    <div style="display:flex; gap:10px;">
        <a href="<?= BASE_URL . $backUrl ?>" class="btn btn-secondary">
            <i class="fa-solid fa-arrow-left"></i> Quay lại
        </a>
        <button type="button" onclick="window.print()" class="btn btn-primary">
            <i class="fa-solid fa-print"></i> In / Lưu PDF
        </button>
    </div>
</div>

<div class="content-card payslip-sheet" style="max-width: 820px; margin: 0 auto;">
    <div style="display:flex; justify-content:space-between; align-items:flex-start; border-bottom:2px solid #e2e8f0; padding-bottom:16px; margin-bottom:20px;">
        <div>
            <h2 style="margin:0; color:#1e293b;">WORKSHIFT HRM</h2>
            <p style="margin:4px 0 0; color:#64748b; font-size:13px;">Phiếu Thanh Toán Lương Nhân Viên (Payslip)</p>
        </div>
        <div style="text-align:right;">
            <div style="font-weight:700; font-size:16px; color:#2563eb;">
                KỲ LƯƠNG <?= str_pad((string)$payroll->payroll_month, 2, '0', STR_PAD_LEFT) ?>/<?= (int)$payroll->payroll_year ?>
            </div>
            <div style="font-size:12px; color:#64748b; margin-top:4px;">
                Mã phiếu: #PL-<?= str_pad((string)$payroll->id, 5, '0', STR_PAD_LEFT) ?>
            </div>
        </div>
    </div>

    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap:12px; margin-bottom:24px; background:#f8fafc; padding:14px 16px; border-radius:10px;">
        <div>
            <div style="font-size:12px; color:#64748b;">Họ và tên</div>
            <strong><?= htmlspecialchars($payroll->full_name) ?></strong>
        </div>
        <div>
            <div style="font-size:12px; color:#64748b;">Mã nhân viên</div>
            <strong><?= htmlspecialchars($payroll->employee_code) ?></strong>
        </div>
        <div>
            <div style="font-size:12px; color:#64748b;">Phòng ban</div>
            <strong><?= htmlspecialchars($payroll->department_name ?? '—') ?></strong>
        </div>
        <div>
            <div style="font-size:12px; color:#64748b;">Hợp đồng</div>
            <strong><?= htmlspecialchars($payroll->contract_code) ?></strong>
        </div>
        <div>
            <div style="font-size:12px; color:#64748b;">Trạng thái thanh toán</div>
            <strong>
                <?= $payroll->payment_status === 'paid'
                    ? 'Đã thanh toán' . (!empty($payroll->payment_date) ? ' (' . date('d/m/Y', strtotime($payroll->payment_date)) . ')' : '')
                    : 'Chưa thanh toán' ?>
            </strong>
        </div>
    </div>

    <table class="data-table" style="margin-bottom: 20px;">
        <thead>
            <tr>
                <th>Khoản mục thu nhập</th>
                <th style="text-align:right;">Số tiền</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Lương cơ bản theo hợp đồng</td>
                <td style="text-align:right;"><?= $formatMoney($payroll->base_salary) ?></td>
            </tr>
            <tr>
                <td>Lương tăng ca (<?= number_format((float)($payroll->overtime_hours ?? 0), 1) ?> giờ OT)</td>
                <td style="text-align:right;"><?= $formatMoney($payroll->overtime_pay ?? 0) ?></td>
            </tr>
            <tr>
                <td>Phụ cấp</td>
                <td style="text-align:right;"><?= $formatMoney($payroll->allowance) ?></td>
            </tr>
            <tr>
                <td>Thưởng</td>
                <td style="text-align:right;"><?= $formatMoney($payroll->bonus) ?></td>
            </tr>
            <tr style="background:#f8fafc;">
                <td><strong>Tổng thu nhập (Gross)</strong></td>
                <td style="text-align:right;"><strong><?= $formatMoney($gross) ?></strong></td>
            </tr>
        </tbody>
    </table>

    <table class="data-table" style="margin-bottom: 20px;">
        <thead>
            <tr>
                <th>Các khoản khấu trừ</th>
                <th style="text-align:right;">Số tiền</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>BHXH / BHYT / BHTN (10.5%)</td>
                <td style="text-align:right;">-<?= $formatMoney($payroll->social_insurance ?? 0) ?></td>
            </tr>
            <tr>
                <td>Thuế thu nhập cá nhân (TNCN)</td>
                <td style="text-align:right;">-<?= $formatMoney($payroll->personal_income_tax ?? 0) ?></td>
            </tr>
            <tr>
                <td>Khấu trừ khác</td>
                <td style="text-align:right;">-<?= $formatMoney($payroll->deduction) ?></td>
            </tr>
            <tr style="background:#f8fafc;">
                <td><strong>Tổng khấu trừ</strong></td>
                <td style="text-align:right;"><strong>-<?= $formatMoney($totalDeductions) ?></strong></td>
            </tr>
        </tbody>
    </table>

    <div style="display:flex; justify-content:space-between; align-items:center; padding:16px 20px; background:#eff6ff; border:1px solid #bfdbfe; border-radius:12px;">
        <span style="font-size:15px; font-weight:700; color:#1e3a8a;">THỰC NHẬN (NET SALARY)</span>
        <span style="font-size:22px; font-weight:800; color:#1d4ed8;"><?= $formatMoney($payroll->total_salary) ?></span>
    </div>

    <?php if (!empty($payroll->note)): ?>
        <p style="margin-top:16px; font-size:13px; color:#475569;">
            <strong>Ghi chú:</strong> <?= htmlspecialchars($payroll->note) ?>
        </p>
    <?php endif; ?>
</div>

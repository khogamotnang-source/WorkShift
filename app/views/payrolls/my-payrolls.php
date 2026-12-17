<?php
$formatMoney = function ($amount) {
    return number_format((float)$amount, 0, ',', '.') . ' đ';
};
?>

<div class="page-heading">
    <div>
        <h1>Phiếu lương của tôi</h1>
        <p>Tra cứu chi tiết lương, tăng ca, bảo hiểm và thuế TNCN theo từng tháng</p>
    </div>
</div>

<div class="content-card">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Kỳ lương</th>
                    <th>Hợp đồng</th>
                    <th>Lương cơ bản</th>
                    <th>Tăng ca (OT)</th>
                    <th>Phụ cấp</th>
                    <th>Thưởng</th>
                    <th>BHXH</th>
                    <th>Thuế TNCN</th>
                    <th>Khấu trừ</th>
                    <th>Thực nhận</th>
                    <th>Trạng thái</th>
                    <th>Phiếu lương</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($payrolls)): ?>
                    <?php foreach ($payrolls as $payroll): ?>
                        <tr>
                            <td><strong><?= (int)$payroll->payroll_month ?>/<?= (int)$payroll->payroll_year ?></strong></td>
                            <td><?= htmlspecialchars($payroll->contract_code) ?></td>
                            <td><?= $formatMoney($payroll->base_salary) ?></td>
                            <td><?= $formatMoney($payroll->overtime_pay ?? 0) ?></td>
                            <td><?= $formatMoney($payroll->allowance) ?></td>
                            <td><?= $formatMoney($payroll->bonus) ?></td>
                            <td><?= $formatMoney($payroll->social_insurance ?? 0) ?></td>
                            <td><?= $formatMoney($payroll->personal_income_tax ?? 0) ?></td>
                            <td><?= $formatMoney($payroll->deduction) ?></td>
                            <td><strong><?= $formatMoney($payroll->total_salary) ?></strong></td>
                            <td>
                                <?php if ($payroll->payment_status === 'paid'): ?>
                                    <span class="status-badge status-active">
                                        Đã trả<?= !empty($payroll->payment_date) ? ' (' . date('d/m/Y', strtotime($payroll->payment_date)) . ')' : '' ?>
                                    </span>
                                <?php else: ?>
                                    <span class="status-badge status-warning">Chưa thanh toán</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="<?= BASE_URL ?>/?page=payrolls&action=payslip&id=<?= (int)$payroll->id ?>"
                                   class="btn btn-secondary"
                                   style="padding: 5px 10px; font-size: 12px;">
                                    <i class="fa-solid fa-print"></i> Xem / In
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="12" style="text-align:center; padding:24px;">
                            Bạn chưa có phiếu lương nào.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

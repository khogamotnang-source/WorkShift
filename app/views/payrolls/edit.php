
<?php
$formatMoney = function ($amount) {
    return number_format((float)$amount, 0, ',', '.') . ' đ';
};
?>

<div class="page-heading">
    <div>
        <h1>Chỉnh sửa bảng lương</h1>
        <p>Cập nhật phụ cấp, tiền thưởng và khấu trừ</p>
    </div>

    <a href="<?= BASE_URL ?>/?page=payrolls&month=<?= (int)$payroll->payroll_month ?>&year=<?= (int)$payroll->payroll_year ?>"
       class="btn-secondary">
        <i class="fa-solid fa-arrow-left"></i>
        Quay lại
    </a>
</div>

<div class="content-card">
    <div class="section-heading">
        <h3>Thông tin nhân viên</h3>
    </div>

    <div class="form-grid">
        <div class="form-group">
            <label>Mã nhân viên</label>
            <input type="text"
                   value="<?= htmlspecialchars($payroll->employee_code) ?>"
                   readonly>
        </div>

        <div class="form-group">
            <label>Họ và tên</label>
            <input type="text"
                   value="<?= htmlspecialchars($payroll->full_name) ?>"
                   readonly>
        </div>

        <div class="form-group">
            <label>Phòng ban</label>
            <input type="text"
                   value="<?= htmlspecialchars($payroll->department_name ?? '') ?>"
                   readonly>
        </div>

        <div class="form-group">
            <label>Kỳ lương</label>
            <input type="text"
                   value="<?= (int)$payroll->payroll_month ?>/<?= (int)$payroll->payroll_year ?>"
                   readonly>
        </div>

        <div class="form-group">
            <label>Lương cơ bản</label>
            <input type="text"
                   value="<?= $formatMoney($payroll->base_salary) ?>"
                   readonly>
        </div>

        <div class="form-group">
            <label>Mã hợp đồng</label>
            <input type="text"
                   value="<?= htmlspecialchars($payroll->contract_code) ?>"
                   readonly>
        </div>
    </div>
</div>

<div class="content-card">
    <div class="section-heading">
        <h3>Điều chỉnh tiền lương</h3>
    </div>

    <form method="POST"
          action="<?= BASE_URL ?>/?page=payrolls&action=update">

        <input type="hidden" name="id"
               value="<?= (int)$payroll->id ?>">

        <div class="form-grid">

            <div class="form-group">
                <label>Giờ tăng ca (OT)</label>
                <input type="number"
                       name="overtime_hours"
                       min="0"
                       step="0.5"
                       value="<?= (float)($payroll->overtime_hours ?? 0) ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Phụ cấp (VNĐ)</label>
                <input type="number"
                       name="allowance"
                       min="0"
                       step="1000"
                       value="<?= (float)$payroll->allowance ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Tiền thưởng (VNĐ)</label>
                <input type="number"
                       name="bonus"
                       min="0"
                       step="1000"
                       value="<?= (float)$payroll->bonus ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Khấu trừ khác (VNĐ)</label>
                <input type="number"
                       name="deduction"
                       min="0"
                       step="1000"
                       value="<?= (float)$payroll->deduction ?>"
                       required>
            </div>

            <div class="form-group">
                <label>
                    <input type="checkbox" name="apply_statutory" value="1"
                        <?= ((float)($payroll->social_insurance ?? 0) > 0 || (float)($payroll->personal_income_tax ?? 0) > 0) ? 'checked' : '' ?>>
                    Tự động khấu trừ BHXH (10.5%) &amp; Thuế TNCN
                </label>
                <small>
                    BHXH hiện tại: <?= $formatMoney($payroll->social_insurance ?? 0) ?> |
                    Thuế TNCN hiện tại: <?= $formatMoney($payroll->personal_income_tax ?? 0) ?>
                </small>
            </div>

            <div class="form-group">
                <label>Thực nhận hiện tại</label>
                <input type="text"
                       value="<?= $formatMoney($payroll->total_salary) ?>"
                       readonly>
            </div>

            <div class="form-group form-group-full">
                <label>Ghi chú</label>
                <textarea name="note"
                          rows="4"
                          placeholder="Nhập ghi chú nếu có..."><?= htmlspecialchars($payroll->note ?? '') ?></textarea>
            </div>

        </div>

        <div class="form-actions">
            <a href="<?= BASE_URL ?>/?page=payrolls"
               class="btn-secondary">
                Hủy
            </a>

            <button type="submit" class="btn-primary"
                    onclick="return confirm('Bạn có chắc chắn muốn cập nhật bảng lương này?')">
                <i class="fa-solid fa-floppy-disk"></i>
                Lưu thay đổi
            </button>
        </div>

    </form>
</div>

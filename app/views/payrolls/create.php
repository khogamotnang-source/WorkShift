
<?php
$getValue = function ($employee, $key) {
    if (is_array($employee)) {
        return $employee[$key] ?? '';
    }

    if (is_object($employee)) {
        return $employee->$key ?? '';
    }

    return '';
};
?>

<div class="page-heading">
    <div>
        <h1>Tạo bảng lương</h1>
        <p>Nhập thông tin lương cho nhân viên theo tháng</p>
    </div>

    <a href="<?= BASE_URL ?>/?page=payrolls" class="btn-secondary">
        <i class="fa-solid fa-arrow-left"></i>
        Quay lại
    </a>
</div>

<div class="content-card">

    <form method="POST" action="<?= BASE_URL ?>/?page=payrolls&action=store">

        <div class="form-grid">

            <div class="form-group">
                <label>Nhân viên <span style="color:red">*</span></label>

                <select name="employee_id" required>
                    <option value="">-- Chọn nhân viên --</option>

                    <?php foreach ($employees as $employee): ?>

                        <?php
                        $id = $getValue($employee, 'id');
                        $code = $getValue($employee, 'employee_code');
                        $name = $getValue($employee, 'full_name');
                        ?>

                        <option value="<?= (int)$id ?>">
                            <?= htmlspecialchars($code . ' - ' . $name) ?>
                        </option>

                    <?php endforeach; ?>

                </select>

                <small>
                    Chỉ nhân viên có hợp đồng hiệu lực và mức lương hợp lệ mới tạo được bảng lương.
                </small>
            </div>

            <div class="form-group">
                <label>Tháng lương <span style="color:red">*</span></label>

                <select name="payroll_month" required>
                    <?php for ($i = 1; $i <= 12; $i++): ?>
                        <option
                            value="<?= $i ?>"
                            <?= $i === (int)date('n') ? 'selected' : '' ?>
                        >
                            Tháng <?= $i ?>
                        </option>
                    <?php endfor; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Năm lương <span style="color:red">*</span></label>

                <select name="payroll_year" required>
                    <?php for ($i = (int)date('Y') - 2; $i <= (int)date('Y') + 1; $i++): ?>
                        <option
                            value="<?= $i ?>"
                            <?= $i === (int)date('Y') ? 'selected' : '' ?>
                        >
                            <?= $i ?>
                        </option>
                    <?php endfor; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Giờ tăng ca (OT)</label>

                <input
                    type="number"
                    name="overtime_hours"
                    min="0"
                    step="0.5"
                    value="0"
                    placeholder="Nhập số giờ OT"
                >
            </div>

            <div class="form-group">
                <label>Phụ cấp (VNĐ)</label>

                <input
                    type="number"
                    name="allowance"
                    min="0"
                    step="1000"
                    value="0"
                    placeholder="Nhập tiền phụ cấp"
                >
            </div>

            <div class="form-group">
                <label>Thưởng (VNĐ)</label>

                <input
                    type="number"
                    name="bonus"
                    min="0"
                    step="1000"
                    value="0"
                    placeholder="Nhập tiền thưởng"
                >
            </div>

            <div class="form-group">
                <label>Khấu trừ khác (VNĐ)</label>

                <input
                    type="number"
                    name="deduction"
                    min="0"
                    step="1000"
                    value="0"
                    placeholder="Nhập tiền khấu trừ"
                >
            </div>

            <div class="form-group">
                <label>
                    <input type="checkbox" name="apply_statutory" value="1" checked>
                    Tự động khấu trừ BHXH (10.5%) &amp; Thuế TNCN
                </label>
            </div>

        </div>

        <div class="form-group">
            <label>Ghi chú</label>

            <textarea
                name="note"
                rows="4"
                placeholder="Nhập ghi chú về bảng lương nếu có..."
            ></textarea>
        </div>

        <div class="form-actions">

            <button type="submit" class="btn-primary">
                <i class="fa-solid fa-floppy-disk"></i>
                Tạo bảng lương
            </button>

            <a href="<?= BASE_URL ?>/?page=payrolls" class="btn-secondary">
                Hủy
            </a>

        </div>

    </form>

</div>

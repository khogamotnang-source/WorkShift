
<?php
// Hỗ trợ dữ liệu nhân viên dạng mảng hoặc object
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
        <h1>Thêm chấm công</h1>
        <p>Tạo bản ghi chấm công cho nhân viên</p>
    </div>

    <a href="<?= BASE_URL ?>/?page=attendances" class="btn-secondary">
        <i class="fa-solid fa-arrow-left"></i>
        Quay lại
    </a>
</div>

<div class="content-card">
    <form action="<?= BASE_URL ?>/?page=attendances&action=store" method="POST">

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

                    <option value="<?= htmlspecialchars((string)$id) ?>">
                        <?= htmlspecialchars((string)$code) ?>
                        -
                        <?= htmlspecialchars((string)$name) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Ngày chấm công <span style="color:red">*</span></label>

            <input
                type="date"
                name="attendance_date"
                value="<?= date('Y-m-d') ?>"
                required
            >
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Giờ vào</label>
                <input type="time" name="check_in">
            </div>

            <div class="form-group">
                <label>Giờ ra</label>
                <input type="time" name="check_out">
            </div>
        </div>

        <div class="form-group">
            <label>Trạng thái</label>

            <select name="status" required>
                <option value="present">Có mặt</option>
                <option value="late">Đi muộn</option>
                <option value="half_day">Làm nửa ngày</option>
                <option value="absent">Vắng mặt</option>
                <option value="leave">Nghỉ phép</option>
            </select>
        </div>

        <div class="form-group">
            <label>Ghi chú</label>

            <textarea
                name="note"
                rows="4"
                placeholder="Nhập ghi chú nếu có..."
            ></textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary">
                <i class="fa-solid fa-floppy-disk"></i>
                Lưu chấm công
            </button>

            <a href="<?= BASE_URL ?>/?page=attendances" class="btn-secondary">
                Hủy
            </a>
        </div>

    </form>
</div>

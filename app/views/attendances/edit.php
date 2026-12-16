<div class="page-heading">
    <div>
        <h1>Chỉnh sửa chấm công</h1>
        <p>Cập nhật thông tin chấm công cho nhân viên</p>
    </div>

    <a href="<?= BASE_URL ?>/?page=attendances&date=<?= urlencode($attendance['attendance_date'] ?? '') ?>" class="btn-secondary">
        <i class="fa-solid fa-arrow-left"></i>
        Quay lại
    </a>
</div>

<div class="content-card">
    <form action="<?= BASE_URL ?>/?page=attendances&action=update" method="POST">
        <input type="hidden" name="id" value="<?= (int)$attendance['id'] ?>">

        <div class="form-group">
            <label>Nhân viên <span style="color:red">*</span></label>
            <select name="employee_id" required>
                <?php foreach ($employees as $employee): ?>
                    <option value="<?= (int)$employee['id'] ?>"
                        <?= (int)$employee['id'] === (int)$attendance['employee_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($employee['employee_code'] . ' - ' . $employee['full_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Ngày chấm công <span style="color:red">*</span></label>
            <input type="date" name="attendance_date"
                   value="<?= htmlspecialchars($attendance['attendance_date'] ?? '') ?>" required>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Giờ vào</label>
                <input type="time" name="check_in"
                       value="<?= htmlspecialchars(!empty($attendance['check_in']) ? substr($attendance['check_in'], 0, 5) : '') ?>">
            </div>

            <div class="form-group">
                <label>Giờ ra</label>
                <input type="time" name="check_out"
                       value="<?= htmlspecialchars(!empty($attendance['check_out']) ? substr($attendance['check_out'], 0, 5) : '') ?>">
            </div>
        </div>

        <div class="form-group">
            <label>Trạng thái</label>
            <select name="status" required>
                <option value="present" <?= ($attendance['status'] ?? '') === 'present' ? 'selected' : '' ?>>Có mặt</option>
                <option value="late" <?= ($attendance['status'] ?? '') === 'late' ? 'selected' : '' ?>>Đi muộn</option>
                <option value="half_day" <?= ($attendance['status'] ?? '') === 'half_day' ? 'selected' : '' ?>>Làm nửa ngày</option>
                <option value="absent" <?= ($attendance['status'] ?? '') === 'absent' ? 'selected' : '' ?>>Vắng mặt</option>
                <option value="leave" <?= ($attendance['status'] ?? '') === 'leave' ? 'selected' : '' ?>>Nghỉ phép</option>
            </select>
        </div>

        <div class="form-group">
            <label>Ghi chú</label>
            <textarea name="note" rows="4"><?= htmlspecialchars($attendance['note'] ?? '') ?></textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary">
                <i class="fa-solid fa-floppy-disk"></i>
                Lưu thay đổi
            </button>

            <a href="<?= BASE_URL ?>/?page=attendances&date=<?= urlencode($attendance['attendance_date'] ?? '') ?>" class="btn-secondary">
                Hủy
            </a>
        </div>
    </form>
</div>

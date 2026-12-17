
<div class="page-heading">
    <div>
        <h1>Sửa thông tin nhân viên</h1>
        <p>Cập nhật hồ sơ nhân viên WorkShift</p>
    </div>
</div>

<div class="content-card form-card">

    <?php if (!empty($error)): ?>
        <div class="login-error">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?= BASE_URL ?>/?page=employees&action=update">

        <input type="hidden" name="id"
               value="<?= (int)$employee['id'] ?>">

        <div class="form-group">
            <label>Mã nhân viên *</label>
            <input type="text" name="employee_code" required
                   value="<?= htmlspecialchars($employee['employee_code'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Họ và tên *</label>
            <input type="text" name="full_name" required
                   value="<?= htmlspecialchars($employee['full_name'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Giới tính</label>
            <select name="gender">
                <option value="">Chọn giới tính</option>
                <option value="male" <?= ($employee['gender'] ?? '') === 'male' ? 'selected' : '' ?>>Nam</option>
                <option value="female" <?= ($employee['gender'] ?? '') === 'female' ? 'selected' : '' ?>>Nữ</option>
                <option value="other" <?= ($employee['gender'] ?? '') === 'other' ? 'selected' : '' ?>>Khác</option>
            </select>
        </div>

        <div class="form-group">
            <label>Ngày sinh</label>
            <input type="date" name="date_of_birth"
                   value="<?= htmlspecialchars($employee['date_of_birth'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Số điện thoại</label>
            <input type="text" name="phone"
                   value="<?= htmlspecialchars($employee['phone'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email"
                   value="<?= htmlspecialchars($employee['email'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Địa chỉ</label>
            <input type="text" name="address"
                   value="<?= htmlspecialchars($employee['address'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Ngày vào làm</label>
            <input type="date" name="hire_date"
                   value="<?= htmlspecialchars($employee['hire_date'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Phòng ban</label>
            <select name="department_id">
                <option value="">Chọn phòng ban</option>
                <?php foreach ($departments as $department): ?>
                    <option
                        value="<?= (int)$department['id'] ?>"
                        <?= (string)($employee['department_id'] ?? '') === (string)$department['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($department['department_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Chức vụ</label>
            <select name="position_id">
                <option value="">Chọn chức vụ</option>
                <?php foreach ($positions as $position): ?>
                    <option
                        value="<?= (int)$position['id'] ?>"
                        <?= (string)($employee['position_id'] ?? '') === (string)$position['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($position['position_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Trạng thái</label>
            <select name="employment_status">
                <option value="working" <?= ($employee['employment_status'] ?? '') === 'working' ? 'selected' : '' ?>>
                    Đang làm việc
                </option>
                <option value="on_leave" <?= ($employee['employment_status'] ?? '') === 'on_leave' ? 'selected' : '' ?>>
                    Nghỉ phép
                </option>
                <option value="resigned" <?= ($employee['employment_status'] ?? '') === 'resigned' ? 'selected' : '' ?>>
                    Đã nghỉ việc
                </option>
            </select>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary">
                <i class="fa-solid fa-floppy-disk"></i>
                Lưu thay đổi
            </button>

            <a href="<?= BASE_URL ?>/?page=employees" class="btn-secondary">
                Hủy
            </a>
        </div>

    </form>

</div>

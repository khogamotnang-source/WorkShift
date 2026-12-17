
<div class="page-heading">
    <div>
        <h1>Thêm nhân viên mới</h1>
        <p>Nhập thông tin hồ sơ nhân viên</p>
    </div>
</div>

<div class="content-card form-card">

    <?php if (!empty($error)): ?>
        <div class="login-error">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?= BASE_URL ?>/?page=employees&action=store">

        <div class="form-group">
            <label>Mã nhân viên (tạo tự động)</label>
            <input type="text" name="employee_code" readonly
                   style="background:#f1f5f9; color:#334155; font-weight:700;"
                   value="<?= htmlspecialchars($old['employee_code'] ?? '') ?>">
            <small>Hệ thống tự động cấp mã tiếp theo và tạo tài khoản + mật khẩu khởi tạo khi lưu.</small>
        </div>

        <div class="form-group">
            <label>Họ và tên *</label>
            <input type="text" name="full_name" required placeholder="Nhập họ và tên"
                   value="<?= htmlspecialchars($old['full_name'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Giới tính</label>
            <select name="gender">
                <option value="">Chọn giới tính</option>
                <option value="male" <?= ($old['gender'] ?? '') === 'male' ? 'selected' : '' ?>>Nam</option>
                <option value="female" <?= ($old['gender'] ?? '') === 'female' ? 'selected' : '' ?>>Nữ</option>
                <option value="other" <?= ($old['gender'] ?? '') === 'other' ? 'selected' : '' ?>>Khác</option>
            </select>
        </div>

        <div class="form-group">
            <label>Ngày sinh</label>
            <input type="date" name="date_of_birth"
                   value="<?= htmlspecialchars($old['date_of_birth'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Số điện thoại</label>
            <input type="text" name="phone"
                   value="<?= htmlspecialchars($old['phone'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email"
                   value="<?= htmlspecialchars($old['email'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Địa chỉ</label>
            <input type="text" name="address"
                   value="<?= htmlspecialchars($old['address'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Ngày vào làm</label>
            <input type="date" name="hire_date"
                   value="<?= htmlspecialchars($old['hire_date'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Phòng ban</label>
            <select name="department_id">
                <option value="">Chọn phòng ban</option>
                <?php foreach ($departments as $department): ?>
                    <option value="<?= (int)$department['id'] ?>"
                            <?= (string)($old['department_id'] ?? '') === (string)$department['id'] ? 'selected' : '' ?>>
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
                    <option value="<?= (int)$position['id'] ?>"
                            <?= (string)($old['position_id'] ?? '') === (string)$position['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($position['position_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary">
                Lưu nhân viên
            </button>

            <a href="<?= BASE_URL ?>/?page=employees" class="btn-secondary">
                Hủy
            </a>
        </div>

    </form>

</div>

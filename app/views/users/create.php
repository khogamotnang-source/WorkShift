
<div class="page-heading">
    <div>
        <h1>Tạo tài khoản mới</h1>
        <p>Liên kết tài khoản với hồ sơ nhân viên</p>
    </div>

    <a href="<?= BASE_URL ?>/?page=users" class="btn-secondary">
        Quay lại
    </a>
</div>

<div class="content-card form-card">

    <?php if (!empty($error)): ?>
        <div class="login-error">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <?php if (empty($employees)): ?>

        <p>Hiện không có nhân viên nào chưa được cấp tài khoản.</p>

    <?php else: ?>

        <form method="POST"
              action="<?= BASE_URL ?>/?page=users&action=create">

            <div class="form-group">
                <label>Chọn nhân viên</label>

                <select name="employee_id" required>
                    <option value="">-- Chọn nhân viên --</option>

                    <?php foreach ($employees as $employee): ?>

                        <option value="<?= (int)$employee['id'] ?>">
                            <?= htmlspecialchars($employee['employee_code']) ?>
                            -
                            <?= htmlspecialchars($employee['full_name']) ?>
                        </option>

                    <?php endforeach; ?>

                </select>
            </div>

            <div class="form-group">
                <label>Email đăng nhập</label>

                <input
                    type="email"
                    name="email"
                    placeholder="example@workshift.vn"
                    required
                >
            </div>

            <div class="form-group">
                <label>Mật khẩu</label>

                <input
                    type="password"
                    name="password"
                    placeholder="Ít nhất 8 ký tự"
                    minlength="8"
                    required
                >
            </div>

            <div class="form-group">
                <label>Vai trò tài khoản</label>

                <select name="role" required>
                    <option value="employee">Employee - Nhân viên</option>
                    <option value="manager">Manager - Quản lý</option>
                    <?php if (in_array('hr', $assignableRoles ?? [], true)): ?>
                        <option value="hr">HR - Nhân sự</option>
                    <?php endif; ?>
                </select>
            </div>

            <button type="submit" class="btn-primary">
                Tạo tài khoản
            </button>

        </form>

    <?php endif; ?>

</div>


<div class="page-heading">
    <div>
        <h1>Thêm nhân viên mới</h1>
        <p>Nhập thông tin hồ sơ nhân viên</p>
    </div>
</div>

<div class="content-card form-card">

    <form method="POST" action="<?= BASE_URL ?>/?page=employees&action=store">

        <div class="form-group">
            <label>Mã nhân viên *</label>
            <input type="text" name="employee_code" required placeholder="VD: WS001">
        </div>

        <div class="form-group">
            <label>Họ và tên *</label>
            <input type="text" name="full_name" required placeholder="Nhập họ và tên">
        </div>

        <div class="form-group">
            <label>Giới tính</label>
            <select name="gender">
                <option value="">Chọn giới tính</option>
                <option value="male">Nam</option>
                <option value="female">Nữ</option>
                <option value="other">Khác</option>
            </select>
        </div>

        <div class="form-group">
            <label>Ngày sinh</label>
            <input type="date" name="date_of_birth">
        </div>

        <div class="form-group">
            <label>Số điện thoại</label>
            <input type="text" name="phone">
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email">
        </div>

        <div class="form-group">
            <label>Địa chỉ</label>
            <input type="text" name="address">
        </div>

        <div class="form-group">
            <label>Ngày vào làm</label>
            <input type="date" name="hire_date" value="<?= date('Y-m-d') ?>">
        </div>

        <div class="form-group">
            <label>Phòng ban</label>
            <select name="department_id">
                <option value="">Chọn phòng ban</option>
                <?php foreach ($departments as $department): ?>
                    <option value="<?= $department['id'] ?>">
                        <?= htmlspecialchars($department['department_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Chức vụ (ID)</label>
            <input type="number" name="position_id" min="1" placeholder="Nhập ID chức vụ">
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

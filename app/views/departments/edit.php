<div class="page-heading">
    <div>
        <h1>Chỉnh sửa phòng ban</h1>
        <p>Cập nhật thông tin phòng ban</p>
    </div>

    <a href="<?= BASE_URL ?>/?page=departments" class="btn-secondary">
        <i class="fa-solid fa-arrow-left"></i>
        Quay lại
    </a>
</div>

<div class="content-card form-card">
    <?php if (!empty($_SESSION['error'])): ?>
        <div class="login-error">
            <?= htmlspecialchars($_SESSION['error']) ?>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <form method="POST" action="<?= BASE_URL ?>/?page=departments&action=update">
        <input type="hidden" name="id" value="<?= (int)$department['id'] ?>">

        <div class="form-group">
            <label>Mã phòng ban *</label>
            <input type="text" name="department_code" required
                   value="<?= htmlspecialchars($department['department_code'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Tên phòng ban *</label>
            <input type="text" name="department_name" required
                   value="<?= htmlspecialchars($department['department_name'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Mô tả</label>
            <textarea name="description" rows="3"><?= htmlspecialchars($department['description'] ?? '') ?></textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary">Lưu thay đổi</button>
            <a href="<?= BASE_URL ?>/?page=departments" class="btn-secondary">Hủy</a>
        </div>
    </form>
</div>

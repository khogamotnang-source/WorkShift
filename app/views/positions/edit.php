<div class="page-heading">
    <div>
        <h1>Chỉnh sửa chức vụ</h1>
        <p>Cập nhật thông tin chức vụ</p>
    </div>

    <a href="<?= BASE_URL ?>/?page=positions" class="btn-secondary">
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

    <form method="POST" action="<?= BASE_URL ?>/?page=positions&action=update">
        <input type="hidden" name="id" value="<?= (int)$position['id'] ?>">

        <div class="form-group">
            <label>Tên chức vụ *</label>
            <input type="text" name="position_name" required
                   value="<?= htmlspecialchars($position['position_name'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Mô tả</label>
            <textarea name="description" rows="3"><?= htmlspecialchars($position['description'] ?? '') ?></textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary">Lưu thay đổi</button>
            <a href="<?= BASE_URL ?>/?page=positions" class="btn-secondary">Hủy</a>
        </div>
    </form>
</div>

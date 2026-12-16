<div class="page-heading">
    <div>
        <h1>Thêm ca làm việc</h1>
        <p>Tạo mới khung giờ ca làm việc</p>
    </div>

    <a href="<?= BASE_URL ?>/?page=shifts" class="btn-secondary">
        <i class="fa-solid fa-arrow-left"></i>
        Quay lại
    </a>
</div>

<div class="content-card form-card">
    <?php if (!empty($error)): ?>
        <div class="login-error">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?= BASE_URL ?>/?page=shifts&action=store">
        <div class="form-group">
            <label>Mã ca *</label>
            <input type="text" name="shift_code" required placeholder="VD: CA_TOI"
                   value="<?= htmlspecialchars($old['shift_code'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Tên ca *</label>
            <input type="text" name="shift_name" required placeholder="VD: Ca Tối"
                   value="<?= htmlspecialchars($old['shift_name'] ?? '') ?>">
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Giờ bắt đầu *</label>
                <input type="time" name="start_time" required
                       value="<?= htmlspecialchars(!empty($old['start_time']) ? substr($old['start_time'], 0, 5) : '') ?>">
            </div>

            <div class="form-group">
                <label>Giờ kết thúc *</label>
                <input type="time" name="end_time" required
                       value="<?= htmlspecialchars(!empty($old['end_time']) ? substr($old['end_time'], 0, 5) : '') ?>">
            </div>
        </div>

        <div class="form-group">
            <label>Số phút cho phép đi muộn</label>
            <input type="number" name="grace_minutes" min="0" max="120"
                   value="<?= (int)($old['grace_minutes'] ?? 15) ?>">
        </div>

        <div class="form-group">
            <label>Trạng thái</label>
            <select name="status">
                <option value="active" <?= ($old['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>Đang áp dụng</option>
                <option value="inactive" <?= ($old['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Ngừng áp dụng</option>
            </select>
        </div>

        <div class="form-group">
            <label>Mô tả</label>
            <textarea name="description" rows="3"><?= htmlspecialchars($old['description'] ?? '') ?></textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary">Lưu ca làm việc</button>
            <a href="<?= BASE_URL ?>/?page=shifts" class="btn-secondary">Hủy</a>
        </div>
    </form>
</div>

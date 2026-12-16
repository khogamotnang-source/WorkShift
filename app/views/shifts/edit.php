<div class="page-heading">
    <div>
        <h1>Chỉnh sửa ca làm việc</h1>
        <p>Cập nhật thông tin và khung giờ ca</p>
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

    <form method="POST" action="<?= BASE_URL ?>/?page=shifts&action=update">
        <input type="hidden" name="id" value="<?= (int)$shift['id'] ?>">

        <div class="form-group">
            <label>Mã ca *</label>
            <input type="text" name="shift_code" required
                   value="<?= htmlspecialchars($shift['shift_code'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Tên ca *</label>
            <input type="text" name="shift_name" required
                   value="<?= htmlspecialchars($shift['shift_name'] ?? '') ?>">
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Giờ bắt đầu *</label>
                <input type="time" name="start_time" required
                       value="<?= htmlspecialchars(!empty($shift['start_time']) ? substr($shift['start_time'], 0, 5) : '') ?>">
            </div>

            <div class="form-group">
                <label>Giờ kết thúc *</label>
                <input type="time" name="end_time" required
                       value="<?= htmlspecialchars(!empty($shift['end_time']) ? substr($shift['end_time'], 0, 5) : '') ?>">
            </div>
        </div>

        <div class="form-group">
            <label>Số phút cho phép đi muộn</label>
            <input type="number" name="grace_minutes" min="0" max="120"
                   value="<?= (int)($shift['grace_minutes'] ?? 15) ?>">
        </div>

        <div class="form-group">
            <label>Trạng thái</label>
            <select name="status">
                <option value="active" <?= ($shift['status'] ?? '') === 'active' ? 'selected' : '' ?>>Đang áp dụng</option>
                <option value="inactive" <?= ($shift['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Ngừng áp dụng</option>
            </select>
        </div>

        <div class="form-group">
            <label>Mô tả</label>
            <textarea name="description" rows="3"><?= htmlspecialchars($shift['description'] ?? '') ?></textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary">Lưu thay đổi</button>
            <a href="<?= BASE_URL ?>/?page=shifts" class="btn-secondary">Hủy</a>
        </div>
    </form>
</div>

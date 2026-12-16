
<div class="page-heading">
    <div>
        <h1>Gửi đơn xin nghỉ phép</h1>
        <p>Điền thông tin để gửi yêu cầu nghỉ phép đến phòng nhân sự</p>
    </div>

    <a href="<?= BASE_URL ?>/?page=dashboard" class="btn-secondary">
        <i class="fa-solid fa-arrow-left"></i>
        Quay lại
    </a>
</div>

<div class="content-card">

    <?php if (!empty($_SESSION['error'])): ?>
        <div class="login-error">
            <?= htmlspecialchars($_SESSION['error']) ?>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <div style="margin-bottom:16px; padding:10px 14px; background:#f8fafc; border-radius:6px; border:1px solid #e2e8f0;">
        <strong>Quỹ phép năm <?= date('Y') ?>:</strong>
        <?= (int)($annualQuota ?? 12) ?> ngày |
        Đã dùng: <strong><?= (int)($usedDays ?? 0) ?></strong> ngày |
        Còn lại: <strong><?= (int)($remainingDays ?? 12) ?></strong> ngày
        <span id="leave-days-preview" style="margin-left:12px; color:#2563eb; font-weight:600;"></span>
    </div>

    <form method="POST"
          action="<?= BASE_URL ?>/?page=leaves&action=store">

        <div class="form-grid">

            <div class="form-group">
                <label>Ngày bắt đầu nghỉ</label>
                <input
                    type="date"
                    name="start_date"
                    min="<?= date('Y-m-d') ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label>Ngày kết thúc nghỉ</label>
                <input
                    type="date"
                    name="end_date"
                    min="<?= date('Y-m-d') ?>"
                    required
                >
            </div>

            <div class="form-group full-width">
                <label>Lý do nghỉ phép</label>
                <textarea
                    name="reason"
                    rows="5"
                    placeholder="Nhập lý do xin nghỉ phép..."
                    required
                ></textarea>
            </div>

        </div>

        <div class="form-actions">
            <a href="<?= BASE_URL ?>/?page=dashboard"
               class="btn-secondary">
                Hủy
            </a>

            <button type="submit" class="btn-primary">
                <i class="fa-solid fa-paper-plane"></i>
                Gửi đơn nghỉ phép
            </button>
        </div>

    </form>

</div>

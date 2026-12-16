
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

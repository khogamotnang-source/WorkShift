<div class="page-heading">
    <div>
        <h1>Đổi mật khẩu</h1>
        <p>Cập nhật mật khẩu đăng nhập tài khoản của bạn</p>
    </div>
</div>

<div class="content-card form-card">
    <?php if (!empty($error)): ?>
        <div class="login-error">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
        <div class="status-active" style="padding:10px 14px; margin-bottom:16px; border-radius:6px; display:block;">
            <?= htmlspecialchars($success) ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?= BASE_URL ?>/?page=users&action=changePassword">
        <div class="form-group">
            <label>Mật khẩu hiện tại *</label>
            <input type="password" name="current_password" required>
        </div>

        <div class="form-group">
            <label>Mật khẩu mới (ít nhất 8 ký tự) *</label>
            <input type="password" name="new_password" minlength="8" required>
        </div>

        <div class="form-group">
            <label>Xác nhận mật khẩu mới *</label>
            <input type="password" name="confirm_password" minlength="8" required>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary">Cập nhật mật khẩu</button>
        </div>
    </form>
</div>

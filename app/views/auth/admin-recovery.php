<?php
$error = $error ?? '';
$success = $success ?? '';
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Khôi phục mật khẩu Admin - WorkShift</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <?php $cssVersion = file_exists(ROOT_PATH . '/public/assets/css/style.css') ? filemtime(ROOT_PATH . '/public/assets/css/style.css') : '1'; ?>
    <link rel="stylesheet"
          href="<?= BASE_URL ?>/assets/css/style.css?v=<?= $cssVersion ?>">
</head>

<body class="login-body">

    <div class="login-container">

        <div class="login-card">

            <div class="login-brand">
                <h1>WorkShift</h1>
                <p>HUMAN RESOURCE MANAGEMENT</p>
            </div>

            <div class="login-heading">
                <h2>Khôi phục Admin</h2>
                <p>Sử dụng mã khôi phục hệ thống để đặt lại mật khẩu Admin</p>
            </div>

            <?php if ($error !== ''): ?>
                <div class="login-error">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <?php if ($success !== ''): ?>
                <div class="login-success">
                    <?= htmlspecialchars($success) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?= BASE_URL ?>/?page=admin-recovery">
                <?= function_exists('csrf_field') ? csrf_field() : '' ?>

                <div class="form-group">
                    <label>Email Admin</label>
                    <input
                        type="email"
                        name="email"
                        placeholder="Nhập email tài khoản Admin"
                        value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Mã khôi phục (Recovery Key)</label>
                    <input
                        type="password"
                        name="recovery_key"
                        placeholder="Nhập mã ADMIN_RECOVERY_KEY"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Mật khẩu mới (tối thiểu 8 ký tự)</label>
                    <input
                        type="password"
                        name="new_password"
                        placeholder="Nhập mật khẩu mới"
                        minlength="8"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Xác nhận mật khẩu mới</label>
                    <input
                        type="password"
                        name="confirm_password"
                        placeholder="Nhập lại mật khẩu mới"
                        minlength="8"
                        required
                    >
                </div>

                <button type="submit" class="login-button">
                    ĐẶT LẠI MẬT KHẨU ADMIN
                </button>

                <div class="login-links">
                    <a href="<?= BASE_URL ?>/?page=login">← Quay lại đăng nhập</a>
                    <a href="<?= BASE_URL ?>/?page=forgot-password">Quên mật khẩu nhân viên</a>
                </div>
            </form>

            <div class="login-footer">
                WorkShift HRM System © 2026
            </div>

        </div>

    </div>

<?php $jsVersion = file_exists(ROOT_PATH . '/public/assets/js/app.js') ? filemtime(ROOT_PATH . '/public/assets/js/app.js') : '1'; ?>
<script src="<?= BASE_URL ?>/assets/js/app.js?v=<?= $jsVersion ?>"></script>
</body>
</html>

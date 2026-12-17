<?php
$error = $error ?? '';
$success = $success ?? '';
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quên mật khẩu - WorkShift</title>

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
                <h2>Quên mật khẩu</h2>
                <p>Gửi yêu cầu đặt lại mật khẩu đến bộ phận Admin / HR</p>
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

            <form method="POST" action="<?= BASE_URL ?>/?page=forgot-password">
                <?= function_exists('csrf_field') ? csrf_field() : '' ?>

                <div class="form-group">
                    <label>Email tài khoản</label>
                    <input
                        type="email"
                        name="email"
                        placeholder="Nhập email đăng nhập của bạn"
                        value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Ghi chú / Số điện thoại liên hệ (tùy chọn)</label>
                    <input
                        type="text"
                        name="note"
                        placeholder="VD: SĐT hoặc lý do cần cấp lại mật khẩu"
                        value="<?= htmlspecialchars($_POST['note'] ?? '') ?>"
                        maxlength="150"
                    >
                </div>

                <button type="submit" class="login-button">
                    GỬI YÊU CẦU ĐẶT LẠI MẬT KHẨU
                </button>

                <div class="login-links">
                    <a href="<?= BASE_URL ?>/?page=login">← Quay lại đăng nhập</a>
                    <a href="<?= BASE_URL ?>/?page=admin-recovery">Khôi phục Admin</a>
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

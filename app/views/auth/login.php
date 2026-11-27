
<?php
$error = $error ?? '';
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập - WorkShip</title>

    <link rel="stylesheet"
          href="<?= BASE_URL ?>/assets/css/style.css">
</head>

<body class="login-body">

    <div class="login-container">

        <div class="login-card">

            <div class="login-brand">
                <h1>WorkShip</h1>
                <p>HUMAN RESOURCE MANAGEMENT</p>
            </div>

            <div class="login-heading">
                <h2>Đăng nhập</h2>
                <p>Chào mừng bạn quay trở lại hệ thống</p>
            </div>

            <?php if ($error !== ''): ?>
                <div class="login-error">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST"
                  action="<?= BASE_URL ?>/?page=login">

                <div class="form-group">
                    <label>Email</label>
                    <input
                        type="email"
                        name="email"
                        placeholder="Nhập email của bạn"
                        value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Mật khẩu</label>
                    <input
                        type="password"
                        name="password"
                        placeholder="Nhập mật khẩu"
                        required
                    >
                </div>

                <button type="submit" class="login-button">
                    ĐĂNG NHẬP
                </button>

            </form>

            <div class="login-footer">
                WorkShip HRM System © 2026
            </div>

        </div>

    </div>

</body>
</html>

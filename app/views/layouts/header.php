
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Title -->
    <title>WorkShip - Human Resource Management</title>

    <!-- Favicon -->
    <link rel="icon"
          type="image/svg+xml"
          href="<?= BASE_URL ?>/assets/images/favicon.svg">

    <!-- CSS -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>


<body>

    <?php require APP_PATH . '/views/layouts/sidebar.php'; ?>

    <main class="main-content">

        <header class="topbar">

            <div class="topbar-left">
                <h2>WorkShip</h2>
            </div>

            <div class="topbar-right">

                <div class="user-info">
                    <strong>
                        <?= htmlspecialchars($_SESSION['user_name'] ?? 'Người dùng') ?>
                    </strong>

                    <span>
                        <?php
                        $roleLabels = [
                            'admin' => 'Administrator',
                            'hr' => 'Nhân sự',
                            'manager' => 'Quản lý',
                            'employee' => 'Nhân viên'
                        ];

                        $role = $_SESSION['user_role'] ?? '';

                        echo htmlspecialchars(
                            $roleLabels[$role] ?? 'Người dùng'
                        );
                        ?>
                    </span>
                </div>

                <a href="<?= BASE_URL ?>/?page=logout"
                   class="logout-link">
                    Đăng xuất
                </a>

            </div>

        </header>

        <div class="page-content">

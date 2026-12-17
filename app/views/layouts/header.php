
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

    <!-- Google Font Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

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
                <button type="button" id="sidebarToggle" class="sidebar-toggle" aria-label="Mở menu">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <h2>WorkShip</h2>
            </div>

            <div class="topbar-right">
                <?php
                $displayName = trim((string)($_SESSION['user_name'] ?? 'Người dùng'));
                $initial = $displayName !== '' ? mb_strtoupper(mb_substr($displayName, 0, 1, 'UTF-8'), 'UTF-8') : 'W';
                ?>
                <div class="user-avatar"><?= htmlspecialchars($initial) ?></div>

                <div class="user-info">
                    <strong>
                        <?= htmlspecialchars($displayName) ?>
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
                    <i class="fa-solid fa-right-from-bracket"></i>
                    Đăng xuất
                </a>

            </div>

        </header>

        <div class="page-content">

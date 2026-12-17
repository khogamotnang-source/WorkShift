
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Title -->
    <title>WorkShift - Human Resource Management</title>

    <!-- Favicon -->
    <link rel="icon"
          type="image/svg+xml"
          href="<?= BASE_URL ?>/assets/images/favicon.svg">

    <!-- Google Font Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- CSS -->
    <?php $cssVersion = file_exists(ROOT_PATH . '/public/assets/css/style.css') ? filemtime(ROOT_PATH . '/public/assets/css/style.css') : '1'; ?>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css?v=<?= $cssVersion ?>">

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
                <h2>WorkShift</h2>

                <?php if (in_array($_SESSION['user_role'] ?? '', ['admin', 'hr', 'manager'], true)): ?>
                    <form method="get" action="<?= BASE_URL ?>/" class="topbar-search">
                        <input type="hidden" name="page" value="employees">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text"
                               name="keyword"
                               placeholder="Tìm nhanh nhân viên (tên, mã NV, email)..."
                               value="<?= htmlspecialchars(($_GET['page'] ?? '') === 'employees' ? ($_GET['keyword'] ?? '') : '') ?>">
                    </form>
                <?php endif; ?>
            </div>

            <div class="topbar-right">
                <?php
                $notifItems = [];
                $unreadCount = 0;
                if (!empty($_SESSION['user_id'])) {
                    require_once APP_PATH . '/models/Notification.php';
                    $notifModel = new Notification();
                    $notifItems = $notifModel->getByUser((int)$_SESSION['user_id'], 10);
                    $unreadCount = $notifModel->countUnread((int)$_SESSION['user_id']);
                }
                $currentQuery = $_SERVER['QUERY_STRING'] ?? 'page=dashboard';
                $redirectBack = '/?' . $currentQuery;
                ?>

                <div class="notif-wrapper" id="notifWrapper">
                    <button type="button"
                            class="notif-bell"
                            id="notifBellBtn"
                            aria-label="Thông báo"
                            title="Thông báo">
                        <i class="fa-regular fa-bell"></i>
                        <?php if ($unreadCount > 0): ?>
                            <span class="notif-badge"><?= $unreadCount > 99 ? '99+' : $unreadCount ?></span>
                        <?php endif; ?>
                    </button>

                    <div class="notif-dropdown" id="notifDropdown">
                        <div class="notif-header">
                            <strong>Thông báo (<?= $unreadCount ?> chưa đọc)</strong>
                            <?php if ($unreadCount > 0): ?>
                                <form method="post" action="<?= BASE_URL ?>/?page=notifications&action=markAllRead" style="margin:0;">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="redirect_to" value="<?= htmlspecialchars($redirectBack) ?>">
                                    <button type="submit" class="notif-mark-all">Đọc tất cả</button>
                                </form>
                            <?php endif; ?>
                        </div>

                        <div class="notif-list">
                            <?php if (empty($notifItems)): ?>
                                <div class="notif-empty">
                                    <i class="fa-regular fa-bell-slash"></i>
                                    <p>Chưa có thông báo nào.</p>
                                </div>
                            <?php else: ?>
                                <?php foreach ($notifItems as $nf): ?>
                                    <a href="<?= BASE_URL ?>/?page=notifications&action=read&id=<?= (int)$nf['id'] ?>"
                                       class="notif-item <?= empty($nf['is_read']) ? 'unread' : '' ?>">
                                        <div class="notif-item-title">
                                            <?= htmlspecialchars($nf['title']) ?>
                                            <?php if (empty($nf['is_read'])): ?>
                                                <span class="notif-dot"></span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="notif-item-msg"><?= htmlspecialchars($nf['message']) ?></div>
                                        <div class="notif-item-time">
                                            <?= date('d/m/Y H:i', strtotime($nf['created_at'])) ?>
                                        </div>
                                    </a>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <?php
                $displayName = trim((string)($_SESSION['user_name'] ?? 'Người dùng'));
                $initial = $displayName !== '' ? mb_strtoupper(mb_substr($displayName, 0, 1, 'UTF-8'), 'UTF-8') : 'W';
                ?>
                <a href="<?= BASE_URL ?>/?page=users&action=profile"
                   title="Xem thông tin tài khoản"
                   style="display:flex; align-items:center; gap:10px; text-decoration:none; color:inherit;">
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
                </a>

                <a href="<?= BASE_URL ?>/?page=logout"
                   class="logout-link">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    Đăng xuất
                </a>

            </div>

        </header>

        <div class="page-content">

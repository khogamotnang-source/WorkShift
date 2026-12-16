
<?php

// ===================================
// WORKSHIP CONFIGURATION
// ===================================

// Đường dẫn gốc dự án
define('ROOT_PATH', dirname(__DIR__));

// Đường dẫn thư mục app
define('APP_PATH', ROOT_PATH . '/app');

// Đường dẫn website
define(
    'BASE_URL',
    'http://localhost/Project/WorkShift/public'
);
// ===================================
// DATABASE CONFIGURATION
// ===================================

define('DB_HOST', 'localhost');
define('DB_NAME', 'workshift');
define('DB_USER', 'root');
define('DB_PASS', '');

// ===================================
// SYSTEM CONFIGURATION
// ===================================

date_default_timezone_set('Asia/Ho_Chi_Minh');

// Khởi tạo session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Tạo CSRF token cho phiên làm việc
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if (!function_exists('csrf_token')) {
    function csrf_token()
    {
        return $_SESSION['csrf_token'] ?? '';
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field()
    {
        return '<input type="hidden" name="csrf_token" value="'
            . htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8')
            . '">';
    }
}

// Khởi tạo và hỗ trợ CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function csrf_token()
{
    return $_SESSION['csrf_token'] ?? '';
}

function csrf_field()
{
    return '<input type="hidden" name="csrf_token" value="'
        . htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8')
        . '">';
}

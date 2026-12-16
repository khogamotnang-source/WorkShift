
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

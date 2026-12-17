
<?php

require_once dirname(__DIR__) . '/config/config.php';
require_once APP_PATH . '/core/Database.php';
require_once APP_PATH . '/core/Controller.php';

// Lấy trang và chức năng
$page = $_GET['page'] ?? 'dashboard';
$action = $_GET['action'] ?? 'index';

// Nạp AuthController
require_once APP_PATH . '/controllers/AuthController.php';

$authController = new AuthController();

// Đăng nhập
if ($page === 'login') {
    $authController->login();
    exit;
}

// Đăng xuất
if ($page === 'logout') {
    $authController->logout();
    exit;
}

// Quên mật khẩu (gửi yêu cầu nội bộ cho Admin/HR)
if ($page === 'forgot-password') {
    $authController->forgotPassword();
    exit;
}

// Khôi phục mật khẩu Admin bằng mã bảo mật
if ($page === 'admin-recovery') {
    $authController->adminRecovery();
    exit;
}

// Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . '/?page=login');
    exit;
}

// Kiểm tra CSRF token cho mọi yêu cầu POST sau đăng nhập
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sessionToken = $_SESSION['csrf_token'] ?? '';
    $postedToken = $_POST['csrf_token'] ?? '';

    if ($sessionToken === '' || !is_string($postedToken) || !hash_equals($sessionToken, $postedToken)) {
        http_response_code(403);
        exit('403 - Yêu cầu không hợp lệ hoặc phiên làm việc đã hết hạn (CSRF). Vui lòng quay lại và tải lại trang.');
    }
}

// Lấy vai trò tài khoản
$role = $_SESSION['user_role'] ?? '';

// Danh sách quyền
$permissions = [
    'contracts' => [
        'index' => ['admin', 'hr'],
        'create' => ['admin', 'hr'],
        'store' => ['admin', 'hr'],
        'edit' => ['admin', 'hr'],
        'update' => ['admin', 'hr'],
        'renew' => ['admin', 'hr'],
        'processRenew' => ['admin', 'hr'],
        'history' => ['admin', 'hr'],
        'bulkCreate' => ['admin', 'hr'],
    ],

    'leaves' => [
    'index' => ['admin', 'hr', 'manager'],
    'updateStatus' => ['admin', 'hr', 'manager'],
    'create' => ['hr', 'manager', 'employee'],
    'store' => ['hr', 'manager', 'employee'],
    'myLeaves' => ['hr', 'manager', 'employee'],
    'cancel' => ['hr', 'manager', 'employee'],
],
    'dashboard' => [
        'index' => ['admin', 'hr', 'manager', 'employee']
    ],

    'departments' => [
        'index' => ['admin', 'hr', 'manager', 'employee'],
        'store' => ['admin', 'hr'],
        'edit' => ['admin', 'hr'],
        'update' => ['admin', 'hr'],
        'delete' => ['admin', 'hr']
    ],

    'positions' => [
        'index' => ['admin', 'hr'],
        'store' => ['admin', 'hr'],
        'edit' => ['admin', 'hr'],
        'update' => ['admin', 'hr'],
        'delete' => ['admin', 'hr']
    ],

'employees' => [
    'index' => ['admin', 'hr', 'manager'],
    'create' => ['admin', 'hr'],
    'store' => ['admin', 'hr'],
    'edit' => ['admin', 'hr'],
    'update' => ['admin', 'hr'],
    'delete' => ['admin', 'hr'],
    'show' => ['admin', 'hr', 'manager'],
    'myProfile' => ['hr', 'manager', 'employee']
],

    'users' => [
        'index' => ['admin', 'hr'],
        'create' => ['admin', 'hr'],
        'updateRole' => ['admin', 'hr'],
        'toggleStatus' => ['admin', 'hr'],
        'resetPassword' => ['admin', 'hr'],
        'changePassword' => ['admin', 'hr', 'manager', 'employee'],
        'profile' => ['admin', 'hr', 'manager', 'employee'],
        'updateProfile' => ['admin', 'hr', 'manager', 'employee']
    ],
'personnel' => [
    'index' => ['admin', 'hr']
],

'attendances' => [
    'index' => ['admin', 'hr', 'manager'],
    'summary' => ['admin', 'hr', 'manager'],
    'exportSummary' => ['admin', 'hr', 'manager'],
    'create' => ['admin', 'hr'],
    'store' => ['admin', 'hr'],
    'edit' => ['admin', 'hr'],
    'update' => ['admin', 'hr'],
    'delete' => ['admin', 'hr'],
    'myAttendance' => ['hr', 'manager', 'employee'],
    'checkIn' => ['hr', 'manager', 'employee'],
    'checkOut' => ['hr', 'manager', 'employee']
],

'payrolls' => [
    'index' => ['admin', 'hr'],
    'create' => ['admin', 'hr'],
    'store' => ['admin', 'hr'],
    'edit' => ['admin', 'hr'],
    'update' => ['admin', 'hr'],
    'payment' => ['admin', 'hr'],
    'bulkCreate' => ['admin', 'hr'],
    'export' => ['admin', 'hr'],
    'myPayrolls' => ['hr', 'manager', 'employee'],
    'payslip' => ['admin', 'hr', 'manager', 'employee']
],

'payroll-reports' => [
    'index' => ['admin', 'hr'],
    'export' => ['admin', 'hr']
],

'shifts' => [
    'index' => ['admin', 'hr', 'manager'],
    'create' => ['admin', 'hr'],
    'store' => ['admin', 'hr'],
    'edit' => ['admin', 'hr'],
    'update' => ['admin', 'hr'],
    'delete' => ['admin', 'hr'],
    'assign' => ['admin', 'hr', 'manager'],
    'deleteAssignment' => ['admin', 'hr', 'manager'],
    'weekly' => ['admin', 'hr', 'manager'],
    'assignAjax' => ['admin', 'hr', 'manager'],
    'moveAssignment' => ['admin', 'hr', 'manager'],
    'deleteAssignmentAjax' => ['admin', 'hr', 'manager'],
    'saveWeeklyBatch' => ['admin', 'hr', 'manager'],
    'aiAutoAssign' => ['admin', 'hr', 'manager'],
    'myShifts' => ['hr', 'manager', 'employee']
],

'activity-logs' => [
    'index' => ['admin', 'hr']
],

'notifications' => [
    'read' => ['admin', 'hr', 'manager', 'employee'],
    'markAllRead' => ['admin', 'hr', 'manager', 'employee']
],

'attendance-requests' => [
    'index' => ['admin', 'hr', 'manager'],
    'updateStatus' => ['admin', 'hr', 'manager'],
    'myRequests' => ['hr', 'manager', 'employee'],
    'store' => ['hr', 'manager', 'employee'],
    'cancel' => ['hr', 'manager', 'employee']
],
];

// Kiểm tra trang
if (!isset($permissions[$page])) {
    http_response_code(404);
    exit('Không tìm thấy trang yêu cầu.');
}

// Kiểm tra chức năng
if (!isset($permissions[$page][$action])) {
    http_response_code(404);
    exit('Không tìm thấy chức năng yêu cầu.');
}

// Kiểm tra quyền
$allowedRoles = $permissions[$page][$action];


if (!in_array($role, $allowedRoles, true)) {
    http_response_code(403);

    echo '
    <div style="max-width:500px;margin:100px auto;text-align:center;font-family:Arial;">
        <h1>403 - Không có quyền truy cập</h1>
        <p>Tài khoản của bạn không được phép sử dụng chức năng này.</p>
        <a href="' . BASE_URL . '/?page=dashboard">
            Quay lại Dashboard
        </a>
    </div>';

    exit;
}

// Điều hướng Controller
switch ($page) {

    case 'employees':
        require_once APP_PATH . '/controllers/EmployeeController.php';
        $controller = new EmployeeController();
        break;

    case 'users':
        require_once APP_PATH . '/controllers/UserController.php';
        $controller = new UserController();
        break;

    case 'dashboard':
        require_once APP_PATH . '/controllers/DashboardController.php';
        $controller = new DashboardController();
        break;

    case 'departments':
        require_once APP_PATH . '/controllers/DepartmentController.php';
        $controller = new DepartmentController();
        break;

    case 'positions':
        require_once APP_PATH . '/controllers/PositionController.php';
        $controller = new PositionController();
        break;
    
    case 'contracts':
    require_once APP_PATH . '/controllers/ContractController.php';
    $controller = new ContractController();
    break;

    case 'leaves':
    require_once APP_PATH . '/controllers/LeaveController.php';
    $controller = new LeaveController();
    break;

    case 'personnel':
    require_once APP_PATH . '/controllers/PersonnelController.php';
    $controller = new PersonnelController();
    break;

    case 'attendances':
    require_once APP_PATH . '/controllers/AttendanceController.php';
    $controller = new AttendanceController();
    break;

    case 'payrolls':
    require_once APP_PATH . '/controllers/PayrollController.php';
    $controller = new PayrollController();
    break;
    
    case 'payroll-reports':
    require_once APP_PATH . '/controllers/PayrollReportController.php';
    $controller = new PayrollReportController();
    break;

    case 'shifts':
    require_once APP_PATH . '/controllers/ShiftController.php';
    $controller = new ShiftController();
    break;

    case 'activity-logs':
    require_once APP_PATH . '/controllers/ActivityLogController.php';
    $controller = new ActivityLogController();
    break;

    case 'notifications':
    require_once APP_PATH . '/controllers/NotificationController.php';
    $controller = new NotificationController();
    break;

    case 'attendance-requests':
    require_once APP_PATH . '/controllers/AttendanceRequestController.php';
    $controller = new AttendanceRequestController();
    break;

    default:
        http_response_code(404);
        exit('Không tìm thấy trang yêu cầu.');
}

// Chạy chức năng
if (method_exists($controller, $action)) {
    $controller->$action();
} else {
    http_response_code(404);
    echo 'Không tìm thấy chức năng yêu cầu.';
}

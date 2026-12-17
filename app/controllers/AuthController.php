
<?php

class AuthController extends Controller
{
    // Hiển thị trang đăng nhập
    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if ($email === '' || $password === '') {
                $error = 'Vui lòng nhập email và mật khẩu.';
                require APP_PATH . '/views/auth/login.php';
                return;
            }

            $userModel = $this->model('User');
            $user = $userModel->findByEmail($email);

            if (!$user || !password_verify($password, $user['password'])) {
                $error = 'Email hoặc mật khẩu không chính xác.';
                require APP_PATH . '/views/auth/login.php';
                return;
            }

            if ($user['status'] !== 'active') {
                $error = 'Tài khoản của bạn đã bị khóa.';
                require APP_PATH . '/views/auth/login.php';
                return;
            }

            // Tạo session đăng nhập
            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['employee_id'] = $user['employee_id'];

            $userModel->updateLastLogin($user['id']);
            $this->logActivity('Đăng nhập hệ thống', 'Tài khoản ' . $user['email'] . ' đăng nhập thành công.', $user['id']);

            header('Location: ' . BASE_URL . '/?page=dashboard');
            exit;
        }

        $error = '';
        require APP_PATH . '/views/auth/login.php';
    }

    // Đăng xuất
    public function logout()
    {
        if (!empty($_SESSION['user_id'])) {
            $this->logActivity('Đăng xuất', 'Tài khoản ' . ($_SESSION['user_email'] ?? '') . ' đăng xuất.', $_SESSION['user_id']);
        }
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();

        header('Location: ' . BASE_URL . '/?page=login');
        exit;
    }

    // Quên mật khẩu: gửi thông báo nội bộ đến Admin/HR để cấp lại mật khẩu
    public function forgotPassword()
    {
        $error = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!function_exists('verify_csrf_token') || !verify_csrf_token($_POST['csrf_token'] ?? '')) {
                $error = 'Phiên làm việc đã hết hạn. Vui lòng tải lại trang và thử lại.';
            } else {
                $email = trim($_POST['email'] ?? '');
                $note = trim($_POST['note'] ?? '');
                $now = time();
                $lastRequest = (int)($_SESSION['last_forgot_request'] ?? 0);

                if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $error = 'Vui lòng nhập địa chỉ email hợp lệ.';
                } elseif ($now - $lastRequest < 60) {
                    $remaining = 60 - ($now - $lastRequest);
                    $error = 'Bạn vừa gửi yêu cầu. Vui lòng đợi ' . $remaining . ' giây trước khi thử lại.';
                } else {
                    $_SESSION['last_forgot_request'] = $now;

                    $userModel = $this->model('User');
                    $user = $userModel->findByEmail($email);

                    if ($user && ($user['status'] ?? '') === 'active') {
                        require_once APP_PATH . '/models/Notification.php';

                        $targetRoles = ($user['role'] === 'hr' || $user['role'] === 'admin')
                            ? ['admin']
                            : ['admin', 'hr'];

                        $title = 'Yêu cầu đặt lại mật khẩu';
                        $msg = ($user['full_name'] ?? $user['email']) . ' (' . $user['email'] . ') yêu cầu cấp lại mật khẩu.';
                        if ($note !== '') {
                            $msg .= ' Ghi chú: ' . mb_substr($note, 0, 150, 'UTF-8');
                        }

                        $link = '/?page=users&keyword=' . urlencode($user['email']);
                        Notification::sendToRoles($targetRoles, $title, $msg, $link);

                        $this->logActivity(
                            'Yêu cầu đặt lại mật khẩu',
                            'Tài khoản ' . $user['email'] . ' gửi yêu cầu đặt lại mật khẩu.',
                            (int)$user['id']
                        );
                    }

                    $success = 'Nếu email tồn tại trong hệ thống và đang hoạt động, yêu cầu đặt lại mật khẩu đã được gửi tới bộ phận quản trị.';
                }
            }
        }

        require APP_PATH . '/views/auth/forgot-password.php';
    }

    // Khôi phục mật khẩu Admin bằng ADMIN_RECOVERY_KEY
    public function adminRecovery()
    {
        $error = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!function_exists('verify_csrf_token') || !verify_csrf_token($_POST['csrf_token'] ?? '')) {
                $error = 'Phiên làm việc đã hết hạn. Vui lòng tải lại trang và thử lại.';
            } else {
                $email = trim($_POST['email'] ?? '');
                $recoveryKey = trim($_POST['recovery_key'] ?? '');
                $newPassword = $_POST['new_password'] ?? '';
                $confirmPassword = $_POST['confirm_password'] ?? '';

                $configuredKey = defined('ADMIN_RECOVERY_KEY') ? (string)ADMIN_RECOVERY_KEY : '';

                if ($email === '' || $recoveryKey === '' || $newPassword === '' || $confirmPassword === '') {
                    $error = 'Vui lòng nhập đầy đủ thông tin.';
                } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $error = 'Email không hợp lệ.';
                } elseif ($configuredKey === '' || !hash_equals($configuredKey, $recoveryKey)) {
                    $error = 'Mã khôi phục không chính xác.';
                } elseif (strlen($newPassword) < 8) {
                    $error = 'Mật khẩu mới phải có ít nhất 8 ký tự.';
                } elseif ($newPassword !== $confirmPassword) {
                    $error = 'Xác nhận mật khẩu mới không khớp.';
                } else {
                    $userModel = $this->model('User');
                    $user = $userModel->findByEmail($email);

                    if (!$user || ($user['role'] ?? '') !== 'admin' || ($user['status'] ?? '') !== 'active') {
                        $error = 'Không tìm thấy tài khoản Admin đang hoạt động với email này.';
                    } else {
                        $userModel->updatePassword((int)$user['id'], $newPassword);
                        $this->logActivity(
                            'Khôi phục mật khẩu Admin',
                            'Tài khoản Admin ' . $user['email'] . ' đã đặt lại mật khẩu qua mã khôi phục.',
                            (int)$user['id']
                        );
                        $success = 'Đặt lại mật khẩu Admin thành công. Bạn có thể đăng nhập ngay bây giờ.';
                    }
                }
            }
        }

        require APP_PATH . '/views/auth/admin-recovery.php';
    }
}

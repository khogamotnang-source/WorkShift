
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
}


<?php

class Controller
{
    // Load Model
    protected function model($model)
    {
        $modelFile = APP_PATH .
                     '/models/' .
                     $model . '.php';

        if (!file_exists($modelFile)) {
            die("Không tìm thấy Model: " . $model);
        }

        require_once $modelFile;

        return new $model();
    }

    // Load View với Layout
    protected function view($view, $data = [])
    {
        $viewFile = APP_PATH .
                    '/views/' .
                    $view . '.php';

        if (!file_exists($viewFile)) {
            die("Không tìm thấy View: " . $view);
        }

        extract($data);

        ob_start();

        require $viewFile;

        $content = ob_get_clean();

        // Tự động chèn csrf_token vào tất cả form POST
        if (function_exists('csrf_field')) {
            $content = preg_replace_callback(
                '/(<form\b[^>]*\bmethod=["\']?post["\']?[^>]*>)/i',
                function ($matches) {
                    return $matches[1] . "\n" . csrf_field();
                },
                $content
            );
        }

        require APP_PATH . '/views/layouts/header.php';

        echo $content;

        require APP_PATH . '/views/layouts/footer.php';
    }

    // Chuyển hướng trang
    protected function redirect($url)
    {
        header('Location: ' . BASE_URL . $url);
        exit;
    }

    // Trả về department_id của trưởng phòng nếu vai trò là manager, ngược lại trả null
    protected function getManagedDepartmentId()
    {
        if (($_SESSION['user_role'] ?? '') !== 'manager') {
            return null;
        }

        $employeeId = (int)($_SESSION['employee_id'] ?? 0);
        if ($employeeId <= 0) {
            return 0;
        }

        $db = Database::connect();
        $stmt = $db->prepare("SELECT department_id FROM employees WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $employeeId]);

        return (int)($stmt->fetchColumn() ?: 0);
    }

    // Ghi nhật ký hoạt động hệ thống
    protected function logActivity($action, $description = '', $userId = null)
    {
        require_once APP_PATH . '/models/ActivityLog.php';
        ActivityLog::record($action, $description, $userId);
    }

    // Gửi thông báo cho nhân viên theo employee_id
    protected function notifyEmployee($employeeId, $title, $message, $link = null)
    {
        require_once APP_PATH . '/models/Notification.php';
        Notification::sendToEmployee($employeeId, $title, $message, $link);
    }

    // Gửi thông báo cho Admin/HR và Trưởng phòng
    protected function notifyApprovers($title, $message, $link = null, $departmentId = null)
    {
        require_once APP_PATH . '/models/Notification.php';
        Notification::sendToApprovers($title, $message, $link, $departmentId);
    }
}

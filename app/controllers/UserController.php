
<?php

class UserController extends Controller
{
    private function checkPermission()
    {
        $role = $_SESSION['user_role'] ?? '';

        if (!in_array($role, ['admin', 'hr'], true)) {
            http_response_code(403);
            exit('Bạn không có quyền quản lý tài khoản.');
        }
    }

    private function getUserModel()
    {
        return $this->model('User');
    }

    // Danh sách tài khoản
    public function index()
    {
        $this->checkPermission();

        $keyword = trim($_GET['keyword'] ?? '');

        $userModel = $this->getUserModel();

        $users = $userModel->getAll($keyword);

        $this->view('users/index', [
            'users' => $users,
            'keyword' => $keyword
        ]);
    }

    // Tạo tài khoản
    public function create()
    {
        $this->checkPermission();

        $userModel = $this->getUserModel();

        $employees = $userModel->getEmployeesWithoutAccount();

        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $employeeId = $_POST['employee_id'] ?? '';
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $role = $_POST['role'] ?? 'employee';

            $allowedRoles = ['hr', 'manager', 'employee'];

            if ($employeeId === '' || $email === '' || $password === '') {
                $error = 'Vui lòng nhập đầy đủ thông tin.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Email không hợp lệ.';
            } elseif (strlen($password) < 8) {
                $error = 'Mật khẩu phải có ít nhất 8 ký tự.';
            } elseif (!in_array($role, $allowedRoles, true)) {
                $error = 'Vai trò không hợp lệ.';
            } elseif ($userModel->emailExists($email)) {
                $error = 'Email này đã được sử dụng.';
            } else {
                $selectedEmployee = null;

                foreach ($employees as $employee) {
                    if ((string)$employee['id'] === (string)$employeeId) {
                        $selectedEmployee = $employee;
                        break;
                    }
                }

                if (!$selectedEmployee) {
                    $error = 'Nhân viên không hợp lệ hoặc đã có tài khoản.';
                } else {
                    try {
                        $userModel->create([
                            'employee_id' => $selectedEmployee['id'],
                            'full_name' => $selectedEmployee['full_name'],
                            'email' => $email,
                            'password' => $password,
                            'role' => $role
                        ]);

                        header('Location: ' . BASE_URL . '/?page=users');
                        exit;

                    } catch (PDOException $e) {
                        $error = 'Không thể tạo tài khoản. Hãy kiểm tra email và nhân viên đã được liên kết chưa.';
                    }
                }
            }
        }

        $this->view('users/create', [
            'employees' => $employees,
            'error' => $error
        ]);
    }

    // Cập nhật vai trò
    public function updateRole()
    {
        $this->checkPermission();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Phương thức không được hỗ trợ.');
        }

        $id = (int)($_POST['id'] ?? 0);
        $role = $_POST['role'] ?? '';

        $allowedRoles = ['hr', 'manager', 'employee'];

        $userModel = $this->getUserModel();
        $targetUser = $userModel->getById($id);

        if (!$targetUser || $targetUser['role'] === 'admin') {
            exit('Không thể thay đổi tài khoản này.');
        }

        if (!in_array($role, $allowedRoles, true)) {
            exit('Vai trò không hợp lệ.');
        }

        $userModel->updateRole($id, $role);

        header('Location: ' . BASE_URL . '/?page=users');
        exit;
    }

    // Khóa / mở khóa tài khoản
    public function toggleStatus()
    {
        $this->checkPermission();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Phương thức không được hỗ trợ.');
        }

        $id = (int)($_POST['id'] ?? 0);

        $userModel = $this->getUserModel();
        $targetUser = $userModel->getById($id);

        if (!$targetUser || $targetUser['role'] === 'admin') {
            exit('Không thể thay đổi tài khoản này.');
        }

        $currentUserId = (int)$_SESSION['user_id'];

        if ($id === $currentUserId) {
            exit('Bạn không thể tự khóa tài khoản đang sử dụng.');
        }

        $newStatus = $targetUser['status'] === 'active'
            ? 'inactive'
            : 'active';

        $userModel->updateStatus($id, $newStatus);

        header('Location: ' . BASE_URL . '/?page=users');
        exit;
    }
}

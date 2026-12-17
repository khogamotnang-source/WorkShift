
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

    // Chỉ admin được gán quyền HR; HR chỉ gán được manager và employee
    private function getAssignableRoles()
    {
        $currentRole = $_SESSION['user_role'] ?? '';

        return $currentRole === 'admin'
            ? ['hr', 'manager', 'employee']
            : ['manager', 'employee'];
    }

    // Kiểm tra quyền tác động lên tài khoản đích (chặn sửa admin hoặc HR ngang cấp)
    private function canManageTarget($targetUser)
    {
        if (!$targetUser || $targetUser['role'] === 'admin') {
            return false;
        }

        $currentRole = $_SESSION['user_role'] ?? '';

        if ($currentRole === 'hr' && $targetUser['role'] === 'hr') {
            return false;
        }

        return true;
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
        $assignableRoles = $this->getAssignableRoles();

        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $employeeId = $_POST['employee_id'] ?? '';
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $role = $_POST['role'] ?? 'employee';

            if ($employeeId === '' || $email === '' || $password === '') {
                $error = 'Vui lòng nhập đầy đủ thông tin.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Email không hợp lệ.';
            } elseif (strlen($password) < 8) {
                $error = 'Mật khẩu phải có ít nhất 8 ký tự.';
            } elseif (!in_array($role, $assignableRoles, true)) {
                $error = 'Vai trò không hợp lệ hoặc bạn không có quyền gán vai trò này.';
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
            'assignableRoles' => $assignableRoles,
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

        $allowedRoles = $this->getAssignableRoles();

        $userModel = $this->getUserModel();
        $targetUser = $userModel->getById($id);

        if (!$this->canManageTarget($targetUser)) {
            exit('Bạn không có quyền thay đổi tài khoản này.');
        }

        if ($id === (int)$_SESSION['user_id']) {
            exit('Bạn không thể tự thay đổi vai trò tài khoản đang sử dụng.');
        }

        if (!in_array($role, $allowedRoles, true)) {
            exit('Vai trò không hợp lệ hoặc vượt quá quyền hạn của bạn.');
        }

        $userModel->updateRole($id, $role);
        $this->logActivity('Cập nhật vai trò tài khoản', 'Đổi vai trò tài khoản #' . $id . ' (' . $targetUser['email'] . ') thành ' . $role . '.');
        $_SESSION['success'] = 'Đã cập nhật vai trò tài khoản.';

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

        if (!$this->canManageTarget($targetUser)) {
            exit('Bạn không có quyền thay đổi tài khoản này.');
        }

        $currentUserId = (int)$_SESSION['user_id'];

        if ($id === $currentUserId) {
            exit('Bạn không thể tự khóa tài khoản đang sử dụng.');
        }

        $newStatus = $targetUser['status'] === 'active'
            ? 'inactive'
            : 'active';

        // Không cho mở khóa tài khoản nếu nhân viên liên kết đã nghỉ việc
        if ($newStatus === 'active' && !empty($targetUser['employee_id'])) {
            $employee = $this->model('Employee')->getById((int)$targetUser['employee_id']);
            if ($employee && ($employee['employment_status'] ?? '') === 'resigned') {
                $_SESSION['error'] = 'Không thể mở khóa tài khoản của nhân viên đã nghỉ việc.';
                header('Location: ' . BASE_URL . '/?page=users');
                exit;
            }
        }

        $userModel->updateStatus($id, $newStatus);
        $this->logActivity('Thay đổi trạng thái tài khoản', ($newStatus === 'active' ? 'Mở khóa' : 'Khóa') . ' tài khoản ' . $targetUser['email'] . '.');
        $_SESSION['success'] = $newStatus === 'active'
            ? 'Đã mở khóa tài khoản.'
            : 'Đã khóa tài khoản.';

        header('Location: ' . BASE_URL . '/?page=users');
        exit;
    }

    // Đặt lại mật khẩu cho tài khoản
    public function resetPassword()
    {
        $this->checkPermission();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Phương thức không được hỗ trợ.');
        }

        $id = (int)($_POST['id'] ?? 0);
        $newPassword = $_POST['password'] ?? '';

        $userModel = $this->getUserModel();
        $targetUser = $userModel->getById($id);

        if (!$this->canManageTarget($targetUser)) {
            exit('Bạn không có quyền đặt lại mật khẩu cho tài khoản này.');
        }

        if (strlen($newPassword) < 8) {
            $_SESSION['error'] = 'Mật khẩu mới phải có ít nhất 8 ký tự.';
            header('Location: ' . BASE_URL . '/?page=users');
            exit;
        }

        $userModel->updatePassword($id, $newPassword);
        $this->logActivity('Đặt lại mật khẩu', 'Đặt lại mật khẩu cho tài khoản ' . $targetUser['email'] . '.');
        $_SESSION['success'] = 'Đã đặt lại mật khẩu cho tài khoản ' . $targetUser['email'] . '.';

        header('Location: ' . BASE_URL . '/?page=users');
        exit;
    }

    // Người dùng tự đổi mật khẩu cá nhân
    public function changePassword()
    {
        $error = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $currentPassword = $_POST['current_password'] ?? '';
            $newPassword = $_POST['new_password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';

            $userModel = $this->getUserModel();
            $user = $userModel->getById((int)$_SESSION['user_id']);

            if (!$user || !password_verify($currentPassword, $user['password'])) {
                $error = 'Mật khẩu hiện tại không chính xác.';
            } elseif (strlen($newPassword) < 8) {
                $error = 'Mật khẩu mới phải có ít nhất 8 ký tự.';
            } elseif ($newPassword !== $confirmPassword) {
                $error = 'Xác nhận mật khẩu mới không khớp.';
            } else {
                $userModel->updatePassword((int)$user['id'], $newPassword);
                $success = 'Đổi mật khẩu thành công.';
            }
        }

        $this->view('users/change-password', [
            'error' => $error,
            'success' => $success
        ]);
    }

    // Trang thông tin tài khoản và hồ sơ cá nhân cho mọi vai trò
    public function profile()
    {
        $userId = (int)($_SESSION['user_id'] ?? 0);
        if ($userId <= 0) {
            $this->redirect('/?page=login');
            return;
        }

        $userModel = $this->getUserModel();
        $user = $userModel->getById($userId);
        if (!$user) {
            http_response_code(404);
            die('Không tìm thấy thông tin tài khoản.');
        }

        $employee = null;
        $activeContract = null;
        $usedLeaveDays = 0;
        $remainingLeaveDays = 0;
        $annualQuota = 12;

        $employeeId = (int)($user['employee_id'] ?? 0);
        if ($employeeId > 0) {
            $employee = $this->model('Employee')->getById($employeeId);
            $activeContract = $this->model('Payroll')->getActiveContract($employeeId);
            $leaveModel = $this->model('LeaveRequest');
            $annualQuota = LeaveRequest::ANNUAL_LEAVE_QUOTA;
            $usedLeaveDays = $leaveModel->getUsedLeaveDays($employeeId, (int)date('Y'));
            $remainingLeaveDays = max(0, $annualQuota - $usedLeaveDays);
        }

        $this->view('users/profile', [
            'user' => $user,
            'employee' => $employee,
            'activeContract' => $activeContract,
            'usedLeaveDays' => $usedLeaveDays,
            'remainingLeaveDays' => $remainingLeaveDays,
            'annualQuota' => $annualQuota,
        ]);
    }

    // Tự cập nhật thông tin tài khoản & thông tin cá nhân
    public function updateProfile()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/?page=users&action=profile');
            return;
        }

        $userId = (int)($_SESSION['user_id'] ?? 0);
        if ($userId <= 0) {
            $this->redirect('/?page=login');
            return;
        }

        $userModel = $this->getUserModel();
        $user = $userModel->getById($userId);
        if (!$user) {
            http_response_code(404);
            die('Không tìm thấy tài khoản.');
        }

        $fullName = trim($_POST['full_name'] ?? '');
        $email = trim($_POST['email'] ?? '');

        if ($fullName === '' || $email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['error'] = 'Vui lòng nhập đầy đủ họ tên và địa chỉ email hợp lệ.';
            $this->redirect('/?page=users&action=profile');
            return;
        }

        if ($userModel->emailExists($email, $userId)) {
            $_SESSION['error'] = 'Email "' . $email . '" đã được sử dụng bởi tài khoản khác.';
            $this->redirect('/?page=users&action=profile');
            return;
        }

        $employeeId = (int)($user['employee_id'] ?? 0);
        $phone = trim($_POST['phone'] ?? '');
        $gender = trim($_POST['gender'] ?? '');
        $dob = trim($_POST['date_of_birth'] ?? '');
        $address = trim($_POST['address'] ?? '');

        if ($employeeId > 0) {
            if ($phone !== '' && !preg_match('/^[0-9+\-\s()]{8,20}$/', $phone)) {
                $_SESSION['error'] = 'Số điện thoại không hợp lệ (8-20 ký tự).';
                $this->redirect('/?page=users&action=profile');
                return;
            }
            if ($gender !== '' && !in_array($gender, ['male', 'female', 'other'], true)) {
                $_SESSION['error'] = 'Giới tính không hợp lệ.';
                $this->redirect('/?page=users&action=profile');
                return;
            }
            if ($dob !== '') {
                $dt = DateTime::createFromFormat('Y-m-d', $dob);
                if (!$dt || $dt->format('Y-m-d') !== $dob || $dob > date('Y-m-d')) {
                    $_SESSION['error'] = 'Ngày sinh không hợp lệ.';
                    $this->redirect('/?page=users&action=profile');
                    return;
                }
            }
        }

        $userModel->updateOwnProfile($userId, $fullName, $email);
        $_SESSION['user_name'] = $fullName;
        $_SESSION['user_email'] = $email;

        if ($employeeId > 0) {
            $db = Database::connect();
            $stmt = $db->prepare("
                UPDATE employees
                SET full_name = :full_name,
                    email = :email,
                    phone = :phone,
                    gender = :gender,
                    date_of_birth = :date_of_birth,
                    address = :address
                WHERE id = :id
            ");
            $stmt->execute([
                'full_name' => $fullName,
                'email' => $email,
                'phone' => $phone,
                'gender' => $gender !== '' ? $gender : null,
                'date_of_birth' => $dob !== '' ? $dob : null,
                'address' => $address,
                'id' => $employeeId,
            ]);
        }

        $this->logActivity('Cập nhật thông tin tài khoản', 'Tài khoản ' . $email . ' tự cập nhật thông tin cá nhân.');
        $_SESSION['success'] = 'Đã cập nhật thông tin tài khoản thành công.';
        $this->redirect('/?page=users&action=profile');
    }
}

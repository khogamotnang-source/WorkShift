
<?php

class EmployeeController extends Controller
{
    private $employeeModel;
    private $departmentModel;
    private $positionModel;

    public function __construct()
    {
        $this->employeeModel = $this->model('Employee');
        $this->departmentModel = $this->model('Department');
        $this->positionModel = $this->model('Position');
    }

    // Kiểm tra định dạng ngày Y-m-d hợp lệ
    private function isValidDate($date)
    {
        $dt = DateTime::createFromFormat('Y-m-d', $date);
        return $dt && $dt->format('Y-m-d') === $date;
    }

    // Chuẩn hóa và kiểm tra dữ liệu hồ sơ nhân viên dùng chung cho thêm và sửa
    private function validateAndExtractData($post, $isUpdate = false, $excludeId = null)
    {
        $gender = trim($post['gender'] ?? '');
        $dateOfBirth = trim($post['date_of_birth'] ?? '');
        $hireDate = trim($post['hire_date'] ?? '');
        $phone = trim($post['phone'] ?? '');
        $email = trim($post['email'] ?? '');
        $departmentId = trim($post['department_id'] ?? '');
        $positionId = trim($post['position_id'] ?? '');
        $employmentStatus = $isUpdate
            ? trim($post['employment_status'] ?? 'working')
            : 'working';

        $data = [
            'employee_code' => trim($post['employee_code'] ?? ''),
            'full_name' => trim($post['full_name'] ?? ''),
            'gender' => $gender !== '' ? $gender : null,
            'date_of_birth' => $dateOfBirth !== '' ? $dateOfBirth : null,
            'phone' => $phone,
            'email' => $email,
            'address' => trim($post['address'] ?? ''),
            'hire_date' => $hireDate !== '' ? $hireDate : null,
            'department_id' => $departmentId !== '' ? (int)$departmentId : null,
            'position_id' => $positionId !== '' ? (int)$positionId : null,
            'employment_status' => $employmentStatus
        ];

        $error = '';

        if ($data['employee_code'] === '' || $data['full_name'] === '') {
            $error = 'Vui lòng nhập đầy đủ mã nhân viên và họ tên.';
        } elseif ($this->employeeModel->codeExists($data['employee_code'], $excludeId)) {
            $error = 'Mã nhân viên "' . $data['employee_code'] . '" đã tồn tại trong hệ thống.';
        } elseif ($data['gender'] !== null && !in_array($data['gender'], ['male', 'female', 'other'], true)) {
            $error = 'Giới tính không hợp lệ.';
        } elseif ($data['date_of_birth'] !== null && (!$this->isValidDate($data['date_of_birth']) || $data['date_of_birth'] > date('Y-m-d'))) {
            $error = 'Ngày sinh không hợp lệ.';
        } elseif ($data['hire_date'] !== null && !$this->isValidDate($data['hire_date'])) {
            $error = 'Ngày vào làm không hợp lệ.';
        } elseif ($data['date_of_birth'] !== null && $data['hire_date'] !== null && $data['hire_date'] < $data['date_of_birth']) {
            $error = 'Ngày vào làm không được nhỏ hơn ngày sinh.';
        } elseif ($data['phone'] !== '' && !preg_match('/^[0-9+\-\s()]{8,20}$/', $data['phone'])) {
            $error = 'Số điện thoại không hợp lệ (8-20 ký tự số).';
        } elseif ($data['email'] !== '' && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $error = 'Địa chỉ email không hợp lệ.';
        } elseif ($data['department_id'] !== null && !$this->departmentModel->getById($data['department_id'])) {
            $error = 'Phòng ban được chọn không tồn tại.';
        } elseif ($data['position_id'] !== null && !$this->positionModel->getById($data['position_id'])) {
            $error = 'Chức vụ được chọn không tồn tại.';
        } elseif (!in_array($data['employment_status'], ['working', 'on_leave', 'resigned'], true)) {
            $error = 'Trạng thái làm việc không hợp lệ.';
        }

        return [$data, $error];
    }


    // Ngừng hoạt động nhân viên
    public function delete()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/?page=employees');
            return;
        }

        $id = (int)($_POST['id'] ?? 0);

        if ($id <= 0) {
            die('Mã nhân viên không hợp lệ.');
        }

        if (!empty($_SESSION['employee_id']) && (int)$_SESSION['employee_id'] === $id) {
            die('Bạn không thể ngừng hoạt động hồ sơ nhân viên của chính mình.');
        }

        try {
            $this->employeeModel->terminate($id);

            $this->redirect('/?page=employees');

        } catch (Exception $e) {
            die('Không thể ngừng hoạt động nhân viên: '
                . htmlspecialchars($e->getMessage()));
        }
    }

    // Hiển thị form sửa nhân viên
    public function edit()
    {
        $id = (int)($_GET['id'] ?? 0);

        if ($id <= 0) {
            $this->redirect('/?page=employees');
            return;
        }

        $employee = $this->employeeModel->getById($id);

        if (!$employee) {
            die('Không tìm thấy nhân viên.');
        }

        $departments = $this->departmentModel->getAll();
        $positions = $this->positionModel->getAll();

        $this->view('employees/edit', [
            'employee' => $employee,
            'departments' => $departments,
            'positions' => $positions,
            'error' => ''
        ]);
    }

    // Xử lý cập nhật nhân viên
    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/?page=employees');
            return;
        }

        $id = (int)($_POST['id'] ?? 0);

        if ($id <= 0 || !$this->employeeModel->getById($id)) {
            die('Không tìm thấy nhân viên cần cập nhật.');
        }

        [$data, $error] = $this->validateAndExtractData($_POST, true, $id);

        if ($error !== '') {
            $data['id'] = $id;
            $this->view('employees/edit', [
                'employee' => $data,
                'departments' => $this->departmentModel->getAll(),
                'positions' => $this->positionModel->getAll(),
                'error' => $error
            ]);
            return;
        }

        try {
            $this->employeeModel->update($id, $data);
            $this->redirect('/?page=employees');
        } catch (PDOException $e) {
            $data['id'] = $id;
            $msg = $e->getCode() === '23000'
                ? 'Mã nhân viên đã tồn tại trong hệ thống.'
                : 'Không thể cập nhật nhân viên. Vui lòng thử lại.';

            $this->view('employees/edit', [
                'employee' => $data,
                'departments' => $this->departmentModel->getAll(),
                'positions' => $this->positionModel->getAll(),
                'error' => $msg
            ]);
        }
    }


    // Xem chi tiết hồ sơ nhân viên
    public function show()
    {
        $id = (int)($_GET['id'] ?? 0);

        if ($id <= 0) {
            $this->redirect('/?page=employees');
            return;
        }

        $employee = $this->employeeModel->getById($id);

        if (!$employee) {
            http_response_code(404);
            die('Không tìm thấy hồ sơ nhân viên.');
        }

        $managedDeptId = $this->getManagedDepartmentId();
        if ($managedDeptId !== null && (int)($employee['department_id'] ?? 0) !== $managedDeptId) {
            http_response_code(403);
            die('Bạn chỉ được xem hồ sơ nhân viên thuộc phòng ban của mình.');
        }

        $this->view('employees/show', [
            'employee' => $employee
        ]);
    }

    // Cổng tự phục vụ: Hồ sơ cá nhân của nhân viên
    public function myProfile()
    {
        $employeeId = (int)($_SESSION['employee_id'] ?? 0);
        if ($employeeId <= 0) {
            $_SESSION['error'] = 'Tài khoản của bạn chưa được liên kết với hồ sơ nhân viên.';
            $this->redirect('/?page=dashboard');
            return;
        }

        $employee = $this->employeeModel->getById($employeeId);
        if (!$employee) {
            http_response_code(404);
            die('Không tìm thấy hồ sơ nhân viên.');
        }

        $payrollModel = $this->model('Payroll');
        $activeContract = $payrollModel->getActiveContract($employeeId);

        $leaveModel = $this->model('LeaveRequest');
        $usedLeaveDays = $leaveModel->getUsedLeaveDays($employeeId, (int)date('Y'));
        $remainingLeaveDays = max(0, LeaveRequest::ANNUAL_LEAVE_QUOTA - $usedLeaveDays);

        $this->view('employees/my-profile', [
            'employee' => $employee,
            'activeContract' => $activeContract,
            'usedLeaveDays' => $usedLeaveDays,
            'remainingLeaveDays' => $remainingLeaveDays,
            'annualQuota' => LeaveRequest::ANNUAL_LEAVE_QUOTA,
        ]);
    }

    // Hiển thị form thêm nhân viên
    public function create()
    {
        $departments = $this->departmentModel->getAll();
        $positions = $this->positionModel->getAll();
        $suggestedCode = $this->employeeModel->generateNextEmployeeCode();

        $this->view('employees/create', [
            'departments' => $departments,
            'positions' => $positions,
            'old' => [
                'employee_code' => $suggestedCode,
                'hire_date' => date('Y-m-d'),
            ],
            'error' => ''
        ]);
    }

    private function generateInitialPassword($length = 10)
    {
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz23456789';
        $pass = 'Ws';
        $max = strlen($chars) - 1;
        for ($i = 2; $i < $length; $i++) {
            $pass .= $chars[random_int(0, $max)];
        }
        return $pass;
    }

    // Xử lý thêm nhân viên (tự động tạo mã NV + tài khoản + mật khẩu khởi tạo)
    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/?page=employees');
            return;
        }

        $post = $_POST;
        $post['employee_code'] = $this->employeeModel->generateNextEmployeeCode();

        [$data, $error] = $this->validateAndExtractData($post, false, null);

        if ($error !== '') {
            $this->view('employees/create', [
                'departments' => $this->departmentModel->getAll(),
                'positions' => $this->positionModel->getAll(),
                'old' => $data,
                'error' => $error
            ]);
            return;
        }

        try {
            $this->employeeModel->create($data);
            $newEmployeeId = $this->employeeModel->getLastInsertId();

            // Tự động tạo tài khoản & mật khẩu khởi tạo
            $userModel = $this->model('User');
            $loginEmail = $data['email'] !== '' && !$userModel->emailExists($data['email'])
                ? $data['email']
                : (strtolower($data['employee_code']) . '@workshift.vn');

            while ($userModel->emailExists($loginEmail)) {
                $loginEmail = strtolower($data['employee_code']) . random_int(10, 99) . '@workshift.vn';
            }

            $plainPassword = $this->generateInitialPassword(10);

            $userModel->create([
                'employee_id' => $newEmployeeId,
                'full_name' => $data['full_name'],
                'email' => $loginEmail,
                'password' => $plainPassword,
                'initial_password' => $plainPassword,
                'role' => 'employee',
            ]);

            $this->logActivity(
                'Thêm nhân viên & tạo tài khoản',
                "Thêm nhân viên {$data['full_name']} ({$data['employee_code']}) và tạo tự động tài khoản {$loginEmail}."
            );

            $_SESSION['success'] = "Đã thêm nhân viên {$data['full_name']} (Mã: {$data['employee_code']}). Tài khoản tự động: {$loginEmail} | Mật khẩu khởi tạo: {$plainPassword} (đã lưu trong Quản lý tài khoản → Chi tiết).";
            $this->redirect('/?page=employees');
        } catch (PDOException $e) {
            $msg = $e->getCode() === '23000'
                ? 'Mã nhân viên đã tồn tại trong hệ thống.'
                : 'Không thể thêm nhân viên. Vui lòng thử lại.';

            $this->view('employees/create', [
                'departments' => $this->departmentModel->getAll(),
                'positions' => $this->positionModel->getAll(),
                'old' => $data,
                'error' => $msg
            ]);
        }
    }


    // Hiển thị danh sách nhân viên
    public function index()
    {
        $keyword = trim($_GET['keyword'] ?? '');
        $managedDeptId = $this->getManagedDepartmentId();

        $employees = $this->employeeModel->getAll($keyword, false, $managedDeptId);

        $this->view('employees/index', [
            'employees' => $employees,
            'keyword' => $keyword
        ]);
    }
}

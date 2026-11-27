
<?php

class EmployeeController extends Controller
{
    private $employeeModel;

    public function __construct()
    {
        $this->employeeModel = $this->model('Employee');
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

        $departmentModel = $this->model('Department');
        $departments = $departmentModel->getAll();

        $this->view('employees/edit', [
            'employee' => $employee,
            'departments' => $departments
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

        $data = [
            'employee_code' => trim($_POST['employee_code'] ?? ''),
            'full_name' => trim($_POST['full_name'] ?? ''),
            'gender' => !empty($_POST['gender']) ? $_POST['gender'] : null,
            'date_of_birth' => !empty($_POST['date_of_birth']) ? $_POST['date_of_birth'] : null,
            'phone' => trim($_POST['phone'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'address' => trim($_POST['address'] ?? ''),
            'hire_date' => !empty($_POST['hire_date']) ? $_POST['hire_date'] : null,
            'department_id' => !empty($_POST['department_id']) ? $_POST['department_id'] : null,
            'position_id' => !empty($_POST['position_id']) ? $_POST['position_id'] : null,
            'employment_status' => $_POST['employment_status'] ?? 'working'
        ];

        if ($data['employee_code'] === '' || $data['full_name'] === '') {
            die('Mã nhân viên và họ tên không được để trống.');
        }

        try {
            $this->employeeModel->update($id, $data);
            $this->redirect('/?page=employees');
        } catch (PDOException $e) {
            die('Không thể cập nhật nhân viên: ' . htmlspecialchars($e->getMessage()));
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

        $this->view('employees/show', [
            'employee' => $employee
        ]);
    }

    // Hiển thị form thêm nhân viên
    public function create()
    {
        $departmentModel = $this->model('Department');

        $departments = $departmentModel->getAll();
        
        $this->view('employees/create', [
            'departments' => $departments
        ]);
    }

    // Xử lý thêm nhân viên
    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/?page=employees');
            return;
        }

        $data = [
            'employee_code' => trim($_POST['employee_code'] ?? ''),
            'full_name' => trim($_POST['full_name'] ?? ''),
            'gender' => $_POST['gender'] ?? null,
            'date_of_birth' => $_POST['date_of_birth'] ?: null,
            'phone' => trim($_POST['phone'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'address' => trim($_POST['address'] ?? ''),
            'hire_date' => $_POST['hire_date'] ?? date('Y-m-d'),
            'department_id' => !empty($_POST['department_id']) ? $_POST['department_id'] : null,
            'position_id' => !empty($_POST['position_id']) ? $_POST['position_id'] : null,
            'employment_status' => 'working'
        ];

        if ($data['employee_code'] === '' || $data['full_name'] === '') {
            die('Vui lòng nhập mã nhân viên và họ tên.');
        }

        try {
            $this->employeeModel->create($data);
            $this->redirect('/?page=employees');
        } catch (PDOException $e) {
    die(
        'Lỗi MySQL: ' .
        htmlspecialchars($e->getMessage())
    );
}
    }


    // Hiển thị danh sách nhân viên
    public function index()
    {
        $keyword = trim($_GET['keyword'] ?? '');

        $employees = $this->employeeModel->getAll($keyword);

        $this->view('employees/index', [
            'employees' => $employees,
            'keyword' => $keyword
        ]);
    }
}

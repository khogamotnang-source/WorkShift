<?php

class DepartmentController extends Controller
{
    private $departmentModel;

    public function __construct()
    {
        $this->departmentModel = $this->model('Department');
    }

    private function checkPermission()
    {
        $role = $_SESSION['user_role'] ?? '';

        if (!in_array($role, ['admin', 'hr'], true)) {
            http_response_code(403);
            die('Bạn không có quyền quản lý phòng ban.');
        }
    }

    public function index()
    {
        $departments = $this->departmentModel->getAll();
        $isAdminOrHr = in_array($_SESSION['user_role'] ?? '', ['admin', 'hr'], true);

        $this->view('departments/index', [
            'departments' => $departments,
            'isAdminOrHr' => $isAdminOrHr
        ]);
    }

    public function store()
    {
        $this->checkPermission();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/?page=departments');
            return;
        }

        $code = strtoupper(trim($_POST['department_code'] ?? ''));
        $name = trim($_POST['department_name'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if ($code === '' || $name === '') {
            $_SESSION['error'] = 'Vui lòng nhập đầy đủ mã phòng ban và tên phòng ban.';
            $this->redirect('/?page=departments');
            return;
        }

        if ($this->departmentModel->codeExists($code)) {
            $_SESSION['error'] = 'Mã phòng ban "' . $code . '" đã tồn tại.';
            $this->redirect('/?page=departments');
            return;
        }

        $this->departmentModel->create([
            'department_code' => $code,
            'department_name' => $name,
            'description' => $description
        ]);

        $_SESSION['success'] = 'Đã thêm phòng ban mới.';
        $this->redirect('/?page=departments');
    }

    public function edit()
    {
        $this->checkPermission();

        $id = (int)($_GET['id'] ?? 0);
        $department = $id > 0 ? $this->departmentModel->getById($id) : null;

        if (!$department) {
            die('Không tìm thấy phòng ban.');
        }

        $this->view('departments/edit', [
            'department' => $department
        ]);
    }

    public function update()
    {
        $this->checkPermission();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/?page=departments');
            return;
        }

        $id = (int)($_POST['id'] ?? 0);
        $existing = $id > 0 ? $this->departmentModel->getById($id) : null;

        if (!$existing) {
            die('Không tìm thấy phòng ban.');
        }

        $code = strtoupper(trim($_POST['department_code'] ?? ''));
        $name = trim($_POST['department_name'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if ($code === '' || $name === '') {
            $_SESSION['error'] = 'Vui lòng nhập đầy đủ mã phòng ban và tên phòng ban.';
            $this->redirect('/?page=departments&action=edit&id=' . $id);
            return;
        }

        if ($this->departmentModel->codeExists($code, $id)) {
            $_SESSION['error'] = 'Mã phòng ban "' . $code . '" đã tồn tại.';
            $this->redirect('/?page=departments&action=edit&id=' . $id);
            return;
        }

        $this->departmentModel->update($id, [
            'department_code' => $code,
            'department_name' => $name,
            'description' => $description
        ]);

        $_SESSION['success'] = 'Đã cập nhật phòng ban.';
        $this->redirect('/?page=departments');
    }

    public function delete()
    {
        $this->checkPermission();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/?page=departments');
            return;
        }

        $id = (int)($_POST['id'] ?? 0);

        if ($id <= 0 || !$this->departmentModel->getById($id)) {
            $_SESSION['error'] = 'Không tìm thấy phòng ban.';
            $this->redirect('/?page=departments');
            return;
        }

        if ($this->departmentModel->hasEmployees($id)) {
            $_SESSION['error'] = 'Không thể xóa phòng ban đang có nhân viên trực thuộc.';
            $this->redirect('/?page=departments');
            return;
        }

        $this->departmentModel->delete($id);
        $_SESSION['success'] = 'Đã xóa phòng ban.';
        $this->redirect('/?page=departments');
    }
}

<?php

class PositionController extends Controller
{
    private $positionModel;

    public function __construct()
    {
        $this->positionModel = $this->model('Position');
    }

    private function checkPermission()
    {
        $role = $_SESSION['user_role'] ?? '';

        if (!in_array($role, ['admin', 'hr'], true)) {
            http_response_code(403);
            die('Bạn không có quyền quản lý chức vụ.');
        }
    }

    public function index()
    {
        $this->checkPermission();

        $positions = $this->positionModel->getAll();

        $this->view('positions/index', [
            'positions' => $positions
        ]);
    }

    public function store()
    {
        $this->checkPermission();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/?page=positions');
            return;
        }

        $name = trim($_POST['position_name'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if ($name === '') {
            $_SESSION['error'] = 'Vui lòng nhập tên chức vụ.';
            $this->redirect('/?page=positions');
            return;
        }

        if ($this->positionModel->nameExists($name)) {
            $_SESSION['error'] = 'Chức vụ "' . $name . '" đã tồn tại.';
            $this->redirect('/?page=positions');
            return;
        }

        $this->positionModel->create([
            'position_name' => $name,
            'description' => $description
        ]);

        $_SESSION['success'] = 'Đã thêm chức vụ mới.';
        $this->redirect('/?page=positions');
    }

    public function edit()
    {
        $this->checkPermission();

        $id = (int)($_GET['id'] ?? 0);
        $position = $id > 0 ? $this->positionModel->getById($id) : null;

        if (!$position) {
            die('Không tìm thấy chức vụ.');
        }

        $this->view('positions/edit', [
            'position' => $position
        ]);
    }

    public function update()
    {
        $this->checkPermission();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/?page=positions');
            return;
        }

        $id = (int)($_POST['id'] ?? 0);
        $existing = $id > 0 ? $this->positionModel->getById($id) : null;

        if (!$existing) {
            die('Không tìm thấy chức vụ.');
        }

        $name = trim($_POST['position_name'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if ($name === '') {
            $_SESSION['error'] = 'Vui lòng nhập tên chức vụ.';
            $this->redirect('/?page=positions&action=edit&id=' . $id);
            return;
        }

        if ($this->positionModel->nameExists($name, $id)) {
            $_SESSION['error'] = 'Chức vụ "' . $name . '" đã tồn tại.';
            $this->redirect('/?page=positions&action=edit&id=' . $id);
            return;
        }

        $this->positionModel->update($id, [
            'position_name' => $name,
            'description' => $description
        ]);

        $_SESSION['success'] = 'Đã cập nhật chức vụ.';
        $this->redirect('/?page=positions');
    }

    public function delete()
    {
        $this->checkPermission();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/?page=positions');
            return;
        }

        $id = (int)($_POST['id'] ?? 0);

        if ($id <= 0 || !$this->positionModel->getById($id)) {
            $_SESSION['error'] = 'Không tìm thấy chức vụ.';
            $this->redirect('/?page=positions');
            return;
        }

        if ($this->positionModel->hasEmployees($id)) {
            $_SESSION['error'] = 'Không thể xóa chức vụ đang được gán cho nhân viên.';
            $this->redirect('/?page=positions');
            return;
        }

        $this->positionModel->delete($id);
        $_SESSION['success'] = 'Đã xóa chức vụ.';
        $this->redirect('/?page=positions');
    }
}

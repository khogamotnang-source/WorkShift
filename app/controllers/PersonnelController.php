
<?php

class PersonnelController extends Controller
{
    private $employeeModel;

    public function __construct()
    {
        $this->employeeModel = $this->model('Employee');
    }

    // Kiểm tra quyền Admin và HR
    private function checkPermission()
    {
        $role = $_SESSION['user_role'] ?? '';

        if (!in_array($role, ['admin', 'hr'])) {
            die('Bạn không có quyền truy cập chức năng này.');
        }
    }

    // Trang quản lý nhân sự
    public function index()
    {
        $this->checkPermission();

        $keyword = trim($_GET['keyword'] ?? '');
        $departmentId = $_GET['department_id'] ?? '';
        $status = $_GET['status'] ?? '';

        $allowedStatuses = ['working', 'on_leave', 'resigned'];

        if (!in_array($status, $allowedStatuses, true)) {
            $status = '';
        }

        $employeeModel = $this->model('Employee');
        $departmentModel = $this->model('Department');

        $employees = $employeeModel->getPersonnelList(
            $keyword,
            $departmentId,
            $status
        );

        $statistics = $employeeModel->getPersonnelStatistics();
        $departments = $departmentModel->getAll();

        $this->view('personnel/index', [
            'employees' => $employees,
            'statistics' => $statistics,
            'departments' => $departments,
            'keyword' => $keyword,
            'departmentId' => $departmentId,
            'status' => $status
        ]);
    }
}

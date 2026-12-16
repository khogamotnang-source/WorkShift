
<?php

class AttendanceController extends Controller
{
    private $attendanceModel;
    private $employeeModel;
    private $departmentModel;

    public function __construct()
    {
        $this->attendanceModel = $this->model('Attendance');
        $this->employeeModel = $this->model('Employee');
        $this->departmentModel = $this->model('Department');
    }

    // Kiểm tra quyền Admin và HR
    private function checkPermission()
    {
        $role = $_SESSION['user_role'] ?? '';

        if (!in_array($role, ['admin', 'hr'], true)) {
            die('Bạn không có quyền truy cập chức năng này.');
        }
    }

    // Trang quản lý chấm công

public function index()
{
    $this->checkPermission();

    // Bộ lọc chấm công theo ngày
    $keyword = trim($_GET['keyword'] ?? '');
    $date = $_GET['date'] ?? date('Y-m-d');
    $departmentId = $_GET['department_id'] ?? '';
    $status = $_GET['status'] ?? '';

    // Bộ lọc thống kê theo tháng
    $month = (int)($_GET['month'] ?? date('m'));
    $year = (int)($_GET['year'] ?? date('Y'));

    // Kiểm tra ngày hợp lệ
    $dateObject = DateTime::createFromFormat('Y-m-d', $date);

    if (!$dateObject || $dateObject->format('Y-m-d') !== $date) {
        $date = date('Y-m-d');
    }

    // Kiểm tra tháng và năm
    if ($month < 1 || $month > 12) {
        $month = (int)date('m');
    }

    if ($year < 2020 || $year > 2100) {
        $year = (int)date('Y');
    }

    // Kiểm tra trạng thái hợp lệ
    $allowedStatuses = [
        'present',
        'late',
        'absent',
        'leave',
        'half_day'
    ];

    if (!in_array($status, $allowedStatuses, true)) {
        $status = '';
    }

    // Danh sách chấm công theo ngày
    $attendances = $this->attendanceModel->getAll(
        $keyword,
        $date,
        $departmentId,
        $status
    );

    // Thống kê chấm công trong ngày
    $statistics = $this->attendanceModel->getStatistics($date);

    // Thống kê công theo tháng của từng nhân viên
    $monthlySummary = $this->attendanceModel->getMonthlySummary(
        $month,
        $year
    );

    $employees = $this->employeeModel->getAll();
    $departments = $this->departmentModel->getAll();

    $this->view('attendances/index', [
        'attendances' => $attendances,
        'statistics' => $statistics,
        'monthlySummary' => $monthlySummary,
        'month' => $month,
        'year' => $year,
        'employees' => $employees,
        'departments' => $departments,
        'keyword' => $keyword,
        'date' => $date,
        'departmentId' => $departmentId,
        'status' => $status
    ]);
}


    // Hiển thị form thêm chấm công
    public function create()
    {
        $this->checkPermission();

        $employees = $this->employeeModel->getAll();

        $this->view('attendances/create', [
            'employees' => $employees
        ]);
    }

    // Lưu bản ghi chấm công
    public function store()
    {
        $this->checkPermission();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/?page=attendances');
            exit;
        }

        $employeeId = (int)($_POST['employee_id'] ?? 0);
        $attendanceDate = trim($_POST['attendance_date'] ?? '');
        $checkIn = trim($_POST['check_in'] ?? '');
        $checkOut = trim($_POST['check_out'] ?? '');
        $status = $_POST['status'] ?? 'present';
        $note = trim($_POST['note'] ?? '');

        $allowedStatuses = ['present', 'late', 'absent', 'leave', 'half_day'];

        $dateObject = DateTime::createFromFormat('Y-m-d', $attendanceDate);

        if (
            $employeeId <= 0 ||
            !$dateObject ||
            $dateObject->format('Y-m-d') !== $attendanceDate ||
            !in_array($status, $allowedStatuses, true)
        ) {
            die('Dữ liệu chấm công không hợp lệ.');
        }

        $employee = $this->employeeModel->getById($employeeId);

        if (!$employee) {
            die('Không tìm thấy nhân viên.');
        }

        if (($employee['employment_status'] ?? '') === 'resigned') {
            die('Nhân viên đã nghỉ việc, không thể chấm công.');
        }

        try {
            $this->attendanceModel->create([
                'employee_id' => $employeeId,
                'attendance_date' => $attendanceDate,
                'check_in' => $checkIn,
                'check_out' => $checkOut,
                'status' => $status,
                'note' => $note
            ]);

            header('Location: ' . BASE_URL . '/?page=attendances');
            exit;

        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                die('Nhân viên này đã có bản ghi chấm công trong ngày được chọn.');
            }

            throw $e;
        }
    }

}

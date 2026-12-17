
<?php

class AttendanceController extends Controller
{
    private $attendanceModel;
    private $employeeModel;
    private $departmentModel;
    private $shiftModel;

    public function __construct()
    {
        $this->attendanceModel = $this->model('Attendance');
        $this->employeeModel = $this->model('Employee');
        $this->departmentModel = $this->model('Department');
        $this->shiftModel = $this->model('Shift');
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
    $role = $_SESSION['user_role'] ?? '';
    if (!in_array($role, ['admin', 'hr', 'manager'], true)) {
        http_response_code(403);
        die('Bạn không có quyền truy cập chức năng này.');
    }

    // Bộ lọc chấm công theo ngày
    $keyword = trim($_GET['keyword'] ?? '');
    $date = $_GET['date'] ?? date('Y-m-d');
    $managedDeptId = $this->getManagedDepartmentId();
    $departmentId = $managedDeptId !== null ? (string)$managedDeptId : ($_GET['department_id'] ?? '');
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
    $statistics = $this->attendanceModel->getStatistics($date, $managedDeptId);

    // Thống kê công theo tháng của từng nhân viên
    $monthlySummary = $this->attendanceModel->getMonthlySummary(
        $month,
        $year,
        $managedDeptId
    );

    $employees = $this->employeeModel->getAll('', false, $managedDeptId);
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

    // Chuẩn hóa và kiểm tra dữ liệu chấm công dùng chung cho thêm và sửa
    private function validateAttendanceInput($post)
    {
        $employeeId = (int)($post['employee_id'] ?? 0);
        $attendanceDate = trim($post['attendance_date'] ?? '');
        $checkIn = trim($post['check_in'] ?? '');
        $checkOut = trim($post['check_out'] ?? '');
        $status = $post['status'] ?? 'present';
        $note = trim($post['note'] ?? '');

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

        if ($checkIn !== '' && !preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $checkIn)) {
            die('Định dạng giờ vào không hợp lệ.');
        }

        if ($checkOut !== '' && !preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $checkOut)) {
            die('Định dạng giờ ra không hợp lệ.');
        }

        if ($checkIn !== '' && $checkOut !== '' && strtotime($checkOut) < strtotime($checkIn)) {
            die('Giờ ra không được nhỏ hơn giờ vào.');
        }

        $employee = $this->employeeModel->getById($employeeId);

        if (!$employee) {
            die('Không tìm thấy nhân viên.');
        }

        if (($employee['employment_status'] ?? '') === 'resigned') {
            die('Nhân viên đã nghỉ việc, không thể chấm công.');
        }

        // Nếu nhân viên có ca làm việc được phân trong ngày và giờ vào vượt quá giờ bắt đầu + phút cho phép,
        // tự động ghi nhận trạng thái đi muộn khi đang chọn Có mặt
        if ($status === 'present' && $checkIn !== '') {
            $assignedShift = $this->shiftModel->getAssignedShiftForEmployee($employeeId, $attendanceDate);
            if ($assignedShift) {
                $deadline = strtotime($assignedShift['start_time']) + ((int)$assignedShift['grace_minutes'] * 60);
                if (strtotime($checkIn) > $deadline) {
                    $status = 'late';
                    if ($note === '') {
                        $note = 'Tự động tính đi muộn theo ' . $assignedShift['shift_name'];
                    }
                }
            }
        }

        return [
            'employee_id' => $employeeId,
            'attendance_date' => $attendanceDate,
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'status' => $status,
            'note' => $note
        ];
    }

    // Lưu bản ghi chấm công
    public function store()
    {
        $this->checkPermission();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/?page=attendances');
            exit;
        }

        $data = $this->validateAttendanceInput($_POST);

        try {
            $this->attendanceModel->create($data);

            header('Location: ' . BASE_URL . '/?page=attendances&date=' . urlencode($data['attendance_date']));
            exit;

        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                die('Nhân viên này đã có bản ghi chấm công trong ngày được chọn.');
            }

            throw $e;
        }
    }

    // Hiển thị form sửa chấm công
    public function edit()
    {
        $this->checkPermission();

        $id = (int)($_GET['id'] ?? 0);

        if ($id <= 0) {
            header('Location: ' . BASE_URL . '/?page=attendances');
            exit;
        }

        $attendance = $this->attendanceModel->getById($id);

        if (!$attendance) {
            die('Không tìm thấy bản ghi chấm công.');
        }

        $employees = $this->employeeModel->getAll('', true);

        $this->view('attendances/edit', [
            'attendance' => $attendance,
            'employees' => $employees
        ]);
    }

    // Cập nhật bản ghi chấm công
    public function update()
    {
        $this->checkPermission();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/?page=attendances');
            exit;
        }

        $id = (int)($_POST['id'] ?? 0);

        if ($id <= 0 || !$this->attendanceModel->getById($id)) {
            die('Không tìm thấy bản ghi chấm công.');
        }

        $data = $this->validateAttendanceInput($_POST);

        try {
            $this->attendanceModel->update($id, $data);

            header('Location: ' . BASE_URL . '/?page=attendances&date=' . urlencode($data['attendance_date']));
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                die('Nhân viên này đã có bản ghi chấm công trong ngày được chọn.');
            }

            throw $e;
        }
    }

    // Xóa bản ghi chấm công
    public function delete()
    {
        $this->checkPermission();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/?page=attendances');
            exit;
        }

        $id = (int)($_POST['id'] ?? 0);
        $attendance = $id > 0 ? $this->attendanceModel->getById($id) : null;

        if (!$attendance) {
            die('Không tìm thấy bản ghi chấm công.');
        }

        $this->attendanceModel->delete($id);

        header('Location: ' . BASE_URL . '/?page=attendances&date=' . urlencode($attendance['attendance_date']));
        exit;
    }

    // Cổng tự phục vụ: xem bảng công cá nhân & tự check-in/check-out
    public function myAttendance()
    {
        $employeeId = (int)($_SESSION['employee_id'] ?? 0);
        if ($employeeId <= 0) {
            die('Tài khoản chưa được liên kết với hồ sơ nhân viên.');
        }

        $month = (int)($_GET['month'] ?? date('n'));
        $year = (int)($_GET['year'] ?? date('Y'));
        if ($month < 1 || $month > 12) {
            $month = (int)date('n');
        }
        if ($year < 2020 || $year > 2100) {
            $year = (int)date('Y');
        }

        $today = date('Y-m-d');
        $todayRecord = $this->attendanceModel->getTodayRecord($employeeId, $today);
        $todayShift = $this->shiftModel->getAssignedShiftForEmployee($employeeId, $today);
        $records = $this->attendanceModel->getByEmployee($employeeId, $month, $year);

        $this->view('attendances/my-attendance', [
            'todayRecord' => $todayRecord,
            'todayShift' => $todayShift,
            'records' => $records,
            'month' => $month,
            'year' => $year
        ]);
    }

    // Nhân viên tự Check-in hôm nay
    public function checkIn()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/?page=attendances&action=myAttendance');
            return;
        }

        $employeeId = (int)($_SESSION['employee_id'] ?? 0);
        if ($employeeId <= 0) {
            die('Tài khoản chưa được liên kết với hồ sơ nhân viên.');
        }

        $today = date('Y-m-d');
        if ($this->attendanceModel->getTodayRecord($employeeId, $today)) {
            $_SESSION['error'] = 'Bạn đã chấm công hôm nay rồi.';
            $this->redirect('/?page=attendances&action=myAttendance');
            return;
        }

        $nowTime = date('H:i:s');
        $status = 'present';
        $note = 'Tự check-in';

        $assignedShift = $this->shiftModel->getAssignedShiftForEmployee($employeeId, $today);
        if ($assignedShift) {
            $deadline = strtotime($assignedShift['start_time']) + ((int)$assignedShift['grace_minutes'] * 60);
            if (strtotime($nowTime) > $deadline) {
                $status = 'late';
                $note = 'Tự check-in muộn (' . $assignedShift['shift_name'] . ')';
            }
        }

        $this->attendanceModel->create([
            'employee_id' => $employeeId,
            'attendance_date' => $today,
            'check_in' => $nowTime,
            'check_out' => '',
            'status' => $status,
            'note' => $note
        ]);

        $_SESSION['success'] = 'Check-in thành công lúc ' . substr($nowTime, 0, 5) . '.';
        $this->redirect('/?page=attendances&action=myAttendance');
    }

    // Nhân viên tự Check-out hôm nay
    public function checkOut()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/?page=attendances&action=myAttendance');
            return;
        }

        $employeeId = (int)($_SESSION['employee_id'] ?? 0);
        if ($employeeId <= 0) {
            die('Tài khoản chưa được liên kết với hồ sơ nhân viên.');
        }

        $today = date('Y-m-d');
        $record = $this->attendanceModel->getTodayRecord($employeeId, $today);

        if (!$record || empty($record['check_in'])) {
            $_SESSION['error'] = 'Bạn chưa check-in hôm nay.';
            $this->redirect('/?page=attendances&action=myAttendance');
            return;
        }

        if (!empty($record['check_out'])) {
            $_SESSION['error'] = 'Bạn đã check-out hôm nay rồi.';
            $this->redirect('/?page=attendances&action=myAttendance');
            return;
        }

        $nowTime = date('H:i:s');
        $workMinutes = (int)floor((strtotime($nowTime) - strtotime($record['check_in'])) / 60);

        $this->attendanceModel->checkOut((int)$record['id'], $nowTime, $workMinutes);
        $_SESSION['success'] = 'Check-out thành công lúc ' . substr($nowTime, 0, 5) . '.';
        $this->redirect('/?page=attendances&action=myAttendance');
    }

    // Bảng công tổng hợp tháng
    public function summary()
    {
        $month = (int)($_GET['month'] ?? date('n'));
        $year = (int)($_GET['year'] ?? date('Y'));
        if ($month < 1 || $month > 12) {
            $month = (int)date('n');
        }
        if ($year < 2020 || $year > 2100) {
            $year = (int)date('Y');
        }

        $managedDeptId = $this->getManagedDepartmentId();
        $departmentFilter = $managedDeptId !== null
            ? $managedDeptId
            : (int)($_GET['department_id'] ?? 0);

        $rows = $this->attendanceModel->getMonthlySummary(
            $month,
            $year,
            $departmentFilter > 0 ? $departmentFilter : null
        );
        $departments = $this->departmentModel->getAll();

        $this->view('attendances/summary', [
            'rows' => $rows,
            'month' => $month,
            'year' => $year,
            'departments' => $departments,
            'departmentFilter' => $departmentFilter,
            'isManager' => ($managedDeptId !== null),
        ]);
    }

    // Xuất bảng công tổng hợp tháng ra CSV
    public function exportSummary()
    {
        $month = (int)($_GET['month'] ?? date('n'));
        $year = (int)($_GET['year'] ?? date('Y'));
        if ($month < 1 || $month > 12) {
            $month = (int)date('n');
        }
        if ($year < 2020 || $year > 2100) {
            $year = (int)date('Y');
        }

        $managedDeptId = $this->getManagedDepartmentId();
        $departmentFilter = $managedDeptId !== null
            ? $managedDeptId
            : (int)($_GET['department_id'] ?? 0);

        $rows = $this->attendanceModel->getMonthlySummary(
            $month,
            $year,
            $departmentFilter > 0 ? $departmentFilter : null
        );

        $filename = sprintf('bang-cong-thang-%02d-%d.csv', $month, $year);
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $out = fopen('php://output', 'w');
        fwrite($out, "\xEF\xBB\xBF");
        fputcsv($out, [
            'Mã NV',
            'Họ và tên',
            'Phòng ban',
            'Đúng giờ',
            'Đi muộn',
            'Nửa ngày',
            'Nghỉ phép',
            'Vắng mặt',
            'Tổng công quy đổi',
            'Tổng giờ làm',
            'Giờ OT đã duyệt',
        ]);

        foreach ($rows as $r) {
            $stdDays = (int)$r->present_days + (int)$r->late_days + ((int)$r->half_days * 0.5);
            $workHours = round(((int)$r->total_work_minutes) / 60, 1);
            fputcsv($out, [
                $r->employee_code,
                $r->full_name,
                $r->department_name,
                (int)$r->present_days,
                (int)$r->late_days,
                (int)$r->half_days,
                (int)$r->leave_days,
                (int)$r->absent_days,
                $stdDays,
                $workHours,
                (float)$r->approved_ot_hours,
            ]);
        }

        fclose($out);
        exit;
    }

}

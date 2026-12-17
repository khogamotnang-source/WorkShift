
<?php

class PayrollController extends Controller
{
    private $payrollModel;
    private $employeeModel;

    public function __construct()
    {
        $this->payrollModel = $this->model('Payroll');
        $this->employeeModel = $this->model('Employee');
    }

    // Kiểm tra quyền Admin và HR
    private function checkPermission()
    {
        $role = $_SESSION['user_role'] ?? '';

        if (!in_array($role, ['admin', 'hr'], true)) {
            die('Bạn không có quyền truy cập chức năng này.');
        }
    }

    // Danh sách bảng lương
    public function index()
    {
        $this->checkPermission();

        $month = $_GET['month'] ?? date('n');
        $year = $_GET['year'] ?? date('Y');
        $keyword = trim($_GET['keyword'] ?? '');
        $status = $_GET['status'] ?? '';

        if (!is_numeric($month) || $month < 1 || $month > 12) {
            $month = date('n');
        }

        if (!is_numeric($year) || $year < 2020 || $year > 2100) {
            $year = date('Y');
        }

        if (!in_array($status, ['', 'paid', 'unpaid'], true)) {
            $status = '';
        }

        $payrolls = $this->payrollModel->getAll(
            $month,
            $year,
            $keyword,
            $status
        );

        $statistics = $this->payrollModel->getStatistics(
            $month,
            $year
        );

        $this->view('payrolls/index', [
            'payrolls' => $payrolls,
            'statistics' => $statistics,
            'month' => $month,
            'year' => $year,
            'keyword' => $keyword,
            'status' => $status
        ]);
    }

    // Hiển thị form tạo bảng lương
    public function create()
    {
        $this->checkPermission();

        $employees = $this->employeeModel->getAll();

        $this->view('payrolls/create', [
            'employees' => $employees
        ]);
    }


    // Hiển thị và xử lý tạo bảng lương hàng loạt


public function bulkCreate()
{
    $this->checkPermission();

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: ' . BASE_URL . '/?page=payrolls');
        exit;
    }

    $month = (int)($_POST['payroll_month'] ?? 0);
    $year = (int)($_POST['payroll_year'] ?? 0);

    if ($month < 1 || $month > 12 || $year < 2020 || $year > 2100) {
        die('Tháng hoặc năm không hợp lệ.');
    }

    try {
        $created = $this->payrollModel->createBulk($month, $year);

        $_SESSION['success_message'] =
            "Đã tạo {$created} bảng lương cho tháng {$month}/{$year}.";

        header(
            'Location: ' . BASE_URL .
            '/?page=payrolls&month=' . $month .
            '&year=' . $year
        );
        exit;

    } catch (PDOException $e) {
        die('Không thể tạo bảng lương: ' . $e->getMessage());
    }
}


    // Lưu bảng lương
    public function store()
    {
        $this->checkPermission();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/?page=payrolls');
            exit;
        }

        $employeeId = (int)($_POST['employee_id'] ?? 0);
        $month = (int)($_POST['payroll_month'] ?? 0);
        $year = (int)($_POST['payroll_year'] ?? 0);

        $overtimeHours = (float)($_POST['overtime_hours'] ?? 0);
        $allowance = (float)($_POST['allowance'] ?? 0);
        $bonus = (float)($_POST['bonus'] ?? 0);
        $deduction = (float)($_POST['deduction'] ?? 0);
        $applyStatutory = isset($_POST['apply_statutory']);
        $note = trim($_POST['note'] ?? '');

        if (
            $employeeId <= 0 ||
            $month < 1 || $month > 12 ||
            $year < 2020 || $year > 2100 ||
            $overtimeHours < 0 ||
            $allowance < 0 ||
            $bonus < 0 ||
            $deduction < 0
        ) {
            die('Dữ liệu bảng lương không hợp lệ.');
        }

        $employee = $this->employeeModel->getById($employeeId);

        if (!$employee) {
            die('Không tìm thấy nhân viên.');
        }

        if (($employee['employment_status'] ?? '') === 'resigned') {
            die('Nhân viên đã nghỉ việc, không thể tạo bảng lương.');
        }

        $contract = $this->payrollModel->getActiveContract($employeeId, $month, $year);

        if (!$contract || $contract->salary <= 0) {
            die('Nhân viên chưa có hợp đồng hiệu lực trong kỳ lương được chọn hoặc chưa có mức lương hợp lệ.');
        }

        $calc = Payroll::calculateComponents(
            $contract->salary,
            $overtimeHours,
            $allowance,
            $bonus,
            $deduction,
            $applyStatutory
        );

        if ($deduction > (float)$contract->salary + $calc['overtime_pay'] + $allowance + $bonus) {
            die('Khoản khấu trừ không được lớn hơn tổng thu nhập.');
        }

        try {
            $this->payrollModel->create([
                'employee_id' => $employeeId,
                'contract_id' => $contract->id,
                'payroll_month' => $month,
                'payroll_year' => $year,
                'base_salary' => $contract->salary,
                'overtime_hours' => $overtimeHours,
                'allowance' => $allowance,
                'bonus' => $bonus,
                'deduction' => $deduction,
                'apply_statutory' => $applyStatutory,
                'note' => $note
            ]);

            header('Location: ' . BASE_URL . '/?page=payrolls');
            exit;

        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                die('Nhân viên này đã có bảng lương trong tháng được chọn.');
            }

            throw $e;
        }
    }

    // Hiển thị form chỉnh sửa bảng lương
public function edit()
{
    $this->checkPermission();

    $id = (int)($_GET['id'] ?? 0);

    if ($id <= 0) {
        die('ID bảng lương không hợp lệ.');
    }

    $payroll = $this->payrollModel->getById($id);

    if (!$payroll) {
        die('Không tìm thấy bảng lương.');
    }

    if ($payroll->payment_status === 'paid') {
        die('Không thể chỉnh sửa bảng lương đã thanh toán.');
    }

    if ($deduction > (float)$payroll->base_salary + $allowance + $bonus) {
        die('Khoản khấu trừ không được lớn hơn tổng thu nhập.');
    }

    $this->view('payrolls/edit', [
        'payroll' => $payroll
    ]);
}


// Cập nhật bảng lương
public function update()
{
    $this->checkPermission();

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: ' . BASE_URL . '/?page=payrolls');
        exit;
    }

    $id = (int)($_POST['id'] ?? 0);

    $overtimeHours = (float)($_POST['overtime_hours'] ?? 0);
    $allowance = (float)($_POST['allowance'] ?? -1);
    $bonus = (float)($_POST['bonus'] ?? -1);
    $deduction = (float)($_POST['deduction'] ?? -1);
    $applyStatutory = isset($_POST['apply_statutory']);
    $note = trim($_POST['note'] ?? '');

    if (
        $id <= 0 ||
        $overtimeHours < 0 ||
        $allowance < 0 ||
        $bonus < 0 ||
        $deduction < 0
    ) {
        die('Dữ liệu cập nhật không hợp lệ.');
    }

    $payroll = $this->payrollModel->getById($id);

    if (!$payroll) {
        die('Không tìm thấy bảng lương.');
    }

    if ($payroll->payment_status === 'paid') {
        die('Không thể chỉnh sửa bảng lương đã thanh toán.');
    }

    $calc = Payroll::calculateComponents(
        $payroll->base_salary,
        $overtimeHours,
        $allowance,
        $bonus,
        $deduction,
        $applyStatutory
    );

    if ($deduction > (float)$payroll->base_salary + $calc['overtime_pay'] + $allowance + $bonus) {
        die('Khoản khấu trừ không được lớn hơn tổng thu nhập.');
    }

    $this->payrollModel->update($id, [
    'base_salary' => $payroll->base_salary,
    'overtime_hours' => $overtimeHours,
    'allowance' => $allowance,
    'bonus' => $bonus,
    'deduction' => $deduction,
    'apply_statutory' => $applyStatutory,
    'note' => $note
]);

    $_SESSION['success_message'] = 'Cập nhật bảng lương thành công.';

    header('Location: ' . BASE_URL . '/?page=payrolls');
    exit;
}

    // Xác nhận thanh toán bảng lương
    // Chỉ nhận POST và chỉ cho phép chuyển một chiều unpaid -> paid.
    // Bảng lương đã thanh toán không thể quay lại trạng thái chưa thanh toán.
    public function payment()
    {
        $this->checkPermission();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            die('Phương thức không được hỗ trợ.');
        }

        $id = (int)($_POST['id'] ?? 0);

        if ($id <= 0) {
            die('Thông tin thanh toán không hợp lệ.');
        }

        $payroll = $this->payrollModel->getById($id);

        if (!$payroll) {
            die('Không tìm thấy bảng lương.');
        }

        if ($payroll->payment_status !== 'unpaid') {
            die('Bảng lương đã được thanh toán, không thể thay đổi trạng thái.');
        }

        // Câu UPDATE có điều kiện payment_status = 'unpaid'
        // nên hai yêu cầu gửi cùng lúc cũng chỉ một yêu cầu thành công
        if (!$this->payrollModel->markAsPaid($id)) {
            die('Không thể xác nhận thanh toán. Bảng lương có thể đã được xử lý.');
        }

        $this->logActivity('Xác nhận thanh toán lương', 'Thanh toán bảng lương #' . $id . ' tháng ' . (int)$payroll->payroll_month . '/' . (int)$payroll->payroll_year . '.');
        $this->notifyEmployee(
            (int)$payroll->employee_id,
            'Đã thanh toán lương tháng ' . (int)$payroll->payroll_month . '/' . (int)$payroll->payroll_year,
            'Phiếu lương tháng ' . (int)$payroll->payroll_month . '/' . (int)$payroll->payroll_year . ' của bạn đã được thanh toán.',
            '/?page=payrolls&action=myPayrolls'
        );

        header(
            'Location: ' . BASE_URL .
            '/?page=payrolls&month=' . (int)$payroll->payroll_month .
            '&year=' . (int)$payroll->payroll_year
        );
        exit;
    }

    // Xuất bảng lương ra file CSV (mở trực tiếp bằng Excel)
    public function export()
    {
        $this->checkPermission();

        $month = (int)($_GET['month'] ?? date('n'));
        $year = (int)($_GET['year'] ?? date('Y'));
        $keyword = trim($_GET['keyword'] ?? '');
        $status = $_GET['status'] ?? '';

        if ($month < 1 || $month > 12) {
            $month = (int)date('n');
        }
        if ($year < 2020 || $year > 2100) {
            $year = (int)date('Y');
        }
        if (!in_array($status, ['', 'paid', 'unpaid'], true)) {
            $status = '';
        }

        $payrolls = $this->payrollModel->getAll($month, $year, $keyword, $status);

        $filename = sprintf('bang-luong-thang-%02d-%d.csv', $month, $year);

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $out = fopen('php://output', 'w');
        fwrite($out, "\xEF\xBB\xBF");

        fputcsv($out, [
            'Mã NV', 'Họ và tên', 'Mã hợp đồng', 'Tháng', 'Năm',
            'Lương cơ bản', 'Giờ OT', 'Tiền OT', 'Phụ cấp', 'Thưởng',
            'BHXH (10.5%)', 'Thuế TNCN', 'Khấu trừ khác', 'Thực nhận',
            'Trạng thái', 'Ngày thanh toán', 'Ghi chú'
        ]);

        foreach ($payrolls as $row) {
            fputcsv($out, [
                $row->employee_code,
                $row->full_name,
                $row->contract_code,
                $row->payroll_month,
                $row->payroll_year,
                $row->base_salary,
                $row->overtime_hours ?? 0,
                $row->overtime_pay ?? 0,
                $row->allowance,
                $row->bonus,
                $row->social_insurance ?? 0,
                $row->personal_income_tax ?? 0,
                $row->deduction,
                $row->total_salary,
                $row->payment_status === 'paid' ? 'Đã thanh toán' : 'Chưa thanh toán',
                $row->payment_date ?? '',
                $row->note ?? ''
            ]);
        }

        fclose($out);
        exit;
    }

    // Cổng tự phục vụ: xem phiếu lương cá nhân
    public function myPayrolls()
    {
        $employeeId = (int)($_SESSION['employee_id'] ?? 0);
        if ($employeeId <= 0) {
            die('Tài khoản chưa được liên kết với hồ sơ nhân viên.');
        }

        $payrolls = $this->payrollModel->getByEmployee($employeeId);

        $this->view('payrolls/my-payrolls', [
            'payrolls' => $payrolls
        ]);
    }

    // Xem và in phiếu lương chi tiết
    public function payslip()
    {
        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) {
            http_response_code(404);
            die('Không tìm thấy phiếu lương.');
        }

        $payroll = $this->payrollModel->getById($id);
        if (!$payroll) {
            http_response_code(404);
            die('Không tìm thấy phiếu lương.');
        }

        $role = $_SESSION['user_role'] ?? '';
        $isAdminOrHr = in_array($role, ['admin', 'hr'], true);
        $myEmpId = (int)($_SESSION['employee_id'] ?? 0);

        if (!$isAdminOrHr && (int)$payroll->employee_id !== $myEmpId) {
            http_response_code(403);
            die('Bạn không có quyền xem phiếu lương này.');
        }

        $this->view('payrolls/payslip', [
            'payroll' => $payroll,
            'isAdminOrHr' => $isAdminOrHr,
        ]);
    }
}

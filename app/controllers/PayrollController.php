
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

    if ($month < 2 || $month > 12 || $year < 2020 || $year > 2100) {
        die('Tháng hoặc năm không hợp lệ.');
    }

    try {
        $totalCreated = 0;
        $monthlyResults = [];

        // Tạo bảng lương từ tháng 2 đến tháng được chọn
        for ($m = 2; $m <= $month; $m++) {
            $created = $this->payrollModel->createBulk($m, $year);

            $totalCreated += $created;
            $monthlyResults[] = "Tháng {$m}: {$created} bảng lương";
        }

        $_SESSION['success_message'] =
            "Đã tạo {$totalCreated} bảng lương từ tháng 2 đến tháng {$month}/{$year}. "
            . implode(' | ', $monthlyResults);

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

        $allowance = (float)($_POST['allowance'] ?? 0);
        $bonus = (float)($_POST['bonus'] ?? 0);
        $deduction = (float)($_POST['deduction'] ?? 0);
        $note = trim($_POST['note'] ?? '');

        if (
            $employeeId <= 0 ||
            $month < 1 || $month > 12 ||
            $year < 2020 || $year > 2100 ||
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

        $contract = $this->payrollModel->getActiveContract($employeeId);

        if (!$contract || $contract->salary <= 0) {
            die('Nhân viên chưa có hợp đồng hiệu lực hoặc chưa có mức lương hợp lệ.');
        }

        try {
            $this->payrollModel->create([
                'employee_id' => $employeeId,
                'contract_id' => $contract->id,
                'payroll_month' => $month,
                'payroll_year' => $year,
                'base_salary' => $contract->salary,
                'allowance' => $allowance,
                'bonus' => $bonus,
                'deduction' => $deduction,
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

    $allowance = (float)($_POST['allowance'] ?? -1);
    $bonus = (float)($_POST['bonus'] ?? -1);
    $deduction = (float)($_POST['deduction'] ?? -1);
    $note = trim($_POST['note'] ?? '');

    if (
        $id <= 0 ||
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

    $this->payrollModel->update($id, [
    'base_salary' => $payroll->base_salary,
    'allowance' => $allowance,
    'bonus' => $bonus,
    'deduction' => $deduction,
    'note' => $note
]);

    $_SESSION['success_message'] = 'Cập nhật bảng lương thành công.';

    header('Location: ' . BASE_URL . '/?page=payrolls');
    exit;
}

    // Đánh dấu thanh toán
    public function payment()
    {
        $this->checkPermission();

        $id = (int)($_GET['id'] ?? 0);
        $status = $_GET['status'] ?? '';

        if ($id <= 0 || !in_array($status, ['paid', 'unpaid'], true)) {
            die('Thông tin thanh toán không hợp lệ.');
        }

        $this->payrollModel->updatePaymentStatus($id, $status);

        header('Location: ' . BASE_URL . '/?page=payrolls');
        exit;
    }
}

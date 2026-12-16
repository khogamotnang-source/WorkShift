
<?php

class ContractController extends Controller
{
    private $contractModel;
    private $employeeModel;

    public function __construct()
    {
        $this->contractModel = $this->model('Contract');
        $this->employeeModel = $this->model('Employee');
    }

    // Kiểm tra quyền quản lý hợp đồng
    private function checkPermission()
    {
        $role = $_SESSION['user_role'] ?? '';

        if (!in_array($role, ['admin', 'hr'])) {
            http_response_code(403);
            die('Bạn không có quyền thực hiện chức năng này.');
        }
    }

    // Danh sách hợp đồng và thống kê
public function index()
{
    $this->checkPermission();

    // Tự động cập nhật hợp đồng hết hạn
    $this->contractModel->updateExpiredContracts();

    $keyword = trim($_GET['keyword'] ?? '');

    $contracts = $this->contractModel->getAll($keyword);
    $statistics = $this->contractModel->getStatistics();
    $expiringContracts = $this->contractModel->getExpiringContracts();

    $this->view('contracts/index', [
        'contracts' => $contracts,
        'keyword' => $keyword,
        'statistics' => $statistics,
        'expiringContracts' => $expiringContracts
    ]);
}

    // Hiển thị form thêm hợp đồng
    public function create()
    {
        $this->checkPermission();

        $employees = $this->employeeModel->getAll();

        $this->view('contracts/create', [
            'employees' => $employees
        ]);
    }

    // Chuẩn hóa và kiểm tra dữ liệu hợp đồng dùng chung cho thêm và sửa
    private function validateContractInput($post, $employeeId, $excludeId = null)
    {
        $data = [
            'employee_id' => $employeeId,
            'contract_code' => trim($post['contract_code'] ?? ''),
            'contract_type' => trim($post['contract_type'] ?? ''),
            'start_date' => trim($post['start_date'] ?? ''),
            'end_date' => trim($post['end_date'] ?? ''),
            'salary' => $post['salary'] ?? 0,
            'status' => $post['status'] ?? 'active',
            'description' => trim($post['description'] ?? '')
        ];

        if (
            $data['employee_id'] <= 0 ||
            $data['contract_code'] === '' ||
            $data['contract_type'] === '' ||
            $data['start_date'] === ''
        ) {
            die('Vui lòng nhập đầy đủ thông tin bắt buộc.');
        }

        if (
            !in_array($data['status'], ['active', 'expired', 'terminated'], true) ||
            !is_numeric($data['salary']) ||
            (float)$data['salary'] <= 0
        ) {
            die('Thông tin trạng thái hoặc mức lương không hợp lệ (lương cơ bản phải lớn hơn 0).');
        }

        if (
            $data['end_date'] !== '' &&
            $data['end_date'] < $data['start_date']
        ) {
            die('Ngày kết thúc phải lớn hơn hoặc bằng ngày bắt đầu.');
        }

        $employee = $this->employeeModel->getById($data['employee_id']);

        if (!$employee) {
            die('Không tìm thấy nhân viên.');
        }

        if ($excludeId === null && ($employee['employment_status'] ?? '') === 'resigned') {
            die('Nhân viên đã nghỉ việc, không thể tạo hợp đồng mới.');
        }

        if (
            $data['status'] === 'active' &&
            $this->contractModel->hasOverlappingActiveContract(
                $data['employee_id'],
                $data['start_date'],
                $data['end_date'],
                $excludeId
            )
        ) {
            die('Nhân viên này đã có hợp đồng đang hiệu lực trùng khoảng thời gian.');
        }

        return $data;
    }

    // Lưu hợp đồng mới
    public function store()
    {
        $this->checkPermission();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/?page=contracts');
            return;
        }

        $employeeId = (int)($_POST['employee_id'] ?? 0);
        $data = $this->validateContractInput($_POST, $employeeId, null);

        try {
            $this->contractModel->create($data);

            $this->redirect('/?page=contracts');
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                die('Mã hợp đồng đã tồn tại trong hệ thống.');
            }
            die('Không thể thêm hợp đồng: ' . htmlspecialchars($e->getMessage()));
        }
    }

    // Hiển thị form chỉnh sửa
    public function edit()
    {
        $this->checkPermission();

        $id = (int)($_GET['id'] ?? 0);

        $contract = $this->contractModel->getById($id);

        if (!$contract) {
            die('Không tìm thấy hợp đồng.');
        }

        if ($contract['status'] === 'terminated') {
            die('Không thể chỉnh sửa hợp đồng đã chấm dứt.');
        }

        $employees = $this->employeeModel->getAll();

        $this->view('contracts/edit', [
            'contract' => $contract,
            'employees' => $employees
        ]);
    }

    // Cập nhật hợp đồng
    public function update()
    {
        $this->checkPermission();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/?page=contracts');
            return;
        }

        $id = (int)($_POST['id'] ?? 0);

        $contract = $this->contractModel->getById($id);

        if (!$contract) {
            die('Không tìm thấy hợp đồng.');
        }

        if ($contract['status'] === 'terminated') {
            die('Không thể chỉnh sửa hợp đồng đã chấm dứt.');
        }

        // Giữ nguyên nhân viên sở hữu hợp đồng khi cập nhật
        $data = $this->validateContractInput($_POST, (int)$contract['employee_id'], $id);

        try {
            $this->contractModel->update($id, $data);

            $this->redirect('/?page=contracts');
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                die('Mã hợp đồng đã tồn tại trong hệ thống.');
            }
            die('Không thể cập nhật hợp đồng: ' . htmlspecialchars($e->getMessage()));
        }
    }

    // Hiển thị form gia hạn hợp đồng
public function renew()
{
    $this->checkPermission();

    $id = (int)($_GET['id'] ?? 0);

    if ($id <= 0) {
        $this->redirect('/?page=contracts');
        return;
    }

    $contract = $this->contractModel->getById($id);

    if (!$contract) {
        die('Không tìm thấy hợp đồng.');
    }

    if ($contract['status'] === 'terminated') {
        die('Không thể gia hạn hợp đồng đã chấm dứt.');
    }

    $this->view('contracts/renew', [
        'contract' => $contract
    ]);
}


// Xử lý gia hạn hợp đồng
public function processRenew()
{
    $this->checkPermission();

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        $this->redirect('/?page=contracts');
        return;
    }

    $id = (int)($_POST['id'] ?? 0);

    $data = [
        'contract_code' => trim($_POST['contract_code'] ?? ''),
        'contract_type' => trim($_POST['contract_type'] ?? ''),
        'start_date' => $_POST['start_date'] ?? '',
        'end_date' => $_POST['end_date'] ?? '',
        'salary' => $_POST['salary'] ?? '',
        'note' => trim($_POST['note'] ?? '')
    ];

    try {
        if ($id <= 0) {
            throw new Exception('Mã hợp đồng không hợp lệ.');
        }

        $this->contractModel->renew(
            $id,
            $data,
            $_SESSION['user_id'] ?? null
        );

        $_SESSION['success'] = 'Gia hạn hợp đồng thành công.';

        $this->redirect('/?page=contracts');
        return;

    } catch (Exception $e) {
        $_SESSION['error'] = $e->getMessage();

        $this->redirect('/?page=contracts&action=renew&id=' . $id);
        return;
    }
}

// Hiển thị lịch sử gia hạn hợp đồng
public function history()
{
    $this->checkPermission();

    $id = (int)($_GET['id'] ?? 0);

    if ($id <= 0) {
        $this->redirect('/?page=contracts');
        return;
    }

    $contract = $this->contractModel->getById($id);

    if (!$contract) {
        die('Không tìm thấy hợp đồng.');
    }

    $history = $this->contractModel->getRenewalHistory($id);

    $this->view('contracts/history', [
        'contract' => $contract,
        'history' => $history
    ]);
}


    // Hiển thị và xử lý ký hợp đồng hàng loạt

    // Ký hợp đồng hàng loạt
    public function bulkCreate()
    {
        $this->checkPermission();

        // Mở trang biểu mẫu
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $employees = $this->contractModel->getEmployeesWithoutContract();

            $this->view('contracts/bulk-create', [
                'employees' => $employees
            ]);

            return;
        }

        // Nhận dữ liệu từ biểu mẫu
        $type = trim($_POST['contract_type'] ?? '');
        $startDate = $_POST['start_date'] ?? '';
        $endDate = $_POST['end_date'] ?? null;
        $salary = (float)($_POST['salary'] ?? 0);
        $description = trim($_POST['description'] ?? '');

$allowedTypes = [
    'Thử việc',
    'Có thời hạn',
    'Không thời hạn',
    'Thời vụ'
];
        if (
            !in_array($type, $allowedTypes, true) ||
            $startDate === '' ||
            $salary <= 0 ||
            ($endDate !== null && $endDate !== '' && $endDate < $startDate)
        ) {
            die('Thông tin hợp đồng không hợp lệ.');
        }

        $employees = $this->contractModel->getEmployeesWithoutContract();

        if (empty($employees)) {
            die('Không có nhân viên nào chưa có hợp đồng.');
        }

        $created = 0;

        try {
            foreach ($employees as $employee) {
                $contractCode = 'HD' . date('YmdHis') . $employee->id;

                $this->contractModel->create([
                    'employee_id' => $employee->id,
                    'contract_code' => $contractCode,
                    'contract_type' => $type,
                    'start_date' => $startDate,
                    'end_date' => $endDate ?: null,
                    'salary' => $salary,
                    'description' => $description
                ]);

                $created++;
            }

            $_SESSION['success_message'] =
                "Đã tạo thành công {$created} hợp đồng.";

            header('Location: ' . BASE_URL . '/?page=contracts');
            exit;

        } catch (PDOException $e) {
            die('Không thể tạo hợp đồng hàng loạt: ' . $e->getMessage());
        }
    }
}

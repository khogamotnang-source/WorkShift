
<?php

class LeaveController extends Controller
{
    private $leaveModel;

    public function __construct()
    {
        $this->leaveModel = $this->model('LeaveRequest');
    }

    // Kiểm tra quyền Admin, HR
    private function checkPermission()
    {
        $role = $_SESSION['user_role'] ?? '';

        if (!in_array($role, ['admin', 'hr'])) {
            die('Bạn không có quyền thực hiện chức năng này.');
        }
    }

    // Danh sách đơn nghỉ phép
    public function index()
    {
        $this->checkPermission();

        $keyword = trim($_GET['keyword'] ?? '');
        $status = $_GET['status'] ?? '';

        $allowedStatuses = ['pending', 'approved', 'rejected'];

        if (!in_array($status, $allowedStatuses)) {
            $status = '';
        }

        $leaveRequests = $this->leaveModel->getAll(
            $keyword,
            $status
        );

        $this->view('leaves/index', [
            'leaveRequests' => $leaveRequests,
            'keyword' => $keyword,
            'status' => $status
        ]);
    }

    // Duyệt hoặc từ chối đơn
    public function updateStatus()
    {
        $this->checkPermission();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/?page=leaves');
            return;
        }

        $id = (int)($_POST['id'] ?? 0);
        $status = $_POST['status'] ?? '';

        if ($id <= 0 || !in_array($status, ['approved', 'rejected'])) {
            $_SESSION['error'] = 'Thông tin xử lý đơn không hợp lệ.';
            $this->redirect('/?page=leaves');
            return;
        }

        $request = $this->leaveModel->getById($id);

        if (!$request || $request['status'] !== 'pending') {
            $_SESSION['error'] = 'Đơn nghỉ phép không tồn tại hoặc đã được xử lý.';
            $this->redirect('/?page=leaves');
            return;
        }

        $result = $this->leaveModel->updateStatus(
            $id,
            $status,
            $_SESSION['user_id']
        );

        $_SESSION[$result ? 'success' : 'error'] = $result
            ? 'Đã cập nhật đơn nghỉ phép thành công.'
            : 'Không thể cập nhật đơn nghỉ phép.';

        $this->redirect('/?page=leaves');
    }


    // Hiển thị form gửi đơn nghỉ phép

public function create()
{
    $role = $_SESSION['user_role'] ?? '';

    if (!in_array($role, ['admin', 'hr', 'employee'])) {
        die('Bạn không có quyền gửi đơn nghỉ phép.');
    }

    if (empty($_SESSION['employee_id'])) {
        die('Tài khoản chưa được liên kết với hồ sơ nhân viên.');
    }

    $this->view('leaves/create');
}


    // Xử lý gửi đơn nghỉ phép

public function store()
{
    $role = $_SESSION['user_role'] ?? '';

    if (!in_array($role, ['employee','admin', 'hr'])) {
        die('Bạn không có quyền gửi đơn nghỉ phép.');
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        $this->redirect('/?page=leaves&action=create');
        return;
    }

    $employeeId = (int)($_SESSION['employee_id'] ?? 0);

    $startDate = $_POST['start_date'] ?? '';
    $endDate = $_POST['end_date'] ?? '';
    $reason = trim($_POST['reason'] ?? '');

    if ($employeeId <= 0) {
        die('Tài khoản chưa được liên kết với hồ sơ nhân viên.');
    }

    if (
        empty($startDate) ||
        empty($endDate) ||
        empty($reason) ||
        $endDate < $startDate
    ) {
        $_SESSION['error'] = 'Vui lòng nhập đầy đủ thông tin và kiểm tra ngày nghỉ.';
        $this->redirect('/?page=leaves&action=create');
        return;
    }

    $result = $this->leaveModel->create([
        'employee_id' => $employeeId,
        'start_date' => $startDate,
        'end_date' => $endDate,
        'reason' => $reason
    ]);

    if ($result) {
        $_SESSION['success'] = 'Gửi đơn nghỉ phép thành công. Vui lòng chờ duyệt.';
        $this->redirect('/?page=dashboard');
        return;
    }

    $_SESSION['error'] = 'Không thể gửi đơn nghỉ phép.';
    $this->redirect('/?page=leaves&action=create');
}


}

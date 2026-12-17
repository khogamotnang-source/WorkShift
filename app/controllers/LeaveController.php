
<?php

class LeaveController extends Controller
{
    private $leaveModel;

    public function __construct()
    {
        $this->leaveModel = $this->model('LeaveRequest');
    }

    // Kiểm tra quyền Admin, HR hoặc Manager
    private function checkPermission()
    {
        $role = $_SESSION['user_role'] ?? '';

        if (!in_array($role, ['admin', 'hr', 'manager'], true)) {
            http_response_code(403);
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

        $managedDeptId = $this->getManagedDepartmentId();

        $leaveRequests = $this->leaveModel->getAll(
            $keyword,
            $status,
            $managedDeptId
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

        $managedDeptId = $this->getManagedDepartmentId();
        if ($managedDeptId !== null) {
            if ((int)($request['department_id'] ?? 0) !== $managedDeptId) {
                $_SESSION['error'] = 'Bạn chỉ được duyệt đơn nghỉ phép của nhân viên trong phòng ban mình.';
                $this->redirect('/?page=leaves');
                return;
            }

            if ((int)$request['employee_id'] === (int)($_SESSION['employee_id'] ?? 0)) {
                $_SESSION['error'] = 'Bạn không thể tự duyệt đơn nghỉ phép của chính mình.';
                $this->redirect('/?page=leaves');
                return;
            }
        }

        $result = $this->leaveModel->updateStatus(
            $id,
            $status,
            $_SESSION['user_id']
        );

        if ($result) {
            $statusText = $status === 'approved' ? 'Duyệt' : 'Từ chối';
            $this->logActivity($statusText . ' đơn nghỉ phép', $statusText . ' đơn #' . $id . ' (' . ($request['employee_name'] ?? '') . ').');
            $this->notifyEmployee(
                (int)$request['employee_id'],
                'Đơn nghỉ phép đã được ' . ($status === 'approved' ? 'duyệt' : 'từ chối'),
                'Đơn nghỉ phép từ ' . date('d/m/Y', strtotime($request['start_date'])) . ' đến ' . date('d/m/Y', strtotime($request['end_date'])) . ' đã được ' . ($status === 'approved' ? 'phê duyệt.' : 'từ chối.'),
                '/?page=leaves&action=myLeaves'
            );
        }

        $_SESSION[$result ? 'success' : 'error'] = $result
            ? 'Đã cập nhật đơn nghỉ phép thành công.'
            : 'Không thể cập nhật đơn nghỉ phép.';

        $this->redirect('/?page=leaves');
    }


    // Hiển thị form gửi đơn nghỉ phép

public function create()
{
    $role = $_SESSION['user_role'] ?? '';

    if (!in_array($role, ['hr', 'manager', 'employee'])) {
        die('Bạn không có quyền gửi đơn nghỉ phép.');
    }

    if (empty($_SESSION['employee_id'])) {
        die('Tài khoản chưa được liên kết với hồ sơ nhân viên.');
    }

    $employeeId = (int)$_SESSION['employee_id'];
    $annualQuota = LeaveRequest::ANNUAL_LEAVE_QUOTA;
    $usedDays = $this->leaveModel->getUsedLeaveDays($employeeId, (int)date('Y'));
    $remainingDays = max(0, $annualQuota - $usedDays);

    $this->view('leaves/create', [
        'annualQuota' => $annualQuota,
        'usedDays' => $usedDays,
        'remainingDays' => $remainingDays
    ]);
}


    // Xử lý gửi đơn nghỉ phép

public function store()
{
    $role = $_SESSION['user_role'] ?? '';

    if (!in_array($role, ['employee', 'manager', 'hr'])) {
        die('Bạn không có quyền gửi đơn nghỉ phép.');
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        $this->redirect('/?page=leaves&action=create');
        return;
    }

    $employeeId = (int)($_SESSION['employee_id'] ?? 0);

    $startDate = trim($_POST['start_date'] ?? '');
    $endDate = trim($_POST['end_date'] ?? '');
    $reason = trim($_POST['reason'] ?? '');

    if ($employeeId <= 0) {
        die('Tài khoản chưa được liên kết với hồ sơ nhân viên.');
    }

    $startObj = DateTime::createFromFormat('Y-m-d', $startDate);
    $endObj = DateTime::createFromFormat('Y-m-d', $endDate);

    if (
        !$startObj || $startObj->format('Y-m-d') !== $startDate ||
        !$endObj || $endObj->format('Y-m-d') !== $endDate ||
        empty($reason) ||
        $endDate < $startDate
    ) {
        $_SESSION['error'] = 'Vui lòng nhập đầy đủ lý do và ngày nghỉ hợp lệ (ngày kết thúc >= ngày bắt đầu).';
        $this->redirect('/?page=leaves&action=create');
        return;
    }

    if ($this->leaveModel->hasOverlappingRequest($employeeId, $startDate, $endDate)) {
        $_SESSION['error'] = 'Khoảng thời gian này bị trùng với đơn nghỉ phép đã gửi hoặc đã duyệt trước đó.';
        $this->redirect('/?page=leaves&action=create');
        return;
    }

    $requestedDays = LeaveRequest::calculateLeaveDays($startDate, $endDate);
    $year = (int)$startObj->format('Y');
    $usedDays = $this->leaveModel->getUsedLeaveDays($employeeId, $year);
    $remainingDays = max(0, LeaveRequest::ANNUAL_LEAVE_QUOTA - $usedDays);

    if ($requestedDays > $remainingDays) {
        $_SESSION['error'] = "Số ngày xin nghỉ ({$requestedDays} ngày) vượt quá số ngày phép còn lại năm {$year} ({$remainingDays} ngày).";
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
        $emp = $this->model('Employee')->getById($employeeId);
        $this->notifyApprovers(
            'Đơn nghỉ phép mới cần duyệt',
            ($emp['full_name'] ?? 'Nhân viên') . ' vừa gửi đơn nghỉ phép từ ' . date('d/m/Y', strtotime($startDate)) . ' đến ' . date('d/m/Y', strtotime($endDate)) . '.',
            '/?page=leaves',
            $emp['department_id'] ?? null
        );
        $_SESSION['success'] = 'Gửi đơn nghỉ phép thành công. Vui lòng chờ duyệt.';
        $this->redirect('/?page=leaves&action=myLeaves');
        return;
    }

    $_SESSION['error'] = 'Không thể gửi đơn nghỉ phép.';
    $this->redirect('/?page=leaves&action=create');
}

    // Danh sách đơn nghỉ phép của chính nhân viên đang đăng nhập
    public function myLeaves()
    {
        $role = $_SESSION['user_role'] ?? '';

        if (!in_array($role, ['hr', 'manager', 'employee'])) {
            die('Bạn không có quyền truy cập chức năng này.');
        }

        $employeeId = (int)($_SESSION['employee_id'] ?? 0);

        if ($employeeId <= 0) {
            die('Tài khoản chưa được liên kết với hồ sơ nhân viên.');
        }

        $leaveRequests = $this->leaveModel->getByEmployee($employeeId);
        $annualQuota = LeaveRequest::ANNUAL_LEAVE_QUOTA;
        $usedDays = $this->leaveModel->getUsedLeaveDays($employeeId, (int)date('Y'));
        $remainingDays = max(0, $annualQuota - $usedDays);

        $this->view('leaves/my-leaves', [
            'leaveRequests' => $leaveRequests,
            'annualQuota' => $annualQuota,
            'usedDays' => $usedDays,
            'remainingDays' => $remainingDays
        ]);
    }

    // Nhân viên tự hủy đơn đang chờ duyệt
    public function cancel()
    {
        $role = $_SESSION['user_role'] ?? '';

        if (!in_array($role, ['hr', 'manager', 'employee'])) {
            die('Bạn không có quyền thực hiện chức năng này.');
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/?page=leaves&action=myLeaves');
            return;
        }

        $id = (int)($_POST['id'] ?? 0);
        $employeeId = (int)($_SESSION['employee_id'] ?? 0);

        if ($id <= 0 || $employeeId <= 0) {
            $_SESSION['error'] = 'Thông tin đơn nghỉ phép không hợp lệ.';
            $this->redirect('/?page=leaves&action=myLeaves');
            return;
        }

        $cancelled = $this->leaveModel->cancel($id, $employeeId);

        $_SESSION[$cancelled ? 'success' : 'error'] = $cancelled
            ? 'Đã hủy đơn nghỉ phép.'
            : 'Không thể hủy đơn (đơn không tồn tại hoặc đã được xử lý).';

        $this->redirect('/?page=leaves&action=myLeaves');
    }


}

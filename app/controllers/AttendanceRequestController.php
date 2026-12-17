<?php

class AttendanceRequestController extends Controller
{
    private $requestModel;

    public function __construct()
    {
        $this->requestModel = $this->model('AttendanceRequest');
    }

    public function index()
    {
        $managedDeptId = $this->getManagedDepartmentId();
        $status = trim($_GET['status'] ?? '');
        $type = trim($_GET['type'] ?? '');

        $requests = $this->requestModel->getAll($managedDeptId, $status, $type);

        $this->view('attendance-requests/index', [
            'requests' => $requests,
            'statusFilter' => $status,
            'typeFilter' => $type,
        ]);
    }

    public function updateStatus()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Phương thức không được hỗ trợ.');
        }

        $id = (int)($_POST['id'] ?? 0);
        $status = trim($_POST['status'] ?? '');

        if ($id <= 0 || !in_array($status, ['approved', 'rejected'], true)) {
            $_SESSION['error'] = 'Yêu cầu xử lý không hợp lệ.';
            $this->redirect('/?page=attendance-requests');
            return;
        }

        $request = $this->requestModel->getById($id);
        if (!$request) {
            $_SESSION['error'] = 'Không tìm thấy đơn giải trình / OT.';
            $this->redirect('/?page=attendance-requests');
            return;
        }

        $managedDeptId = $this->getManagedDepartmentId();
        if ($managedDeptId !== null) {
            if ((int)($request['department_id'] ?? 0) !== $managedDeptId) {
                $_SESSION['error'] = 'Bạn chỉ được duyệt đơn của nhân viên trong phòng ban mình.';
                $this->redirect('/?page=attendance-requests');
                return;
            }
            if ((int)$request['employee_id'] === (int)($_SESSION['employee_id'] ?? 0)) {
                $_SESSION['error'] = 'Bạn không thể tự duyệt đơn của chính mình.';
                $this->redirect('/?page=attendance-requests');
                return;
            }
        }

        $ok = $this->requestModel->updateStatus($id, $status, $_SESSION['user_id']);
        if ($ok) {
            $typeLabel = $request['request_type'] === 'overtime' ? 'đăng ký tăng ca (OT)' : 'giải trình chấm công';
            $actionLabel = $status === 'approved' ? 'Duyệt' : 'Từ chối';
            $this->logActivity(
                $actionLabel . ' ' . $typeLabel,
                $actionLabel . ' đơn #' . $id . ' (' . ($request['employee_name'] ?? '') . ', ngày ' . date('d/m/Y', strtotime($request['work_date'])) . ').'
            );
            $this->notifyEmployee(
                (int)$request['employee_id'],
                'Đơn ' . $typeLabel . ' đã được ' . ($status === 'approved' ? 'duyệt' : 'từ chối'),
                'Đơn ngày ' . date('d/m/Y', strtotime($request['work_date'])) . ' của bạn đã được ' . ($status === 'approved' ? 'phê duyệt.' : 'từ chối.'),
                '/?page=attendance-requests&action=myRequests'
            );
        }

        $_SESSION[$ok ? 'success' : 'error'] = $ok
            ? 'Đã cập nhật trạng thái đơn thành công.'
            : 'Không thể cập nhật trạng thái đơn.';

        $this->redirect('/?page=attendance-requests');
    }

    public function myRequests()
    {
        $employeeId = (int)($_SESSION['employee_id'] ?? 0);
        if ($employeeId <= 0) {
            $_SESSION['error'] = 'Tài khoản của bạn chưa được liên kết với hồ sơ nhân viên.';
            $this->redirect('/?page=dashboard');
            return;
        }

        $requests = $this->requestModel->getByEmployee($employeeId);

        $this->view('attendance-requests/my-requests', [
            'requests' => $requests,
        ]);
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Phương thức không được hỗ trợ.');
        }

        $employeeId = (int)($_SESSION['employee_id'] ?? 0);
        if ($employeeId <= 0) {
            $_SESSION['error'] = 'Tài khoản chưa liên kết nhân viên.';
            $this->redirect('/?page=attendance-requests&action=myRequests');
            return;
        }

        $requestType = trim($_POST['request_type'] ?? 'correction');
        $workDate = trim($_POST['work_date'] ?? '');
        $checkIn = trim($_POST['check_in'] ?? '');
        $checkOut = trim($_POST['check_out'] ?? '');
        $overtimeHours = (float)($_POST['overtime_hours'] ?? 0);
        $reason = trim($_POST['reason'] ?? '');

        $dateObj = DateTime::createFromFormat('Y-m-d', $workDate);
        if (
            !in_array($requestType, ['correction', 'overtime'], true) ||
            !$dateObj || $dateObj->format('Y-m-d') !== $workDate ||
            $reason === ''
        ) {
            $_SESSION['error'] = 'Vui lòng nhập đầy đủ loại đơn, ngày làm việc và lý do.';
            $this->redirect('/?page=attendance-requests&action=myRequests');
            return;
        }

        if ($requestType === 'correction') {
            if ($checkIn === '' || $checkOut === '' || $checkOut <= $checkIn) {
                $_SESSION['error'] = 'Giải trình chấm công cần giờ vào và giờ ra hợp lệ (giờ ra > giờ vào).';
                $this->redirect('/?page=attendance-requests&action=myRequests');
                return;
            }
            $overtimeHours = 0;
        } else {
            if ($overtimeHours <= 0 || $overtimeHours > 12) {
                $_SESSION['error'] = 'Số giờ tăng ca (OT) phải từ 0.5 đến 12 giờ.';
                $this->redirect('/?page=attendance-requests&action=myRequests');
                return;
            }
            $checkIn = '';
            $checkOut = '';
        }

        $ok = $this->requestModel->create([
            'employee_id' => $employeeId,
            'request_type' => $requestType,
            'work_date' => $workDate,
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'overtime_hours' => $overtimeHours,
            'reason' => $reason,
        ]);

        if ($ok) {
            $emp = $this->model('Employee')->getById($employeeId);
            $typeLabel = $requestType === 'overtime' ? 'đăng ký OT' : 'giải trình chấm công';
            $this->notifyApprovers(
                'Đơn ' . $typeLabel . ' mới',
                ($emp['full_name'] ?? 'Nhân viên') . ' vừa gửi đơn ' . $typeLabel . ' ngày ' . date('d/m/Y', strtotime($workDate)) . '.',
                '/?page=attendance-requests',
                $emp['department_id'] ?? null
            );
            $_SESSION['success'] = 'Đã gửi đơn thành công. Vui lòng chờ quản lý/HR duyệt.';
        } else {
            $_SESSION['error'] = 'Không thể gửi đơn. Vui lòng thử lại.';
        }

        $this->redirect('/?page=attendance-requests&action=myRequests');
    }

    public function cancel()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Phương thức không được hỗ trợ.');
        }

        $id = (int)($_POST['id'] ?? 0);
        $employeeId = (int)($_SESSION['employee_id'] ?? 0);

        $ok = ($id > 0 && $employeeId > 0) ? $this->requestModel->cancel($id, $employeeId) : false;
        $_SESSION[$ok ? 'success' : 'error'] = $ok ? 'Đã hủy đơn.' : 'Không thể hủy đơn này.';

        $this->redirect('/?page=attendance-requests&action=myRequests');
    }
}

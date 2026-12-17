
<?php

class DashboardController extends Controller
{
    public function index()
    {
        $db = Database::connect();
        $role = $_SESSION['user_role'] ?? '';
        $isAdminOrHr = in_array($role, ['admin', 'hr'], true);
        $employeeId = (int)($_SESSION['employee_id'] ?? 0);

        // 1. Tổng nhân viên đang làm việc
        $totalEmployees = $db->query("
            SELECT COUNT(*)
            FROM employees
            WHERE employment_status = 'working'
        ")->fetchColumn();

        // 2. Tổng phòng ban
        $totalDepartments = $db->query("
            SELECT COUNT(*)
            FROM departments
        ")->fetchColumn();

        // 3. Tổng tài khoản (chỉ Admin/HR)
        $totalUsers = $isAdminOrHr
            ? $db->query("SELECT COUNT(*) FROM users")->fetchColumn()
            : 0;

        // 4. Tổng lượt chấm công hôm nay
        $totalAttendance = $db->query("
            SELECT COUNT(*)
            FROM attendances
            WHERE attendance_date = CURDATE()
        ")->fetchColumn();

        // 5. Thống kê chấm công hôm nay
        $attendanceStats = $db->query("
            SELECT
                COUNT(*) AS total,
                SUM(status = 'present') AS present,
                SUM(status = 'late') AS late,
                SUM(status = 'absent') AS absent
            FROM attendances
            WHERE attendance_date = CURDATE()
        ")->fetch(PDO::FETCH_ASSOC);

        // 6. Số đơn nghỉ phép đang chờ duyệt (toàn công ty với Admin/HR, phòng ban với Manager, cá nhân với nhân viên)
        $pendingLeaves = 0;
        $managedDeptId = $this->getManagedDepartmentId();

        if ($isAdminOrHr) {
            $pendingLeaves = $db->query("
                SELECT COUNT(*)
                FROM leave_requests
                WHERE status = 'pending'
            ")->fetchColumn();
        } elseif ($managedDeptId !== null) {
            $stmt = $db->prepare("
                SELECT COUNT(*)
                FROM leave_requests lr
                INNER JOIN employees e ON e.id = lr.employee_id
                WHERE lr.status = 'pending'
                  AND e.department_id = :dept_id
            ");
            $stmt->execute(['dept_id' => $managedDeptId]);
            $pendingLeaves = $stmt->fetchColumn();
        } elseif ($employeeId > 0) {
            $stmt = $db->prepare("
                SELECT COUNT(*)
                FROM leave_requests
                WHERE employee_id = :employee_id
                  AND status = 'pending'
            ");
            $stmt->execute(['employee_id' => $employeeId]);
            $pendingLeaves = $stmt->fetchColumn();
        }

        // 7. Thống kê tiền lương tháng hiện tại (chỉ Admin/HR)
        $month = (int)date('n');
        $year = (int)date('Y');

        $payrollStats = [
            'total_salary' => 0,
            'paid_salary' => 0,
            'unpaid_salary' => 0
        ];

        if ($isAdminOrHr) {
            $stmt = $db->prepare("
                SELECT
                    COALESCE(SUM(total_salary), 0) AS total_salary,
                    COALESCE(SUM(
                        CASE WHEN payment_status = 'paid'
                        THEN total_salary ELSE 0 END
                    ), 0) AS paid_salary,
                    COALESCE(SUM(
                        CASE WHEN payment_status = 'unpaid'
                        THEN total_salary ELSE 0 END
                    ), 0) AS unpaid_salary
                FROM payrolls
                WHERE payroll_month = :month
                AND payroll_year = :year
            ");

            $stmt->execute([
                'month' => $month,
                'year' => $year
            ]);

            $payrollStats = $stmt->fetch(PDO::FETCH_ASSOC);
        }

        // 8. Nhân viên theo phòng ban
        $departmentStats = $db->query("
            SELECT
                d.department_name,
                COUNT(e.id) AS total_employees
            FROM departments d
            LEFT JOIN employees e
                ON e.department_id = d.id
                AND e.employment_status = 'working'
            GROUP BY d.id, d.department_name
            ORDER BY total_employees DESC
        ")->fetchAll(PDO::FETCH_ASSOC);

        // 9. Tự động cập nhật hợp đồng hết hạn; chỉ truyền thống kê hợp đồng cho Admin/HR
        $contractModel = $this->model('Contract');
        $contractModel->updateExpiredContracts();
        $contractStats = $isAdminOrHr ? $contractModel->getStatistics() : [];

        // 10. Số công trong tháng của cá nhân (dành cho nhân viên thường)
        $myAttendanceDays = 0;
        if (!$isAdminOrHr && $employeeId > 0) {
            $stmt = $db->prepare("
                SELECT COUNT(*)
                FROM attendances
                WHERE employee_id = :employee_id
                  AND MONTH(attendance_date) = :month
                  AND YEAR(attendance_date) = :year
                  AND status IN ('present', 'late', 'half_day')
            ");
            $stmt->execute([
                'employee_id' => $employeeId,
                'month' => $month,
                'year' => $year
            ]);
            $myAttendanceDays = (int)$stmt->fetchColumn();
        }

        // 11. Đơn giải trình & tăng ca (OT) chờ duyệt
        $attendanceRequestModel = $this->model('AttendanceRequest');
        $pendingAttendanceRequests = 0;
        if ($isAdminOrHr) {
            $pendingAttendanceRequests = $attendanceRequestModel->countPending(null);
        } elseif ($managedDeptId !== null) {
            $pendingAttendanceRequests = $attendanceRequestModel->countPending($managedDeptId);
        } elseif ($employeeId > 0) {
            $stmt = $db->prepare("SELECT COUNT(*) FROM attendance_requests WHERE employee_id = :eid AND status = 'pending'");
            $stmt->execute(['eid' => $employeeId]);
            $pendingAttendanceRequests = (int)$stmt->fetchColumn();
        }

        // 12. Thông tin tự phục vụ hôm nay (cho HR, Manager, Employee)
        $todayAttendance = null;
        $todayShift = null;
        $remainingLeaveDays = null;
        if ($role !== 'admin' && $employeeId > 0) {
            $todayStr = date('Y-m-d');
            $todayAttendance = $this->model('Attendance')->getTodayRecord($employeeId, $todayStr);
            $todayShift = $this->model('Shift')->getAssignedShiftForEmployee($employeeId, $todayStr);
            $leaveModel = $this->model('LeaveRequest');
            $usedDays = $leaveModel->getUsedLeaveDays($employeeId, $year);
            $remainingLeaveDays = max(0, LeaveRequest::ANNUAL_LEAVE_QUOTA - $usedDays);
        }

        // 13. Hoạt động gần đây (cho Admin/HR)
        $recentLogs = $isAdminOrHr ? $this->model('ActivityLog')->getRecentLogs(5) : [];

        $this->view('dashboard/index', [
            'isAdminOrHr' => $isAdminOrHr,
            'totalEmployees' => $totalEmployees,
            'totalDepartments' => $totalDepartments,
            'totalUsers' => $totalUsers,
            'totalAttendance' => $totalAttendance,
            'attendanceStats' => $attendanceStats,
            'pendingLeaves' => $pendingLeaves,
            'pendingAttendanceRequests' => $pendingAttendanceRequests,
            'payrollStats' => $payrollStats,
            'departmentStats' => $departmentStats,
            'contractStats' => $contractStats,
            'myAttendanceDays' => $myAttendanceDays,
            'todayAttendance' => $todayAttendance,
            'todayShift' => $todayShift,
            'remainingLeaveDays' => $remainingLeaveDays,
            'recentLogs' => $recentLogs,
        ]);
    }
}

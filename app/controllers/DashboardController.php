
<?php

class DashboardController extends Controller
{
    public function index()
    {
        $db = Database::connect();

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

        // 3. Tổng tài khoản
        $totalUsers = $db->query("
            SELECT COUNT(*)
            FROM users
        ")->fetchColumn();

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

        // 6. Số đơn nghỉ phép đang chờ duyệt
        $pendingLeaves = 0;

        $leaveCheck = $db->query("SHOW TABLES LIKE 'leave_requests'");

        if ($leaveCheck->rowCount() > 0) {
            $pendingLeaves = $db->query("
                SELECT COUNT(*)
                FROM leave_requests
                WHERE status = 'pending'
            ")->fetchColumn();
        }

        // 7. Thống kê tiền lương tháng hiện tại
        $month = (int)date('n');
        $year = (int)date('Y');

        $payrollStats = [
            'total_salary' => 0,
            'paid_salary' => 0,
            'unpaid_salary' => 0
        ];

        $payrollCheck = $db->query("SHOW TABLES LIKE 'payrolls'");

        if ($payrollCheck->rowCount() > 0) {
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

        // 9. Tự động cập nhật và thống kê hợp đồng lao động
        $contractModel = $this->model('Contract');
        $contractModel->updateExpiredContracts();
        $contractStats = $contractModel->getStatistics();

        $this->view('dashboard/index', [
            'totalEmployees' => $totalEmployees,
            'totalDepartments' => $totalDepartments,
            'totalUsers' => $totalUsers,
            'totalAttendance' => $totalAttendance,
            'attendanceStats' => $attendanceStats,
            'pendingLeaves' => $pendingLeaves,
            'payrollStats' => $payrollStats,
            'departmentStats' => $departmentStats,
            'contractStats' => $contractStats
        ]);
    }
}

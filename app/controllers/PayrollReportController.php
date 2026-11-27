
<?php

class PayrollReportController extends Controller
{
    private $reportModel;

    public function __construct()
    {
        $this->reportModel = $this->model('PayrollReport');
    }

    // Kiểm tra quyền Admin và HR
    private function checkPermission()
    {
        $role = $_SESSION['user_role'] ?? '';

        if (!in_array($role, ['admin', 'hr'], true)) {
            http_response_code(403);
            die('Bạn không có quyền truy cập chức năng này.');
        }
    }

    // Trang báo cáo tiền lương
    public function index()
    {
        $this->checkPermission();

        $month = (int)($_GET['month'] ?? date('n'));
        $year = (int)($_GET['year'] ?? date('Y'));

        if ($month < 1 || $month > 12) {
            $month = (int)date('n');
        }

        if ($year < 2020 || $year > 2100) {
            $year = (int)date('Y');
        }

        $statistics = $this->reportModel->getMonthlyStatistics(
            $month,
            $year
        );

        $departmentStatistics = $this->reportModel->getDepartmentStatistics(
            $month,
            $year
        );

        $yearlyStatistics = $this->reportModel->getYearlyStatistics(
            $year
        );

        $this->view('payroll-reports/index', [
            'month' => $month,
            'year' => $year,
            'statistics' => $statistics,
            'departmentStatistics' => $departmentStatistics,
            'yearlyStatistics' => $yearlyStatistics
        ]);
    }
}

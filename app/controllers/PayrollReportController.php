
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

        // Xác định tháng có quỹ lương cao nhất và so sánh biến động theo tháng
        $peakMonth = null;
        $yearlyTotalSalary = 0.0;
        $prevSalary = null;

        foreach ($yearlyStatistics as $row) {
            $currentTotal = (float)$row->total_salary;
            $yearlyTotalSalary += $currentTotal;

            if ($currentTotal > 0 && ($peakMonth === null || $currentTotal > (float)$peakMonth->total_salary)) {
                $peakMonth = $row;
            }

            if ($prevSalary === null) {
                $row->diff_amount = null;
                $row->diff_percent = null;
            } else {
                $row->diff_amount = $currentTotal - $prevSalary;
                $row->diff_percent = $prevSalary > 0
                    ? round((($currentTotal - $prevSalary) / $prevSalary) * 100, 1)
                    : null;
            }

            $prevSalary = $currentTotal;
        }

        $this->view('payroll-reports/index', [
            'month' => $month,
            'year' => $year,
            'statistics' => $statistics,
            'departmentStatistics' => $departmentStatistics,
            'yearlyStatistics' => $yearlyStatistics,
            'peakMonth' => $peakMonth,
            'yearlyTotalSalary' => $yearlyTotalSalary
        ]);
    }

    // Xuất báo cáo lương theo phòng ban ra file CSV
    public function export()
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

        $departmentStatistics = $this->reportModel->getDepartmentStatistics($month, $year);
        $filename = sprintf('bao-cao-luong-phong-ban-%02d-%d.csv', $month, $year);

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $out = fopen('php://output', 'w');
        fwrite($out, "\xEF\xBB\xBF");

        fputcsv($out, [
            'Phòng ban', 'Số nhân viên', 'Lương cơ bản', 'Phụ cấp',
            'Thưởng', 'Khấu trừ', 'Tổng quỹ lương', 'Đã thanh toán', 'Chưa thanh toán'
        ]);

        foreach ($departmentStatistics as $dept) {
            fputcsv($out, [
                $dept->department_name ?? 'Chưa phân phòng ban',
                $dept->total_employees,
                $dept->base_salary,
                $dept->allowance,
                $dept->bonus,
                $dept->deduction,
                $dept->total_salary,
                $dept->paid_salary,
                $dept->unpaid_salary
            ]);
        }

        fclose($out);
        exit;
    }
}

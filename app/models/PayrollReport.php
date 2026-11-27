
<?php

class PayrollReport
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    // Thống kê tổng quan tiền lương theo tháng
    public function getMonthlyStatistics($month, $year)
    {
        $sql = "
            SELECT
                COUNT(*) AS total_employees,

                COALESCE(SUM(total_salary), 0) AS total_salary,

                COALESCE(SUM(
                    CASE
                        WHEN payment_status = 'paid'
                        THEN total_salary
                        ELSE 0
                    END
                ), 0) AS paid_salary,

                COALESCE(SUM(
                    CASE
                        WHEN payment_status = 'unpaid'
                        THEN total_salary
                        ELSE 0
                    END
                ), 0) AS unpaid_salary,

                SUM(
                    CASE
                        WHEN payment_status = 'paid'
                        THEN 1
                        ELSE 0
                    END
                ) AS paid_employees,

                SUM(
                    CASE
                        WHEN payment_status = 'unpaid'
                        THEN 1
                        ELSE 0
                    END
                ) AS unpaid_employees

            FROM payrolls
            WHERE payroll_month = :month
              AND payroll_year = :year
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':month' => $month,
            ':year' => $year
        ]);

        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    // Thống kê tiền lương theo phòng ban
    public function getDepartmentStatistics($month, $year)
    {
        $sql = "
            SELECT
                d.department_name,
                COUNT(p.id) AS total_employees,
                COALESCE(SUM(p.base_salary), 0) AS base_salary,
                COALESCE(SUM(p.allowance), 0) AS allowance,
                COALESCE(SUM(p.bonus), 0) AS bonus,
                COALESCE(SUM(p.deduction), 0) AS deduction,
                COALESCE(SUM(p.total_salary), 0) AS total_salary,
                COALESCE(SUM(
                    CASE
                        WHEN p.payment_status = 'paid'
                        THEN p.total_salary
                        ELSE 0
                    END
                ), 0) AS paid_salary,
                COALESCE(SUM(
                    CASE
                        WHEN p.payment_status = 'unpaid'
                        THEN p.total_salary
                        ELSE 0
                    END
                ), 0) AS unpaid_salary
            FROM payrolls p
            INNER JOIN employees e ON p.employee_id = e.id
            LEFT JOIN departments d ON e.department_id = d.id
            WHERE p.payroll_month = :month
              AND p.payroll_year = :year
            GROUP BY d.id, d.department_name
            ORDER BY total_salary DESC
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':month' => $month,
            ':year' => $year
        ]);

        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    // Thống kê quỹ lương 12 tháng trong năm
    public function getYearlyStatistics($year)
    {
        $sql = "
            SELECT
                payroll_month,
                COUNT(*) AS total_employees,
                COALESCE(SUM(total_salary), 0) AS total_salary,
                COALESCE(SUM(
                    CASE
                        WHEN payment_status = 'paid'
                        THEN total_salary
                        ELSE 0
                    END
                ), 0) AS paid_salary,
                COALESCE(SUM(
                    CASE
                        WHEN payment_status = 'unpaid'
                        THEN total_salary
                        ELSE 0
                    END
                ), 0) AS unpaid_salary
            FROM payrolls
            WHERE payroll_year = :year
            GROUP BY payroll_month
            ORDER BY payroll_month ASC
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':year' => $year
        ]);

        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }
}

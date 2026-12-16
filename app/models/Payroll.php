
<?php

class Payroll
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connect();
        $this->ensureExtendedColumns();
    }

    // Bổ sung các cột tăng ca, BHXH, thuế TNCN nếu bảng payrolls chưa có
    private function ensureExtendedColumns()
    {
        $existing = $this->db->query("SHOW COLUMNS FROM payrolls")->fetchAll(PDO::FETCH_COLUMN);

        $columns = [
            'overtime_hours' => "ALTER TABLE payrolls ADD COLUMN overtime_hours DECIMAL(6,2) NOT NULL DEFAULT 0.00 AFTER base_salary",
            'overtime_pay' => "ALTER TABLE payrolls ADD COLUMN overtime_pay DECIMAL(15,2) NOT NULL DEFAULT 0.00 AFTER overtime_hours",
            'social_insurance' => "ALTER TABLE payrolls ADD COLUMN social_insurance DECIMAL(15,2) NOT NULL DEFAULT 0.00 AFTER bonus",
            'personal_income_tax' => "ALTER TABLE payrolls ADD COLUMN personal_income_tax DECIMAL(15,2) NOT NULL DEFAULT 0.00 AFTER social_insurance",
        ];

        foreach ($columns as $name => $alterSql) {
            if (!in_array($name, $existing, true)) {
                $this->db->exec($alterSql);
            }
        }
    }

    // Tính thuế TNCN lũy tiến từng phần (giảm trừ bản thân 11.000.000 đ/tháng)
    public static function calculatePersonalIncomeTax($taxableIncome)
    {
        if ($taxableIncome <= 0) {
            return 0.0;
        }

        $brackets = [
            [5000000, 0.05],
            [5000000, 0.10],
            [8000000, 0.15],
            [14000000, 0.20],
            [20000000, 0.25],
            [28000000, 0.30],
            [PHP_FLOAT_MAX, 0.35],
        ];

        $tax = 0.0;
        $remaining = (float)$taxableIncome;

        foreach ($brackets as [$limit, $rate]) {
            if ($remaining <= 0) {
                break;
            }
            $chunk = min($remaining, $limit);
            $tax += $chunk * $rate;
            $remaining -= $chunk;
        }

        return round($tax, 0);
    }

    // Tính tiền tăng ca (hệ số 1.5 trên 200 giờ chuẩn/tháng), BHXH (10.5%), thuế TNCN và thực nhận
    public static function calculateComponents($baseSalary, $overtimeHours, $allowance, $bonus, $deduction, $applyStatutory = true)
    {
        $base = (float)$baseSalary;
        $otHours = max(0.0, (float)$overtimeHours);
        $allow = max(0.0, (float)$allowance);
        $bon = max(0.0, (float)$bonus);
        $ded = max(0.0, (float)$deduction);

        $overtimePay = round(($base / 200) * 1.5 * $otHours, 0);
        $socialInsurance = $applyStatutory ? round($base * 0.105, 0) : 0.0;

        $taxableIncome = max(0.0, ($base + $overtimePay + $allow + $bon) - $socialInsurance - 11000000);
        $pit = $applyStatutory ? self::calculatePersonalIncomeTax($taxableIncome) : 0.0;

        $totalSalary = max(0.0, $base + $overtimePay + $allow + $bon - $ded - $socialInsurance - $pit);

        return [
            'overtime_hours' => $otHours,
            'overtime_pay' => $overtimePay,
            'social_insurance' => $socialInsurance,
            'personal_income_tax' => $pit,
            'total_salary' => $totalSalary,
        ];
    }

    // Lấy danh sách bảng lương
    public function getAll($month = '', $year = '', $keyword = '', $status = '')
    {
        $sql = "
            SELECT
                p.*,
                e.employee_code,
                e.full_name,
                c.contract_code
            FROM payrolls p
            INNER JOIN employees e ON p.employee_id = e.id
            INNER JOIN contracts c ON p.contract_id = c.id
            WHERE 1 = 1
        ";

        $params = [];

        if ($month !== '') {
            $sql .= " AND p.payroll_month = :month";
            $params[':month'] = $month;
        }

        if ($year !== '') {
            $sql .= " AND p.payroll_year = :year";
            $params[':year'] = $year;
        }

        if ($keyword !== '') {
            $sql .= " AND (
                e.full_name LIKE :keyword_name
                OR e.employee_code LIKE :keyword_code
            )";

            $params[':keyword_name'] = "%$keyword%";
            $params[':keyword_code'] = "%$keyword%";
        }

        if ($status !== '') {
            $sql .= " AND p.payment_status = :status";
            $params[':status'] = $status;
        }

        $sql .= " ORDER BY p.payroll_year DESC, p.payroll_month DESC, e.full_name ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    // Lấy bảng lương theo ID

// Lấy bảng lương theo ID
public function getById($id)
{
    $sql = "
        SELECT
            p.*,
            e.employee_code,
            e.full_name,
            e.phone,
            e.email,
            d.department_name AS department_name,
            c.contract_code,
            c.contract_type
        FROM payrolls p
        INNER JOIN employees e ON p.employee_id = e.id
        LEFT JOIN departments d ON e.department_id = d.id
        INNER JOIN contracts c ON p.contract_id = c.id
        WHERE p.id = :id
        LIMIT 1
    ";

    $stmt = $this->db->prepare($sql);
    $stmt->execute([':id' => $id]);

    return $stmt->fetch(PDO::FETCH_OBJ);
}


    // Lấy hợp đồng đang có hiệu lực của nhân viên (theo kỳ lương nếu truyền tháng/năm)
    public function getActiveContract($employeeId, $month = null, $year = null)
    {
        if ($month !== null && $year !== null) {
            $periodStart = sprintf('%04d-%02d-01', (int)$year, (int)$month);
            $periodEnd = date('Y-m-t', strtotime($periodStart));

            $sql = "
                SELECT *
                FROM contracts
                WHERE employee_id = :employee_id
                  AND status <> 'terminated'
                  AND start_date <= :period_end
                  AND (end_date IS NULL OR end_date >= :period_start)
                ORDER BY start_date DESC, id DESC
                LIMIT 1
            ";

            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':employee_id' => $employeeId,
                ':period_start' => $periodStart,
                ':period_end' => $periodEnd
            ]);

            return $stmt->fetch(PDO::FETCH_OBJ);
        }

        $sql = "
            SELECT *
            FROM contracts
            WHERE employee_id = :employee_id
              AND status = 'active'
              AND start_date <= CURDATE()
              AND (end_date IS NULL OR end_date >= CURDATE())
            ORDER BY start_date DESC, id DESC
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':employee_id' => $employeeId]);

        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    // Tạo bảng lương
    public function create($data)
    {
        $calc = self::calculateComponents(
            $data['base_salary'],
            $data['overtime_hours'] ?? 0,
            $data['allowance'],
            $data['bonus'],
            $data['deduction'],
            $data['apply_statutory'] ?? true
        );

        $sql = "
            INSERT INTO payrolls (
                employee_id,
                contract_id,
                payroll_month,
                payroll_year,
                base_salary,
                overtime_hours,
                overtime_pay,
                allowance,
                bonus,
                social_insurance,
                personal_income_tax,
                deduction,
                total_salary,
                payment_status,
                note
            ) VALUES (
                :employee_id,
                :contract_id,
                :payroll_month,
                :payroll_year,
                :base_salary,
                :overtime_hours,
                :overtime_pay,
                :allowance,
                :bonus,
                :social_insurance,
                :personal_income_tax,
                :deduction,
                :total_salary,
                'unpaid',
                :note
            )
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':employee_id' => $data['employee_id'],
            ':contract_id' => $data['contract_id'],
            ':payroll_month' => $data['payroll_month'],
            ':payroll_year' => $data['payroll_year'],
            ':base_salary' => $data['base_salary'],
            ':overtime_hours' => $calc['overtime_hours'],
            ':overtime_pay' => $calc['overtime_pay'],
            ':allowance' => $data['allowance'],
            ':bonus' => $data['bonus'],
            ':social_insurance' => $calc['social_insurance'],
            ':personal_income_tax' => $calc['personal_income_tax'],
            ':deduction' => $data['deduction'],
            ':total_salary' => $calc['total_salary'],
            ':note' => $data['note']
        ]);
    }


    // Tạo bảng lương hàng loạt


public function createBulk($month, $year)
{
    // Xác định khoảng thời gian tháng tính lương
    $startDate = sprintf('%04d-%02d-01', $year, $month);
    $endDate = date('Y-m-t', strtotime($startDate));

    $sql = "
        SELECT
            e.id AS employee_id,
            c.id AS contract_id,
            c.salary AS contract_salary,
            COALESCE(a.work_days, 0) AS work_days

        FROM employees e

        INNER JOIN contracts c
            ON c.employee_id = e.id

        LEFT JOIN (
            SELECT
                employee_id,
                SUM(
                    CASE
                        WHEN status IN ('present', 'late') THEN 1
                        WHEN status = 'half_day' THEN 0.5
                        ELSE 0
                    END
                ) AS work_days
            FROM attendances
            WHERE attendance_date BETWEEN :start_date AND :end_date
            GROUP BY employee_id
        ) a ON a.employee_id = e.id

        WHERE e.employment_status = 'working'
          AND c.status <> 'terminated'
          AND c.start_date <= :period_end
          AND (c.end_date IS NULL OR c.end_date >= :period_start)
          AND c.salary > 0

          -- Nếu có nhiều hợp đồng cùng hiệu lực trong tháng,
          -- chọn hợp đồng bắt đầu gần nhất
          AND NOT EXISTS (
              SELECT 1
              FROM contracts c2
              WHERE c2.employee_id = e.id
                AND c2.status <> 'terminated'
                AND c2.start_date <= :period_end_2
                AND (c2.end_date IS NULL OR c2.end_date >= :period_start_2)
                AND c2.salary > 0
                AND (
                    c2.start_date > c.start_date
                    OR (
                        c2.start_date = c.start_date
                        AND c2.id > c.id
                    )
                )
          )

          -- Không tạo trùng bảng lương
          AND NOT EXISTS (
              SELECT 1
              FROM payrolls p
              WHERE p.employee_id = e.id
                AND p.payroll_month = :month
                AND p.payroll_year = :year
          )

        ORDER BY e.id ASC
    ";

    $stmt = $this->db->prepare($sql);

    $stmt->execute([
        ':start_date' => $startDate,
        ':end_date' => $endDate,
        ':period_start' => $startDate,
        ':period_end' => $endDate,
        ':period_start_2' => $startDate,
        ':period_end_2' => $endDate,
        ':month' => $month,
        ':year' => $year
    ]);

    $employees = $stmt->fetchAll(PDO::FETCH_OBJ);

    $created = 0;

    try {
        $this->db->beginTransaction();

        foreach ($employees as $employee) {

            // Công hưởng lương tối đa 25 công
            $workDays = min(25, (float)$employee->work_days);

            // Không tạo bảng lương nếu nhân viên không có công
            if ($workDays <= 0) {
                continue;
            }

            // Tính lương theo công thực tế
            $dailySalary = (float)$employee->contract_salary / 25;

            $baseSalary = round($dailySalary * $workDays, 2);

            $this->create([
                'employee_id' => $employee->employee_id,
                'contract_id' => $employee->contract_id,
                'payroll_month' => $month,
                'payroll_year' => $year,
                'base_salary' => $baseSalary,
                'allowance' => 0,
                'bonus' => 0,
                'deduction' => 0,
                'note' => "Tạo tự động theo {$workDays}/25 công tháng {$month}/{$year}"
            ]);

            $created++;
        }

        $this->db->commit();

        return $created;
    } catch (Exception $e) {
        if ($this->db->inTransaction()) {
            $this->db->rollBack();
        }

        throw $e;
    }
}


    // Cập nhật bảng lương
// Cập nhật bảng lương
public function update($id, $data)
{
    $calc = self::calculateComponents(
        $data['base_salary'],
        $data['overtime_hours'] ?? 0,
        $data['allowance'],
        $data['bonus'],
        $data['deduction'],
        $data['apply_statutory'] ?? true
    );

    $sql = "
        UPDATE payrolls SET
            overtime_hours = :overtime_hours,
            overtime_pay = :overtime_pay,
            allowance = :allowance,
            bonus = :bonus,
            social_insurance = :social_insurance,
            personal_income_tax = :personal_income_tax,
            deduction = :deduction,
            total_salary = :total_salary,
            note = :note
        WHERE id = :id
          AND payment_status = 'unpaid'
    ";

    $stmt = $this->db->prepare($sql);

    return $stmt->execute([
        ':overtime_hours' => $calc['overtime_hours'],
        ':overtime_pay' => $calc['overtime_pay'],
        ':allowance' => $data['allowance'],
        ':bonus' => $data['bonus'],
        ':social_insurance' => $calc['social_insurance'],
        ':personal_income_tax' => $calc['personal_income_tax'],
        ':deduction' => $data['deduction'],
        ':total_salary' => $calc['total_salary'],
        ':note' => $data['note'],
        ':id' => $id
    ]);
}    // Xóa bảng lương
    public function delete($id)
    {
        $stmt = $this->db->prepare(
            "DELETE FROM payrolls WHERE id = :id"
        );

        return $stmt->execute([':id' => $id]);
    }

    // Xác nhận thanh toán: chỉ chuyển một chiều từ unpaid sang paid
    // Trả về true nếu có đúng một bảng lương được cập nhật
    public function markAsPaid($id)
    {
        $sql = "
            UPDATE payrolls
            SET payment_status = 'paid',
                payment_date = :payment_date
            WHERE id = :id
              AND payment_status = 'unpaid'
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':payment_date' => date('Y-m-d'),
            ':id' => $id
        ]);

        return $stmt->rowCount() === 1;
    }

    // Thống kê bảng lương
    public function getStatistics($month, $year)
    {
        $sql = "
            SELECT
                COUNT(*) AS total_employees,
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
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':month' => $month,
            ':year' => $year
        ]);

        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    // Lấy danh sách phiếu lương của riêng một nhân viên
    public function getByEmployee($employeeId)
    {
        $sql = "
            SELECT
                p.*,
                c.contract_code,
                c.contract_type
            FROM payrolls p
            INNER JOIN contracts c ON p.contract_id = c.id
            WHERE p.employee_id = :employee_id
            ORDER BY p.payroll_year DESC, p.payroll_month DESC
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':employee_id' => $employeeId]);

        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }
}

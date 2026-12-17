
<?php

class Attendance
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    // Lấy danh sách chấm công và tìm kiếm
    public function getAll($keyword = '', $date = '', $departmentId = '', $status = '')
    {
        $sql = "
            SELECT
                a.*,
                e.employee_code,
                e.full_name,
                e.phone,
                d.department_name,
                p.position_name
            FROM attendances a
            INNER JOIN employees e ON a.employee_id = e.id
            LEFT JOIN departments d ON e.department_id = d.id
            LEFT JOIN positions p ON e.position_id = p.id
            WHERE 1 = 1
        ";

        $params = [];

        if ($keyword !== '') {
            $sql .= "
                AND (
                    e.employee_code LIKE :code
                    OR e.full_name LIKE :name
                )
            ";

            $search = '%' . $keyword . '%';
            $params['code'] = $search;
            $params['name'] = $search;
        }

        if ($date !== '') {
            $sql .= " AND a.attendance_date = :date";
            $params['date'] = $date;
        }

        if ($departmentId !== '') {
            $sql .= " AND e.department_id = :department_id";
            $params['department_id'] = (int)$departmentId;
        }

        if ($status !== '') {
            $sql .= " AND a.status = :status";
            $params['status'] = $status;
        }

        $sql .= " ORDER BY a.attendance_date DESC, e.full_name ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy bản ghi chấm công theo ID
    public function getById($id)
    {
        $sql = "
            SELECT *
            FROM attendances
            WHERE id = ?
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Thêm bản ghi chấm công
    public function create($data)
    {
        $sql = "
            INSERT INTO attendances
            (
                employee_id,
                attendance_date,
                check_in,
                check_out,
                status,
                note
            )
            VALUES (?, ?, ?, ?, ?, ?)
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $data['employee_id'],
            $data['attendance_date'],
            $data['check_in'] ?: null,
            $data['check_out'] ?: null,
            $data['status'],
            $data['note'] ?? null
        ]);
    }

    // Cập nhật bản ghi chấm công
    public function update($id, $data)
    {
        $sql = "
            UPDATE attendances
            SET
                employee_id = ?,
                attendance_date = ?,
                check_in = ?,
                check_out = ?,
                status = ?,
                note = ?
            WHERE id = ?
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $data['employee_id'],
            $data['attendance_date'],
            $data['check_in'] ?: null,
            $data['check_out'] ?: null,
            $data['status'],
            $data['note'] ?? null,
            $id
        ]);
    }

    // Xóa bản ghi chấm công
    public function delete($id)
    {
        $stmt = $this->db->prepare(
            "DELETE FROM attendances WHERE id = ?"
        );

        return $stmt->execute([$id]);
    }

    // Thống kê chấm công (có thể lọc theo phòng ban)
    public function getStatistics($date = '', $departmentId = null)
    {
        if ($date === '') {
            $date = date('Y-m-d');
        }

        $sql = "
            SELECT
                COUNT(*) AS total,
                SUM(CASE WHEN a.status = 'present' THEN 1 ELSE 0 END) AS present,
                SUM(CASE WHEN a.status = 'late' THEN 1 ELSE 0 END) AS late,
                SUM(CASE WHEN a.status = 'absent' THEN 1 ELSE 0 END) AS absent,
                SUM(CASE WHEN a.status = 'leave' THEN 1 ELSE 0 END) AS leave_count
            FROM attendances a
            INNER JOIN employees e ON a.employee_id = e.id
            WHERE a.attendance_date = :date
        ";

        $params = ['date' => $date];

        if ($departmentId !== null) {
            $sql .= " AND e.department_id = :department_id";
            $params['department_id'] = (int)$departmentId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Thống kê số công theo tháng của từng nhân viên (có thể lọc theo phòng ban)
public function getMonthlySummary($month, $year, $departmentId = null)
{
    $sql = "
        SELECT
            e.id AS employee_id,
            e.employee_code,
            e.full_name,
            COALESCE(d.department_name, '—') AS department_name,
            COUNT(
                CASE WHEN a.status = 'present' THEN 1 END
            ) AS present_days,
            COUNT(
                CASE WHEN a.status = 'late' THEN 1 END
            ) AS late_days,
            COUNT(
                CASE WHEN a.status = 'absent' THEN 1 END
            ) AS absent_days,
            COUNT(
                CASE WHEN a.status = 'leave' THEN 1 END
            ) AS leave_days,
            COUNT(
                CASE WHEN a.status = 'half_day' THEN 1 END
            ) AS half_days,
            COALESCE(SUM(a.work_minutes), 0) AS total_work_minutes,
            COALESCE((
                SELECT SUM(ar.overtime_hours)
                FROM attendance_requests ar
                WHERE ar.employee_id = e.id
                  AND ar.request_type = 'overtime'
                  AND ar.status = 'approved'
                  AND MONTH(ar.work_date) = :ot_month
                  AND YEAR(ar.work_date) = :ot_year
            ), 0) AS approved_ot_hours
        FROM employees e
        LEFT JOIN departments d ON d.id = e.department_id
        LEFT JOIN attendances a
            ON a.employee_id = e.id
            AND MONTH(a.attendance_date) = :month
            AND YEAR(a.attendance_date) = :year
        WHERE e.employment_status = 'working'
    ";

    $params = [
        'month' => $month,
        'year' => $year,
        'ot_month' => $month,
        'ot_year' => $year,
    ];

    if ($departmentId !== null && (int)$departmentId > 0) {
        $sql .= " AND e.department_id = :department_id";
        $params['department_id'] = (int)$departmentId;
    }

    $sql .= "
        GROUP BY e.id, e.employee_code, e.full_name, d.department_name
        ORDER BY e.employee_code ASC
    ";

    $stmt = $this->db->prepare($sql);

    $stmt->execute($params);

    return $stmt->fetchAll(PDO::FETCH_OBJ);
}

    // Lấy bản ghi chấm công hôm nay của một nhân viên
    public function getTodayRecord($employeeId, $date = '')
    {
        if ($date === '') {
            $date = date('Y-m-d');
        }

        $stmt = $this->db->prepare("
            SELECT *
            FROM attendances
            WHERE employee_id = :employee_id
              AND attendance_date = :attendance_date
            LIMIT 1
        ");
        $stmt->execute([
            'employee_id' => $employeeId,
            'attendance_date' => $date
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Lịch sử chấm công theo tháng của một nhân viên
    public function getByEmployee($employeeId, $month, $year)
    {
        $stmt = $this->db->prepare("
            SELECT *
            FROM attendances
            WHERE employee_id = :employee_id
              AND MONTH(attendance_date) = :month
              AND YEAR(attendance_date) = :year
            ORDER BY attendance_date DESC
        ");
        $stmt->execute([
            'employee_id' => $employeeId,
            'month' => (int)$month,
            'year' => (int)$year
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Cập nhật giờ ra và số phút làm việc cho bản ghi chấm công hôm nay
    public function checkOut($id, $checkOutTime, $workMinutes)
    {
        $stmt = $this->db->prepare("
            UPDATE attendances
            SET check_out = :check_out,
                work_minutes = :work_minutes
            WHERE id = :id
              AND check_out IS NULL
        ");

        return $stmt->execute([
            'check_out' => $checkOutTime,
            'work_minutes' => max(0, (int)$workMinutes),
            'id' => $id
        ]);
    }
}

<?php

class Shift
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connect();
        $this->ensureTables();
    }

    // Khởi tạo bảng ca làm việc và phân ca nếu chưa tồn tại
    private function ensureTables()
    {
        $this->db->exec("
            CREATE TABLE IF NOT EXISTS shifts (
                id INT AUTO_INCREMENT PRIMARY KEY,
                shift_code VARCHAR(30) NOT NULL UNIQUE,
                shift_name VARCHAR(100) NOT NULL,
                start_time TIME NOT NULL,
                end_time TIME NOT NULL,
                grace_minutes INT NOT NULL DEFAULT 15,
                status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
                description TEXT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");

        $this->db->exec("
            CREATE TABLE IF NOT EXISTS shift_assignments (
                id INT AUTO_INCREMENT PRIMARY KEY,
                employee_id INT NOT NULL,
                shift_id INT NOT NULL,
                work_date DATE NOT NULL,
                note TEXT NULL,
                assigned_by INT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                UNIQUE KEY uniq_employee_work_date (employee_id, work_date),
                CONSTRAINT fk_shift_assign_emp FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE,
                CONSTRAINT fk_shift_assign_shift FOREIGN KEY (shift_id) REFERENCES shifts(id) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");

        $count = (int)$this->db->query("SELECT COUNT(*) FROM shifts")->fetchColumn();
        if ($count === 0) {
            $this->db->exec("
                INSERT INTO shifts (shift_code, shift_name, start_time, end_time, grace_minutes, status, description) VALUES
                ('CA_SANG', 'Ca Sáng', '08:00:00', '12:00:00', 15, 'active', 'Ca làm việc buổi sáng'),
                ('CA_CHIEU', 'Ca Chiều', '13:30:00', '17:30:00', 15, 'active', 'Ca làm việc buổi chiều'),
                ('CA_HC', 'Ca Hành Chính', '08:00:00', '17:00:00', 15, 'active', 'Ca hành chính tiêu chuẩn')
            ");
        }
    }

    public function getAll($onlyActive = false)
    {
        $sql = "SELECT * FROM shifts";
        if ($onlyActive) {
            $sql .= " WHERE status = 'active'";
        }
        $sql .= " ORDER BY start_time ASC, id ASC";

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM shifts WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function codeExists($shiftCode, $excludeId = null)
    {
        $sql = "SELECT id FROM shifts WHERE shift_code = :shift_code";
        $params = ['shift_code' => $shiftCode];

        if ($excludeId !== null) {
            $sql .= " AND id <> :exclude_id";
            $params['exclude_id'] = (int)$excludeId;
        }

        $sql .= " LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetch(PDO::FETCH_ASSOC) !== false;
    }

    public function create($data)
    {
        $stmt = $this->db->prepare("
            INSERT INTO shifts (
                shift_code, shift_name, start_time, end_time, grace_minutes, status, description
            ) VALUES (
                :shift_code, :shift_name, :start_time, :end_time, :grace_minutes, :status, :description
            )
        ");

        return $stmt->execute([
            'shift_code' => $data['shift_code'],
            'shift_name' => $data['shift_name'],
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
            'grace_minutes' => $data['grace_minutes'],
            'status' => $data['status'],
            'description' => $data['description'] ?? null
        ]);
    }

    public function update($id, $data)
    {
        $stmt = $this->db->prepare("
            UPDATE shifts SET
                shift_code = :shift_code,
                shift_name = :shift_name,
                start_time = :start_time,
                end_time = :end_time,
                grace_minutes = :grace_minutes,
                status = :status,
                description = :description
            WHERE id = :id
        ");

        return $stmt->execute([
            'id' => $id,
            'shift_code' => $data['shift_code'],
            'shift_name' => $data['shift_name'],
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
            'grace_minutes' => $data['grace_minutes'],
            'status' => $data['status'],
            'description' => $data['description'] ?? null
        ]);
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM shifts WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    // Danh sách phân ca theo bộ lọc
    public function getAssignments($date = '', $departmentId = '', $shiftId = '', $keyword = '')
    {
        $sql = "
            SELECT
                sa.*,
                e.employee_code,
                e.full_name,
                d.department_name,
                s.shift_code,
                s.shift_name,
                s.start_time,
                s.end_time
            FROM shift_assignments sa
            INNER JOIN employees e ON sa.employee_id = e.id
            INNER JOIN shifts s ON sa.shift_id = s.id
            LEFT JOIN departments d ON e.department_id = d.id
            WHERE 1 = 1
        ";

        $params = [];

        if ($date !== '') {
            $sql .= " AND sa.work_date = :work_date";
            $params['work_date'] = $date;
        }

        if ($departmentId !== '') {
            $sql .= " AND e.department_id = :department_id";
            $params['department_id'] = (int)$departmentId;
        }

        if ($shiftId !== '') {
            $sql .= " AND sa.shift_id = :shift_id";
            $params['shift_id'] = (int)$shiftId;
        }

        if ($keyword !== '') {
            $sql .= " AND (e.employee_code LIKE :code OR e.full_name LIKE :name)";
            $search = '%' . $keyword . '%';
            $params['code'] = $search;
            $params['name'] = $search;
        }

        $sql .= " ORDER BY sa.work_date DESC, s.start_time ASC, e.full_name ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Phân ca cho một nhân viên theo khoảng ngày
    public function assignRange($employeeId, $shiftId, $startDate, $endDate, $note = '', $assignedBy = null)
    {
        $sql = "
            INSERT INTO shift_assignments (employee_id, shift_id, work_date, note, assigned_by)
            VALUES (:employee_id, :shift_id, :work_date, :note, :assigned_by)
            ON DUPLICATE KEY UPDATE
                shift_id = VALUES(shift_id),
                note = VALUES(note),
                assigned_by = VALUES(assigned_by)
        ";

        try {
            $this->db->beginTransaction();

            $stmt = $this->db->prepare($sql);
            $current = new DateTime($startDate);
            $end = new DateTime($endDate);
            $end->modify('+1 day');
            $count = 0;

            while ($current < $end) {
                $stmt->execute([
                    'employee_id' => $employeeId,
                    'shift_id' => $shiftId,
                    'work_date' => $current->format('Y-m-d'),
                    'note' => $note ?: null,
                    'assigned_by' => $assignedBy
                ]);
                $count++;
                $current->modify('+1 day');
            }

            $this->db->commit();
            return $count;
        } catch (Exception $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    public function deleteAssignment($id)
    {
        $stmt = $this->db->prepare("DELETE FROM shift_assignments WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    // Lấy ca làm việc được phân cho nhân viên trong một ngày
    public function getAssignedShiftForEmployee($employeeId, $workDate)
    {
        $stmt = $this->db->prepare("
            SELECT
                sa.*,
                s.shift_code,
                s.shift_name,
                s.start_time,
                s.end_time,
                s.grace_minutes
            FROM shift_assignments sa
            INNER JOIN shifts s ON sa.shift_id = s.id
            WHERE sa.employee_id = :employee_id
              AND sa.work_date = :work_date
            LIMIT 1
        ");

        $stmt->execute([
            'employee_id' => $employeeId,
            'work_date' => $workDate
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Lịch phân ca của một nhân viên
    public function getByEmployee($employeeId)
    {
        $stmt = $this->db->prepare("
            SELECT
                sa.*,
                s.shift_code,
                s.shift_name,
                s.start_time,
                s.end_time,
                s.grace_minutes
            FROM shift_assignments sa
            INNER JOIN shifts s ON sa.shift_id = s.id
            WHERE sa.employee_id = :employee_id
            ORDER BY sa.work_date DESC, s.start_time ASC
        ");

        $stmt->execute(['employee_id' => $employeeId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy dữ liệu phân ca theo tuần (từ startDate đến endDate)
    public function getWeeklyAssignments($startDate, $endDate, $departmentId = null)
    {
        $sql = "
            SELECT
                sa.id,
                sa.employee_id,
                sa.shift_id,
                sa.work_date,
                sa.note,
                s.shift_code,
                s.shift_name,
                s.start_time,
                s.end_time
            FROM shift_assignments sa
            INNER JOIN shifts s ON s.id = sa.shift_id
            INNER JOIN employees e ON e.id = sa.employee_id
            WHERE sa.work_date BETWEEN :start_date AND :end_date
              AND e.employment_status = 'working'
        ";

        $params = [
            'start_date' => $startDate,
            'end_date' => $endDate,
        ];

        if ($departmentId !== null && (int)$departmentId > 0) {
            $sql .= " AND e.department_id = :department_id";
            $params['department_id'] = (int)$departmentId;
        }

        $sql .= " ORDER BY sa.work_date ASC, s.start_time ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy thông tin 1 phân ca theo ID (kèm department_id của nhân viên)
    public function getAssignmentById($id)
    {
        $stmt = $this->db->prepare("
            SELECT sa.*, e.department_id, e.full_name AS employee_name
            FROM shift_assignments sa
            INNER JOIN employees e ON e.id = sa.employee_id
            WHERE sa.id = :id
            LIMIT 1
        ");
        $stmt->execute(['id' => (int)$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Gán/cập nhật 1 ca cho nhân viên trong 1 ngày và trả về bản ghi đầy đủ
    public function upsertSingleAssignment($employeeId, $shiftId, $workDate, $note = '', $assignedBy = null)
    {
        $stmt = $this->db->prepare("
            INSERT INTO shift_assignments (employee_id, shift_id, work_date, note, assigned_by)
            VALUES (:employee_id, :shift_id, :work_date, :note, :assigned_by)
            ON DUPLICATE KEY UPDATE
                shift_id = VALUES(shift_id),
                note = VALUES(note),
                assigned_by = VALUES(assigned_by)
        ");
        $stmt->execute([
            'employee_id' => (int)$employeeId,
            'shift_id' => (int)$shiftId,
            'work_date' => $workDate,
            'note' => $note ?: null,
            'assigned_by' => $assignedBy ? (int)$assignedBy : null,
        ]);

        $fetch = $this->db->prepare("
            SELECT
                sa.id,
                sa.employee_id,
                sa.shift_id,
                sa.work_date,
                sa.note,
                s.shift_code,
                s.shift_name,
                s.start_time,
                s.end_time
            FROM shift_assignments sa
            INNER JOIN shifts s ON s.id = sa.shift_id
            WHERE sa.employee_id = :employee_id AND sa.work_date = :work_date
            LIMIT 1
        ");
        $fetch->execute([
            'employee_id' => (int)$employeeId,
            'work_date' => $workDate,
        ]);

        return $fetch->fetch(PDO::FETCH_ASSOC);
    }
}

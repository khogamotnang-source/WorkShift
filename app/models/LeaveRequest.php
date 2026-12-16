
<?php

require_once APP_PATH . '/core/Database.php';

class LeaveRequest
{
    public const ANNUAL_LEAVE_QUOTA = 12;

    private $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    // Tính số ngày nghỉ giữa hai ngày (bao gồm cả ngày đầu và ngày cuối)
    public static function calculateLeaveDays($startDate, $endDate)
    {
        $start = DateTime::createFromFormat('Y-m-d', $startDate);
        $end = DateTime::createFromFormat('Y-m-d', $endDate);

        if (!$start || !$end || $end < $start) {
            return 0;
        }

        return (int)$start->diff($end)->days + 1;
    }

    // Tổng số ngày phép đã được duyệt của nhân viên trong năm
    public function getUsedLeaveDays($employeeId, $year)
    {
        $stmt = $this->db->prepare("
            SELECT COALESCE(SUM(DATEDIFF(end_date, start_date) + 1), 0)
            FROM leave_requests
            WHERE employee_id = :employee_id
              AND status = 'approved'
              AND YEAR(start_date) = :year
        ");

        $stmt->execute([
            'employee_id' => $employeeId,
            'year' => (int)$year
        ]);

        return (int)$stmt->fetchColumn();
    }

    // Lấy danh sách đơn nghỉ phép (có thể lọc theo phòng ban cho manager)
    public function getAll($keyword = '', $status = '', $departmentId = null)
    {
        $sql = "
            SELECT
                lr.*,
                (DATEDIFF(lr.end_date, lr.start_date) + 1) AS leave_days,
                e.employee_code,
                e.full_name,
                e.department_id,
                d.department_name,
                u.full_name AS approver_name
            FROM leave_requests lr
            INNER JOIN employees e ON lr.employee_id = e.id
            LEFT JOIN departments d ON e.department_id = d.id
            LEFT JOIN users u ON lr.approved_by = u.id
            WHERE 1 = 1
        ";

        $params = [];

        if ($departmentId !== null) {
            $sql .= " AND e.department_id = :department_id";
            $params['department_id'] = (int)$departmentId;
        }

        if ($keyword !== '') {
            $sql .= "
                AND (
                    e.employee_code LIKE :employee_code
                    OR e.full_name LIKE :full_name
                )
            ";

            $search = '%' . $keyword . '%';

            $params['employee_code'] = $search;
            $params['full_name'] = $search;
        }

        if ($status !== '') {
            $sql .= " AND lr.status = :status";
            $params['status'] = $status;
        }

        $sql .= " ORDER BY lr.created_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy thông tin một đơn nghỉ phép
    public function getById($id)
    {
        $stmt = $this->db->prepare("
            SELECT
                lr.*,
                (DATEDIFF(lr.end_date, lr.start_date) + 1) AS leave_days,
                e.employee_code,
                e.full_name,
                d.department_name,
                u.full_name AS approver_name
            FROM leave_requests lr
            INNER JOIN employees e ON lr.employee_id = e.id
            LEFT JOIN departments d ON e.department_id = d.id
            LEFT JOIN users u ON lr.approved_by = u.id
            WHERE lr.id = :id
        ");

        $stmt->execute(['id' => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Nhân viên gửi đơn nghỉ phép
    public function create($data)
    {
        $stmt = $this->db->prepare("
            INSERT INTO leave_requests (
                employee_id,
                start_date,
                end_date,
                reason,
                status
            ) VALUES (
                :employee_id,
                :start_date,
                :end_date,
                :reason,
                'pending'
            )
        ");

        return $stmt->execute([
            'employee_id' => $data['employee_id'],
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'reason' => $data['reason']
        ]);
    }

    // Kiểm tra đơn nghỉ phép bị trùng hoặc chồng ngày (đang chờ duyệt hoặc đã duyệt)
    public function hasOverlappingRequest($employeeId, $startDate, $endDate)
    {
        $stmt = $this->db->prepare("
            SELECT id
            FROM leave_requests
            WHERE employee_id = :employee_id
              AND status IN ('pending', 'approved')
              AND start_date <= :end_date
              AND end_date >= :start_date
            LIMIT 1
        ");

        $stmt->execute([
            'employee_id' => $employeeId,
            'start_date' => $startDate,
            'end_date' => $endDate
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC) !== false;
    }

    // Danh sách đơn nghỉ phép của riêng một nhân viên
    public function getByEmployee($employeeId)
    {
        $stmt = $this->db->prepare("
            SELECT
                lr.*,
                (DATEDIFF(lr.end_date, lr.start_date) + 1) AS leave_days,
                u.full_name AS approver_name
            FROM leave_requests lr
            LEFT JOIN users u ON lr.approved_by = u.id
            WHERE lr.employee_id = :employee_id
            ORDER BY lr.created_at DESC
        ");

        $stmt->execute(['employee_id' => $employeeId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Hủy đơn nghỉ phép khi đang ở trạng thái chờ duyệt
    public function cancel($id, $employeeId)
    {
        $stmt = $this->db->prepare("
            DELETE FROM leave_requests
            WHERE id = :id
              AND employee_id = :employee_id
              AND status = 'pending'
        ");

        $stmt->execute([
            'id' => $id,
            'employee_id' => $employeeId
        ]);

        return $stmt->rowCount() === 1;
    }

    // Duyệt hoặc từ chối đơn nghỉ phép (nếu duyệt thì đồng bộ sang bảng chấm công)
    public function updateStatus($id, $status, $approverId)
    {
        try {
            $this->db->beginTransaction();

            $stmt = $this->db->prepare("
                SELECT *
                FROM leave_requests
                WHERE id = :id
                  AND status = 'pending'
                FOR UPDATE
            ");
            $stmt->execute(['id' => $id]);
            $request = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$request) {
                $this->db->rollBack();
                return false;
            }

            $update = $this->db->prepare("
                UPDATE leave_requests
                SET
                    status = :status,
                    approved_by = :approved_by
                WHERE id = :id
                  AND status = 'pending'
            ");

            $update->execute([
                'status' => $status,
                'approved_by' => $approverId,
                'id' => $id
            ]);

            if ($status === 'approved') {
                $syncStmt = $this->db->prepare("
                    INSERT IGNORE INTO attendances (
                        employee_id,
                        attendance_date,
                        status,
                        note,
                        created_by
                    ) VALUES (
                        :employee_id,
                        :attendance_date,
                        'leave',
                        :note,
                        :created_by
                    )
                ");

                $current = new DateTime($request['start_date']);
                $end = new DateTime($request['end_date']);
                $end->modify('+1 day');

                while ($current < $end) {
                    $syncStmt->execute([
                        'employee_id' => $request['employee_id'],
                        'attendance_date' => $current->format('Y-m-d'),
                        'note' => 'Nghỉ phép đã duyệt #' . $id,
                        'created_by' => $approverId
                    ]);
                    $current->modify('+1 day');
                }
            }

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }
}

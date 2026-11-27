
<?php

require_once APP_PATH . '/core/Database.php';

class LeaveRequest
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    // Lấy danh sách đơn nghỉ phép
    public function getAll($keyword = '', $status = '')
    {
        $sql = "
            SELECT
                lr.*,
                e.employee_code,
                e.full_name,
                d.department_name,
                u.full_name AS approver_name
            FROM leave_requests lr
            INNER JOIN employees e ON lr.employee_id = e.id
            LEFT JOIN departments d ON e.department_id = d.id
            LEFT JOIN users u ON lr.approved_by = u.id
            WHERE 1 = 1
        ";

        $params = [];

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

    // Duyệt hoặc từ chối đơn nghỉ phép
    public function updateStatus($id, $status, $approverId)
    {
        $stmt = $this->db->prepare("
            UPDATE leave_requests
            SET
                status = :status,
                approved_by = :approved_by
            WHERE id = :id
              AND status = 'pending'
        ");

        return $stmt->execute([
            'status' => $status,
            'approved_by' => $approverId,
            'id' => $id
        ]);
    }
}


<?php

class Employee
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    // Lấy danh sách nhân viên (mặc định ẩn nhân viên đã nghỉ việc; có thể lọc theo phòng ban)
    public function getAll($keyword = '', $includeResigned = false, $departmentId = null)
    {
        $sql = "
            SELECT
                e.*,
                d.department_name,
                p.position_name
            FROM employees e
            LEFT JOIN departments d
                ON e.department_id = d.id
            LEFT JOIN positions p
                ON e.position_id = p.id
            WHERE 1 = 1
        ";

        if (!$includeResigned) {
            $sql .= " AND e.employment_status <> 'resigned'";
        }

        $params = [];

        if ($departmentId !== null) {
            $sql .= " AND e.department_id = :department_id";
            $params['department_id'] = (int)$departmentId;
        }

        // Mỗi placeholder dùng tên riêng vì PDO tắt emulate prepares
        if ($keyword !== '') {
            $sql .= "
                AND (
                    e.employee_code LIKE :code
                    OR e.full_name LIKE :name
                    OR e.email LIKE :email
                    OR e.phone LIKE :phone
                )
            ";

            $search = '%' . $keyword . '%';

            $params['code'] = $search;
            $params['name'] = $search;
            $params['email'] = $search;
            $params['phone'] = $search;
        }

        $sql .= " ORDER BY e.id DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Kiểm tra mã nhân viên đã tồn tại (trừ bản ghi hiện tại khi cập nhật)
    public function codeExists($employeeCode, $excludeId = null)
    {
        $sql = "SELECT id FROM employees WHERE employee_code = :employee_code";
        $params = ['employee_code' => $employeeCode];

        if ($excludeId !== null) {
            $sql .= " AND id <> :exclude_id";
            $params['exclude_id'] = (int)$excludeId;
        }

        $sql .= " LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetch(PDO::FETCH_ASSOC) !== false;
    }

    // Lấy thông tin nhân viên theo ID
    public function getById($id)
    {
        $sql = "
            SELECT
                e.*,
                d.department_name,
                p.position_name
            FROM employees e
            LEFT JOIN departments d
                ON e.department_id = d.id
            LEFT JOIN positions p
                ON e.position_id = p.id
            WHERE e.id = :id
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


    // Thêm nhân viên mới
    public function create($data)
    {
        $sql = "
            INSERT INTO employees (
                employee_code,
                full_name,
                gender,
                date_of_birth,
                phone,
                email,
                address,
                hire_date,
                department_id,
                position_id,
                employment_status
            ) VALUES (
                :employee_code,
                :full_name,
                :gender,
                :date_of_birth,
                :phone,
                :email,
                :address,
                :hire_date,
                :department_id,
                :position_id,
                :employment_status
            )
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute($data);
    }

    public function getLastInsertId()
    {
        return (int)$this->db->lastInsertId();
    }

    // Tự động sinh mã nhân viên tiếp theo dạng WS0001, WS0024...
    public function generateNextEmployeeCode()
    {
        $stmt = $this->db->query("
            SELECT employee_code
            FROM employees
            WHERE employee_code REGEXP '^WS[0-9]+$'
        ");
        $codes = $stmt->fetchAll(PDO::FETCH_COLUMN);

        $maxNum = 0;
        foreach ($codes as $code) {
            $num = (int)substr($code, 2);
            if ($num > $maxNum) {
                $maxNum = $num;
            }
        }

        do {
            $maxNum++;
            $candidate = 'WS' . str_pad((string)$maxNum, 4, '0', STR_PAD_LEFT);
        } while ($this->codeExists($candidate));

        return $candidate;
    }


    // Khóa tài khoản và chấm dứt hợp đồng đang hiệu lực của nhân viên nghỉ việc
    private function deactivateLinkedRecords($id)
    {
        $userStmt = $this->db->prepare("
            UPDATE users
            SET status = 'inactive'
            WHERE employee_id = :id
        ");
        $userStmt->execute(['id' => $id]);

        $contractStmt = $this->db->prepare("
            UPDATE contracts
            SET status = 'terminated'
            WHERE employee_id = :id
              AND status = 'active'
        ");
        $contractStmt->execute(['id' => $id]);
    }

    // Cập nhật thông tin nhân viên
    public function update($id, $data)
    {
        $isResigned = ($data['employment_status'] ?? '') === 'resigned';

        $sql = "
            UPDATE employees SET
                employee_code = :employee_code,
                full_name = :full_name,
                gender = :gender,
                date_of_birth = :date_of_birth,
                phone = :phone,
                email = :email,
                address = :address,
                hire_date = :hire_date,
                department_id = :department_id,
                position_id = :position_id,
                employment_status = :employment_status
            WHERE id = :id
        ";

        $data['id'] = $id;

        if (!$isResigned) {
            $stmt = $this->db->prepare($sql);
            return $stmt->execute($data);
        }

        try {
            $this->db->beginTransaction();

            $stmt = $this->db->prepare($sql);
            $stmt->execute($data);

            $this->deactivateLinkedRecords($id);

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }


    // Ngừng hoạt động nhân viên, khóa tài khoản và chấm dứt hợp đồng liên kết
    public function terminate($id)
    {
        try {
            $this->db->beginTransaction();

            // Cập nhật trạng thái nhân viên
            $stmt = $this->db->prepare("
                UPDATE employees
                SET employment_status = 'resigned'
                WHERE id = :id
            ");

            $stmt->execute(['id' => $id]);

            if ($stmt->rowCount() === 0) {
                // Kiểm tra nhân viên có tồn tại hay không
                $check = $this->db->prepare("
                    SELECT id FROM employees WHERE id = :id
                ");
                $check->execute(['id' => $id]);

                if (!$check->fetch()) {
                    throw new Exception('Không tìm thấy nhân viên.');
                }
            }

            $this->deactivateLinkedRecords($id);

            $this->db->commit();

            return true;

        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    // Danh sách hồ sơ nhân sự và bộ lọc
public function getPersonnelList($keyword = '', $departmentId = '', $status = '')
{
    $sql = "
        SELECT
            e.*,
            d.department_name,
            p.position_name
        FROM employees e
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
                OR e.email LIKE :email
                OR e.phone LIKE :phone
            )
        ";

        $search = '%' . $keyword . '%';

        $params['code'] = $search;
        $params['name'] = $search;
        $params['email'] = $search;
        $params['phone'] = $search;
    }

    if ($departmentId !== '') {
        $sql .= " AND e.department_id = :department_id";
        $params['department_id'] = (int)$departmentId;
    }

    if ($status !== '') {
        $sql .= " AND e.employment_status = :status";
        $params['status'] = $status;
    }

    $sql .= " ORDER BY e.id DESC";

    $stmt = $this->db->prepare($sql);
    $stmt->execute($params);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
// Thống kê tổng quan nhân sự
public function getPersonnelStatistics()
{
    $sql = "
        SELECT
            COUNT(*) AS total,
            SUM(CASE WHEN employment_status = 'working' THEN 1 ELSE 0 END) AS working,
            SUM(CASE WHEN employment_status = 'on_leave' THEN 1 ELSE 0 END) AS on_leave,
            SUM(CASE WHEN employment_status = 'resigned' THEN 1 ELSE 0 END) AS resigned
        FROM employees
    ";

    $stmt = $this->db->query($sql);

    return $stmt->fetch(PDO::FETCH_ASSOC);
}
}

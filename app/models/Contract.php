
<?php

class Contract
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    // Lấy danh sách hợp đồng

// Lấy danh sách hợp đồng
public function getAll($keyword = '')
{
    $sql = "
        SELECT
            c.*,
            e.employee_code,
            e.full_name,
            e.email,
            d.department_name,
            p.position_name
        FROM contracts c
        INNER JOIN employees e ON c.employee_id = e.id
        LEFT JOIN departments d ON e.department_id = d.id
        LEFT JOIN positions p ON e.position_id = p.id
    ";

    $params = [];

    if ($keyword !== '') {
        $sql .= "
            WHERE c.contract_code LIKE :contract_code
            OR e.employee_code LIKE :employee_code
            OR e.full_name LIKE :full_name
        ";

        $search = '%' . $keyword . '%';

        $params['contract_code'] = $search;
        $params['employee_code'] = $search;
        $params['full_name'] = $search;
    }

    $sql .= " ORDER BY c.created_at DESC";

    $stmt = $this->db->prepare($sql);
    $stmt->execute($params);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

    // Lấy thông tin một hợp đồng
    public function getById($id)
    {
        $stmt = $this->db->prepare("
            SELECT
                c.*,
                e.employee_code,
                e.full_name,
                e.email,
                d.department_name,
                p.position_name
            FROM contracts c
            INNER JOIN employees e ON c.employee_id = e.id
            LEFT JOIN departments d ON e.department_id = d.id
            LEFT JOIN positions p ON e.position_id = p.id
            WHERE c.id = :id
        ");

        $stmt->execute(['id' => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


    // Kiểm tra nhân viên có hợp đồng đang hiệu lực bị trùng khoảng thời gian không
    public function hasOverlappingActiveContract($employeeId, $startDate, $endDate = null, $excludeId = null)
    {
        $endCheck = ($endDate !== null && $endDate !== '') ? $endDate : '9999-12-31';

        $sql = "
            SELECT id
            FROM contracts
            WHERE employee_id = :employee_id
              AND status = 'active'
              AND start_date <= :new_end
              AND (end_date IS NULL OR end_date >= :new_start)
        ";

        $params = [
            'employee_id' => $employeeId,
            'new_end' => $endCheck,
            'new_start' => $startDate
        ];

        if ($excludeId !== null) {
            $sql .= " AND id <> :exclude_id";
            $params['exclude_id'] = (int)$excludeId;
        }

        $sql .= " LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetch(PDO::FETCH_ASSOC) !== false;
    }

    // Lấy danh sách nhân viên đang làm việc và chưa có hợp đồng
    public function getEmployeesWithoutContract()
    {
        $sql = "
            SELECT
                e.id,
                e.employee_code,
                e.full_name,
                e.email,
                e.department_id
            FROM employees e
            WHERE e.employment_status = 'working'
              AND NOT EXISTS (
                  SELECT 1
                  FROM contracts c
                  WHERE c.employee_id = e.id
              )
            ORDER BY e.id ASC
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }


    // Thêm hợp đồng
    public function create($data)
    {
        $stmt = $this->db->prepare("
            INSERT INTO contracts (
                employee_id,
                contract_code,
                contract_type,
                start_date,
                end_date,
                salary,
                status,
                description
            ) VALUES (
                :employee_id,
                :contract_code,
                :contract_type,
                :start_date,
                :end_date,
                :salary,
                :status,
                :description
            )
        ");

        return $stmt->execute([
            'employee_id' => $data['employee_id'],
            'contract_code' => $data['contract_code'],
            'contract_type' => $data['contract_type'],
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'] ?: null,
            'salary' => $data['salary'] ?? 0,
            'status' => $data['status'] ?? 'active',
            'description' => $data['description'] ?? null
        ]);
    }

    // Cập nhật hợp đồng
    public function update($id, $data)
    {
        $stmt = $this->db->prepare("
            UPDATE contracts SET
                employee_id = :employee_id,
                contract_code = :contract_code,
                contract_type = :contract_type,
                start_date = :start_date,
                end_date = :end_date,
                salary = :salary,
                status = :status,
                description = :description
            WHERE id = :id
        ");

        return $stmt->execute([
            'id' => $id,
            'employee_id' => $data['employee_id'],
            'contract_code' => $data['contract_code'],
            'contract_type' => $data['contract_type'],
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'] ?: null,
            'salary' => $data['salary'] ?? 0,
            'status' => $data['status'],
            'description' => $data['description'] ?? null
        ]);
    }

    // Lấy danh sách hợp đồng sắp hết hạn
public function getExpiringContracts()
{
    $stmt = $this->db->query("
        SELECT
            c.*,
            e.employee_code,
            e.full_name,
            e.phone,
            e.email
        FROM contracts c
        INNER JOIN employees e ON c.employee_id = e.id
        WHERE c.status = 'active'
        AND c.end_date BETWEEN CURDATE()
        AND DATE_ADD(CURDATE(), INTERVAL 30 DAY)
        ORDER BY c.end_date ASC
    ");

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

    // Thống kê trạng thái hợp đồng
// Thống kê trạng thái hợp đồng
public function getStatistics()
{
    $stmt = $this->db->query("
        SELECT
            COUNT(*) AS total,

            SUM(
                CASE
                    WHEN status = 'active'
                    AND (end_date IS NULL OR end_date >= CURDATE())
                    THEN 1 ELSE 0
                END
            ) AS active_count,

            SUM(
                CASE
                    WHEN status = 'active'
                    AND end_date BETWEEN CURDATE()
                    AND DATE_ADD(CURDATE(), INTERVAL 30 DAY)
                    THEN 1 ELSE 0
                END
            ) AS expiring_count,

            SUM(
                CASE
                    WHEN status = 'expired'
                    OR (status = 'active' AND end_date < CURDATE())
                    THEN 1 ELSE 0
                END
            ) AS expired_count,

            SUM(
                CASE
                    WHEN status = 'terminated'
                    THEN 1 ELSE 0
                END
            ) AS terminated_count

        FROM contracts
    ");

    return $stmt->fetch(PDO::FETCH_ASSOC);
}
// Tự động cập nhật hợp đồng đã hết hạn
public function updateExpiredContracts()
{
    $stmt = $this->db->prepare("
        UPDATE contracts
        SET status = 'expired'
        WHERE status = 'active'
        AND end_date IS NOT NULL
        AND end_date < CURDATE()
    ");

    return $stmt->execute();
}

// Gia hạn hợp đồng và lưu lịch sử
public function renew($id, $data, $userId = null)
{
    try {
        $this->db->beginTransaction();

        // Lấy thông tin hợp đồng hiện tại
        $stmt = $this->db->prepare("
            SELECT *
            FROM contracts
            WHERE id = :id
            FOR UPDATE
        ");

        $stmt->execute(['id' => $id]);

        $oldContract = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$oldContract) {
            throw new Exception('Không tìm thấy hợp đồng cần gia hạn.');
        }

        // Kiểm tra trạng thái hợp đồng
        if ($oldContract['status'] === 'terminated') {
            throw new Exception('Không thể gia hạn hợp đồng đã chấm dứt.');
        }

        // Kiểm tra nhân viên còn làm việc hay không
        $empStmt = $this->db->prepare("SELECT employment_status FROM employees WHERE id = :id");
        $empStmt->execute(['id' => $oldContract['employee_id']]);
        if ($empStmt->fetchColumn() === 'resigned') {
            throw new Exception('Không thể gia hạn hợp đồng cho nhân viên đã nghỉ việc.');
        }

        // Kiểm tra thông tin mới
        if (
            empty($data['contract_code']) ||
            empty($data['contract_type']) ||
            empty($data['start_date']) ||
            empty($data['end_date']) ||
            !isset($data['salary']) ||
            !is_numeric($data['salary']) ||
            (float)$data['salary'] <= 0
        ) {
            throw new Exception('Thông tin gia hạn không hợp lệ (lương cơ bản phải lớn hơn 0).');
        }

        if ($data['end_date'] < $data['start_date']) {
            throw new Exception('Ngày kết thúc phải sau ngày bắt đầu.');
        }

        if (!empty($oldContract['end_date']) && $data['start_date'] < $oldContract['end_date']) {
            throw new Exception('Ngày bắt đầu gia hạn không được nhỏ hơn ngày kết thúc hợp đồng cũ (' . $oldContract['end_date'] . ').');
        }

        // Lưu lịch sử hợp đồng cũ và mới
        $history = $this->db->prepare("
            INSERT INTO contract_renewals (
                contract_id,
                old_contract_code,
                new_contract_code,
                old_contract_type,
                new_contract_type,
                old_start_date,
                old_end_date,
                new_start_date,
                new_end_date,
                old_salary,
                new_salary,
                note,
                renewed_by
            ) VALUES (
                :contract_id,
                :old_contract_code,
                :new_contract_code,
                :old_contract_type,
                :new_contract_type,
                :old_start_date,
                :old_end_date,
                :new_start_date,
                :new_end_date,
                :old_salary,
                :new_salary,
                :note,
                :renewed_by
            )
        ");

        $history->execute([
            'contract_id' => $id,
            'old_contract_code' => $oldContract['contract_code'],
            'new_contract_code' => $data['contract_code'],
            'old_contract_type' => $oldContract['contract_type'],
            'new_contract_type' => $data['contract_type'],
            'old_start_date' => $oldContract['start_date'],
            'old_end_date' => $oldContract['end_date'],
            'new_start_date' => $data['start_date'],
            'new_end_date' => $data['end_date'],
            'old_salary' => $oldContract['salary'],
            'new_salary' => $data['salary'],
            'note' => $data['note'] ?? null,
            'renewed_by' => $userId
        ]);

        // Cập nhật hợp đồng hiện tại
        $update = $this->db->prepare("
            UPDATE contracts SET
                contract_code = :contract_code,
                contract_type = :contract_type,
                start_date = :start_date,
                end_date = :end_date,
                salary = :salary,
                status = 'active',
                description = :description
            WHERE id = :id
        ");

        $update->execute([
            'contract_code' => $data['contract_code'],
            'contract_type' => $data['contract_type'],
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'salary' => $data['salary'],
            'description' => $data['note'] ?? $oldContract['description'],
            'id' => $id
        ]);

        $this->db->commit();

        return true;

    } catch (Exception $e) {
        if ($this->db->inTransaction()) {
            $this->db->rollBack();
        }

        throw $e;
    }
}

// Lấy lịch sử gia hạn của một hợp đồng
public function getRenewalHistory($contractId)
{
    $stmt = $this->db->prepare("
        SELECT
            cr.*,
            u.full_name AS renewed_by_name
        FROM contract_renewals cr
        LEFT JOIN users u ON cr.renewed_by = u.id
        WHERE cr.contract_id = :contract_id
        ORDER BY cr.created_at DESC
    ");

    $stmt->execute([
        'contract_id' => $contractId
    ]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

}

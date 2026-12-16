
<?php

class Department
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    // Lấy danh sách phòng ban
    public function getAll()
    {
        $sql = "SELECT * FROM departments ORDER BY id DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Lấy phòng ban theo ID
    public function getById($id)
    {
        $sql = "SELECT * FROM departments WHERE id = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);

        return $stmt->fetch();
    }

    // Đếm số phòng ban
    public function countAll()
    {
        $sql = "SELECT COUNT(*) FROM departments";

        return $this->db->query($sql)->fetchColumn();
    }

    public function codeExists($code, $excludeId = null)
    {
        $sql = "SELECT id FROM departments WHERE department_code = :code";
        $params = ['code' => $code];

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
            INSERT INTO departments (department_code, department_name, description)
            VALUES (:department_code, :department_name, :description)
        ");

        return $stmt->execute([
            'department_code' => $data['department_code'],
            'department_name' => $data['department_name'],
            'description' => $data['description'] ?? null
        ]);
    }

    public function update($id, $data)
    {
        $stmt = $this->db->prepare("
            UPDATE departments
            SET department_code = :department_code,
                department_name = :department_name,
                description = :description
            WHERE id = :id
        ");

        return $stmt->execute([
            'id' => $id,
            'department_code' => $data['department_code'],
            'department_name' => $data['department_name'],
            'description' => $data['description'] ?? null
        ]);
    }

    public function hasEmployees($id)
    {
        $stmt = $this->db->prepare("SELECT 1 FROM employees WHERE department_id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        return $stmt->fetchColumn() !== false;
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM departments WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}

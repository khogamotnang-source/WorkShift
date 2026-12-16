<?php

class Position
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    // Lấy danh sách chức vụ
    public function getAll()
    {
        $sql = "SELECT * FROM positions ORDER BY id ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Lấy chức vụ theo ID
    public function getById($id)
    {
        $sql = "SELECT * FROM positions WHERE id = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);

        return $stmt->fetch();
    }

    public function nameExists($name, $excludeId = null)
    {
        $sql = "SELECT id FROM positions WHERE position_name = :name";
        $params = ['name' => $name];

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
            INSERT INTO positions (position_name, description)
            VALUES (:position_name, :description)
        ");

        return $stmt->execute([
            'position_name' => $data['position_name'],
            'description' => $data['description'] ?? null
        ]);
    }

    public function update($id, $data)
    {
        $stmt = $this->db->prepare("
            UPDATE positions
            SET position_name = :position_name,
                description = :description
            WHERE id = :id
        ");

        return $stmt->execute([
            'id' => $id,
            'position_name' => $data['position_name'],
            'description' => $data['description'] ?? null
        ]);
    }

    public function hasEmployees($id)
    {
        $stmt = $this->db->prepare("SELECT 1 FROM employees WHERE position_id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        return $stmt->fetchColumn() !== false;
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM positions WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}

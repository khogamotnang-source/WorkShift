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
}

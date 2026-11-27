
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
}

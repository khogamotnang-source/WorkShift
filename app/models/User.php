
<?php

require_once ROOT_PATH . '/app/core/Database.php';

class User
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connect();
        $this->ensureInitialPasswordColumn();
    }

    private function ensureInitialPasswordColumn()
    {
        try {
            $col = $this->db->query("SHOW COLUMNS FROM users LIKE 'initial_password'")->fetch();
            if (!$col) {
                $this->db->exec("ALTER TABLE users ADD COLUMN initial_password VARCHAR(100) NULL DEFAULT NULL AFTER password");
            }
        } catch (Throwable $e) {
            // Bỏ qua nếu không thể kiểm tra cột
        }
    }

    // ==============================
    // ĐĂNG NHẬP
    // ==============================

    public function findByEmail($email)
    {
        $sql = "SELECT * FROM users WHERE email = :email LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':email' => $email]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateLastLogin($id)
    {
        $sql = "UPDATE users
                SET last_login = NOW()
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    // ==============================
    // DANH SÁCH TÀI KHOẢN
    // ==============================

    public function getAll($keyword = '')
    {
        $sql = "SELECT
                    u.id,
                    u.employee_id,
                    u.full_name,
                    u.email,
                    u.initial_password,
                    u.role,
                    u.status,
                    u.last_login,
                    e.employee_code
                FROM users u
                LEFT JOIN employees e ON u.employee_id = e.id";

        $params = [];

        // Mỗi placeholder dùng tên riêng vì PDO tắt emulate prepares
        if ($keyword !== '') {
            $sql .= " WHERE u.full_name LIKE :name
                      OR u.email LIKE :email
                      OR e.employee_code LIKE :code";

            $search = '%' . $keyword . '%';

            $params[':name'] = $search;
            $params[':email'] = $search;
            $params[':code'] = $search;
        }

        $sql .= " ORDER BY u.id DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ==============================
    // LẤY TÀI KHOẢN THEO ID
    // ==============================

    public function getById($id)
    {
        $sql = "SELECT * FROM users WHERE id = :id LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // ==============================
    // NHÂN VIÊN CHƯA CÓ TÀI KHOẢN
    // ==============================

    public function getEmployeesWithoutAccount()
    {
        $sql = "SELECT
                    e.id,
                    e.employee_code,
                    e.full_name,
                    e.email
                FROM employees e
                LEFT JOIN users u ON e.id = u.employee_id
                WHERE u.id IS NULL
                  AND e.employment_status <> 'resigned'
                ORDER BY e.id DESC";

        $stmt = $this->db->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ==============================
    // KIỂM TRA EMAIL ĐÃ TỒN TẠI
    // ==============================

    public function emailExists($email, $excludeId = null)
    {
        $sql = "SELECT id FROM users WHERE email = :email";
        $params = [':email' => $email];

        if ($excludeId !== null) {
            $sql .= " AND id <> :exclude_id";
            $params[':exclude_id'] = (int)$excludeId;
        }

        $sql .= " LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetch(PDO::FETCH_ASSOC) !== false;
    }

    // ==============================
    // TẠO TÀI KHOẢN
    // ==============================

    public function create($data)
    {
        $sql = "INSERT INTO users (
                    employee_id,
                    full_name,
                    email,
                    password,
                    initial_password,
                    role,
                    status
                ) VALUES (
                    :employee_id,
                    :full_name,
                    :email,
                    :password,
                    :initial_password,
                    :role,
                    'active'
                )";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':employee_id' => $data['employee_id'],
            ':full_name' => $data['full_name'],
            ':email' => $data['email'],
            ':password' => password_hash($data['password'], PASSWORD_DEFAULT),
            ':initial_password' => $data['initial_password'] ?? null,
            ':role' => $data['role']
        ]);
    }

    // ==============================
    // CẬP NHẬT VAI TRÒ
    // ==============================

    public function updateRole($id, $role)
    {
        $sql = "UPDATE users
                SET role = :role
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':role' => $role,
            ':id' => $id
        ]);
    }

    // ==============================
    // KHÓA / MỞ KHÓA TÀI KHOẢN
    // ==============================

    public function updateStatus($id, $status)
    {
        $sql = "UPDATE users
                SET status = :status
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':status' => $status,
            ':id' => $id
        ]);
    }

    // ==============================
    // ĐẶT LẠI MẬT KHẨU
    // ==============================

    public function updatePassword($id, $newPassword)
    {
        $sql = "UPDATE users
                SET password = :password,
                    initial_password = NULL
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':password' => password_hash($newPassword, PASSWORD_DEFAULT),
            ':id' => $id
        ]);
    }

    public function updateOwnProfile($userId, $fullName, $email)
    {
        $stmt = $this->db->prepare("
            UPDATE users
            SET full_name = :full_name,
                email = :email
            WHERE id = :id
        ");
        return $stmt->execute([
            ':full_name' => $fullName,
            ':email' => $email,
            ':id' => (int)$userId,
        ]);
    }
}

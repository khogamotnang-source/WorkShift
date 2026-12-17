<?php

class ActivityLog
{
    /**
     * Ghi nhật ký hoạt động vào bảng activity_logs.
     */
    public static function record($action, $description = '', $userId = null)
    {
        try {
            $db = Database::connect();
            $uid = $userId ?? ($_SESSION['user_id'] ?? null);
            $stmt = $db->prepare("
                INSERT INTO activity_logs (user_id, action, description)
                VALUES (:user_id, :action, :description)
            ");
            $stmt->execute([
                'user_id' => $uid ? (int)$uid : null,
                'action' => mb_substr((string)$action, 0, 255, 'UTF-8'),
                'description' => (string)$description,
            ]);
        } catch (Throwable $e) {
            // Không làm gián đoạn nghiệp vụ chính nếu ghi log gặp lỗi
        }
    }

    /**
     * Lấy danh sách nhật ký hoạt động có lọc và phân trang.
     */
    public function getLogs($filters = [], $limit = 30, $offset = 0)
    {
        $db = Database::connect();
        $where = [];
        $params = [];

        if (!empty($filters['keyword'])) {
            $where[] = "(al.action LIKE :kw OR al.description LIKE :kw OR u.full_name LIKE :kw OR u.email LIKE :kw)";
            $params['kw'] = '%' . $filters['keyword'] . '%';
        }

        if (!empty($filters['user_id'])) {
            $where[] = "al.user_id = :user_id";
            $params['user_id'] = (int)$filters['user_id'];
        }

        if (!empty($filters['date'])) {
            $where[] = "DATE(al.created_at) = :log_date";
            $params['log_date'] = $filters['date'];
        }

        $whereSql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';

        $sql = "
            SELECT
                al.id,
                al.user_id,
                al.action,
                al.description,
                al.created_at,
                u.full_name,
                u.email,
                u.role
            FROM activity_logs al
            LEFT JOIN users u ON u.id = al.user_id
            {$whereSql}
            ORDER BY al.created_at DESC, al.id DESC
            LIMIT :limit OFFSET :offset
        ";

        $stmt = $db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue(':' . $key, $value);
        }
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countLogs($filters = [])
    {
        $db = Database::connect();
        $where = [];
        $params = [];

        if (!empty($filters['keyword'])) {
            $where[] = "(al.action LIKE :kw OR al.description LIKE :kw OR u.full_name LIKE :kw OR u.email LIKE :kw)";
            $params['kw'] = '%' . $filters['keyword'] . '%';
        }

        if (!empty($filters['user_id'])) {
            $where[] = "al.user_id = :user_id";
            $params['user_id'] = (int)$filters['user_id'];
        }

        if (!empty($filters['date'])) {
            $where[] = "DATE(al.created_at) = :log_date";
            $params['log_date'] = $filters['date'];
        }

        $whereSql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';

        $stmt = $db->prepare("
            SELECT COUNT(*)
            FROM activity_logs al
            LEFT JOIN users u ON u.id = al.user_id
            {$whereSql}
        ");
        $stmt->execute($params);

        return (int)$stmt->fetchColumn();
    }

    public function getRecentLogs($limit = 8)
    {
        return $this->getLogs([], $limit, 0);
    }
}

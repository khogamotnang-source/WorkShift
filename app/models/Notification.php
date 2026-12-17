<?php

class Notification
{
    public static function send($userId, $title, $message, $link = null)
    {
        try {
            if ((int)$userId <= 0) {
                return false;
            }

            $db = Database::connect();
            $stmt = $db->prepare("
                INSERT INTO notifications (user_id, title, message, link, is_read)
                VALUES (:user_id, :title, :message, :link, 0)
            ");
            return $stmt->execute([
                'user_id' => (int)$userId,
                'title' => mb_substr((string)$title, 0, 200, 'UTF-8'),
                'message' => (string)$message,
                'link' => $link,
            ]);
        } catch (Throwable $e) {
            return false;
        }
    }

    public static function sendToEmployee($employeeId, $title, $message, $link = null)
    {
        try {
            if ((int)$employeeId <= 0) {
                return false;
            }

            $db = Database::connect();
            $stmt = $db->prepare("
                SELECT id FROM users
                WHERE employee_id = :employee_id AND status = 'active'
                LIMIT 1
            ");
            $stmt->execute(['employee_id' => (int)$employeeId]);
            $userId = (int)$stmt->fetchColumn();

            if ($userId > 0) {
                return self::send($userId, $title, $message, $link);
            }
            return false;
        } catch (Throwable $e) {
            return false;
        }
    }

    public static function sendToApprovers($title, $message, $link = null, $departmentId = null)
    {
        try {
            $db = Database::connect();
            $sql = "
                SELECT DISTINCT u.id
                FROM users u
                LEFT JOIN employees e ON e.id = u.employee_id
                WHERE u.status = 'active'
                  AND (
                      u.role IN ('admin', 'hr')
                      OR (u.role = 'manager' AND :dept_id > 0 AND e.department_id = :dept_id)
                  )
            ";
            $stmt = $db->prepare($sql);
            $stmt->execute(['dept_id' => (int)$departmentId]);
            $userIds = $stmt->fetchAll(PDO::FETCH_COLUMN);

            foreach ($userIds as $uid) {
                if ((int)$uid !== (int)($_SESSION['user_id'] ?? 0)) {
                    self::send((int)$uid, $title, $message, $link);
                }
            }
            return true;
        } catch (Throwable $e) {
            return false;
        }
    }

    /**
     * Gửi thông báo đến tất cả tài khoản đang hoạt động thuộc danh sách vai trò.
     */
    public static function sendToRoles(array $roles, $title, $message, $link = null)
    {
        try {
            $roles = array_values(array_filter($roles, 'is_string'));
            if (empty($roles)) {
                return false;
            }

            $db = Database::connect();
            $placeholders = implode(', ', array_fill(0, count($roles), '?'));
            $stmt = $db->prepare("
                SELECT id FROM users
                WHERE status = 'active' AND role IN ($placeholders)
            ");
            $stmt->execute($roles);
            $userIds = $stmt->fetchAll(PDO::FETCH_COLUMN);

            foreach ($userIds as $uid) {
                self::send((int)$uid, $title, $message, $link);
            }
            return true;
        } catch (Throwable $e) {
            return false;
        }
    }

    public function getByUser($userId, $limit = 12)
    {
        $db = Database::connect();
        $stmt = $db->prepare("
            SELECT id, title, message, link, is_read, created_at
            FROM notifications
            WHERE user_id = :user_id
            ORDER BY is_read ASC, created_at DESC, id DESC
            LIMIT :limit
        ");
        $stmt->bindValue(':user_id', (int)$userId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countUnread($userId)
    {
        $db = Database::connect();
        $stmt = $db->prepare("
            SELECT COUNT(*)
            FROM notifications
            WHERE user_id = :user_id AND is_read = 0
        ");
        $stmt->execute(['user_id' => (int)$userId]);

        return (int)$stmt->fetchColumn();
    }

    public function findByIdAndUser($id, $userId)
    {
        $db = Database::connect();
        $stmt = $db->prepare("
            SELECT * FROM notifications
            WHERE id = :id AND user_id = :user_id
            LIMIT 1
        ");
        $stmt->execute([
            'id' => (int)$id,
            'user_id' => (int)$userId,
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function markAsRead($id, $userId)
    {
        $db = Database::connect();
        $stmt = $db->prepare("
            UPDATE notifications
            SET is_read = 1
            WHERE id = :id AND user_id = :user_id
        ");
        return $stmt->execute([
            'id' => (int)$id,
            'user_id' => (int)$userId,
        ]);
    }

    public function markAllAsRead($userId)
    {
        $db = Database::connect();
        $stmt = $db->prepare("
            UPDATE notifications
            SET is_read = 1
            WHERE user_id = :user_id AND is_read = 0
        ");
        return $stmt->execute(['user_id' => (int)$userId]);
    }
}

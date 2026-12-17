<?php

class NotificationController extends Controller
{
    public function read()
    {
        $userId = (int)($_SESSION['user_id'] ?? 0);
        $id = (int)($_GET['id'] ?? 0);

        if ($userId <= 0 || $id <= 0) {
            $this->redirect('/?page=dashboard');
            return;
        }

        $notificationModel = $this->model('Notification');
        $item = $notificationModel->findByIdAndUser($id, $userId);

        if ($item) {
            $notificationModel->markAsRead($id, $userId);
            if (!empty($item['link']) && str_starts_with($item['link'], '/?')) {
                $this->redirect($item['link']);
                return;
            }
        }

        $this->redirect('/?page=dashboard');
    }

    public function markAllRead()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Phương thức không được hỗ trợ.');
        }

        $userId = (int)($_SESSION['user_id'] ?? 0);
        if ($userId > 0) {
            $this->model('Notification')->markAllAsRead($userId);
        }

        $redirectTo = $_POST['redirect_to'] ?? '/?page=dashboard';
        if (!is_string($redirectTo) || !str_starts_with($redirectTo, '/?')) {
            $redirectTo = '/?page=dashboard';
        }
        $this->redirect($redirectTo);
    }
}

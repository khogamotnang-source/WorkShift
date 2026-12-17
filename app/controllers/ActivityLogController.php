<?php

class ActivityLogController extends Controller
{
    public function index()
    {
        $logModel = $this->model('ActivityLog');
        $userModel = $this->model('User');

        $filters = [
            'keyword' => trim($_GET['keyword'] ?? ''),
            'user_id' => trim($_GET['user_id'] ?? ''),
            'date' => trim($_GET['date'] ?? ''),
        ];

        $perPage = 25;
        $currentPage = max(1, (int)($_GET['p'] ?? 1));
        $totalRecords = $logModel->countLogs($filters);
        $totalPages = max(1, (int)ceil($totalRecords / $perPage));
        if ($currentPage > $totalPages) {
            $currentPage = $totalPages;
        }
        $offset = ($currentPage - 1) * $perPage;

        $logs = $logModel->getLogs($filters, $perPage, $offset);
        $users = $userModel->getAll();

        $this->view('activity-logs/index', [
            'logs' => $logs,
            'users' => $users,
            'filters' => $filters,
            'currentPage' => $currentPage,
            'totalPages' => $totalPages,
            'totalRecords' => $totalRecords,
        ]);
    }
}

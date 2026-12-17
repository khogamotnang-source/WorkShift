<?php
$filters = $filters ?? [];
$roleLabels = [
    'admin' => ['Admin', 'badge-danger'],
    'hr' => ['HR', 'badge-info'],
    'manager' => ['Quản lý', 'badge-warning'],
    'employee' => ['Nhân viên', 'badge-success'],
];
?>

<div class="page-heading">
    <div>
        <h1>Nhật ký hoạt động</h1>
        <p>Theo dõi lịch sử thao tác và kiểm toán hệ thống (Audit Trail).</p>
    </div>

    <div class="today">
        <i class="fa-solid fa-shield-halved"></i>
        Tổng: <?= number_format((int)($totalRecords ?? 0)) ?> bản ghi
    </div>
</div>

<div class="content-card" style="margin-bottom: 20px;">
    <form method="get" action="<?= BASE_URL ?>/" class="filter-bar">
        <input type="hidden" name="page" value="activity-logs">

        <div class="filter-group">
            <label for="keyword">Từ khóa tìm kiếm</label>
            <input type="text"
                   id="keyword"
                   name="keyword"
                   value="<?= htmlspecialchars($filters['keyword'] ?? '') ?>"
                   placeholder="Hành động, mô tả, tên, email...">
        </div>

        <div class="filter-group">
            <label for="user_id">Người thực hiện</label>
            <select id="user_id" name="user_id">
                <option value="">Tất cả tài khoản</option>
                <?php foreach (($users ?? []) as $u): ?>
                    <option value="<?= (int)$u['id'] ?>"
                        <?= ((string)($filters['user_id'] ?? '') === (string)$u['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($u['full_name']) ?> (<?= htmlspecialchars($u['email']) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="filter-group">
            <label for="date">Ngày thực hiện</label>
            <input type="date"
                   id="date"
                   name="date"
                   value="<?= htmlspecialchars($filters['date'] ?? '') ?>">
        </div>

        <div class="filter-actions">
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-filter"></i> Lọc dữ liệu
            </button>
            <a href="<?= BASE_URL ?>/?page=activity-logs" class="btn btn-secondary">
                <i class="fa-solid fa-rotate-left"></i> Đặt lại
            </a>
        </div>
    </form>
</div>

<div class="content-card">
    <div class="table-header">
        <div>
            <h3>Lịch sử thao tác hệ thống</h3>
            <p>Hiển thị mới nhất trước · Trang <?= (int)($currentPage ?? 1) ?> / <?= (int)($totalPages ?? 1) ?></p>
        </div>
    </div>

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 155px;">Thời gian</th>
                    <th style="width: 220px;">Người thực hiện</th>
                    <th style="width: 110px;">Vai trò</th>
                    <th style="width: 210px;">Hành động</th>
                    <th>Chi tiết</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($logs)): ?>
                    <tr>
                        <td colspan="5" style="text-align:center; padding: 36px; color: #64748b;">
                            <i class="fa-regular fa-folder-open" style="font-size: 24px; display:block; margin-bottom:8px;"></i>
                            Chưa có bản ghi nhật ký nào phù hợp.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($logs as $log): ?>
                        <?php
                        $r = $log['role'] ?? '';
                        $roleBadge = $roleLabels[$r] ?? [($r ?: 'System'), 'badge-info'];
                        ?>
                        <tr>
                            <td style="white-space: nowrap; color: #475569; font-size: 13px;">
                                <div><strong><?= date('d/m/Y', strtotime($log['created_at'])) ?></strong></div>
                                <div style="font-size: 12px; color: #94a3b8;"><?= date('H:i:s', strtotime($log['created_at'])) ?></div>
                            </td>
                            <td>
                                <strong><?= htmlspecialchars($log['full_name'] ?? 'Hệ thống') ?></strong>
                                <?php if (!empty($log['email'])): ?>
                                    <div style="font-size: 12px; color: #64748b;">
                                        <?= htmlspecialchars($log['email']) ?>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge <?= $roleBadge[1] ?>">
                                    <?= htmlspecialchars($roleBadge[0]) ?>
                                </span>
                            </td>
                            <td><strong><?= htmlspecialchars($log['action']) ?></strong></td>
                            <td style="color: #334155; line-height: 1.45;"><?= htmlspecialchars($log['description'] ?? '') ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if (($totalPages ?? 1) > 1): ?>
        <div class="pagination" style="margin-top: 18px; display:flex; gap:6px; justify-content:flex-end; flex-wrap:wrap;">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <?php
                $query = http_build_query([
                    'page' => 'activity-logs',
                    'keyword' => $filters['keyword'] ?? '',
                    'user_id' => $filters['user_id'] ?? '',
                    'date' => $filters['date'] ?? '',
                    'p' => $i,
                ]);
                ?>
                <a href="<?= BASE_URL ?>/?<?= $query ?>"
                   class="btn <?= $i === ($currentPage ?? 1) ? 'btn-primary' : 'btn-secondary' ?>"
                   style="padding: 6px 12px; min-width: 36px;">
                    <?= $i ?>
                </a>
            <?php endfor; ?>
        </div>
    <?php endif; ?>
</div>

<?php
$filters = $filters ?? [];
$roleLabels = [
    'admin' => 'Admin',
    'hr' => 'HR',
    'manager' => 'Quản lý',
    'employee' => 'Nhân viên',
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
            <label for="keyword">Từ khóa</label>
            <input type="text"
                   id="keyword"
                   name="keyword"
                   value="<?= htmlspecialchars($filters['keyword'] ?? '') ?>"
                   placeholder="Hành động, mô tả, tên người dùng...">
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
            <label for="date">Ngày</label>
            <input type="date"
                   id="date"
                   name="date"
                   value="<?= htmlspecialchars($filters['date'] ?? '') ?>">
        </div>

        <div class="filter-actions">
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-filter"></i> Lọc
            </button>
            <a href="<?= BASE_URL ?>/?page=activity-logs" class="btn btn-secondary">
                Đặt lại
            </a>
        </div>
    </form>
</div>

<div class="content-card">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Thời gian</th>
                    <th>Người thực hiện</th>
                    <th>Vai trò</th>
                    <th>Hành động</th>
                    <th>Chi tiết</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($logs)): ?>
                    <tr>
                        <td colspan="5" style="text-align:center; padding: 28px; color: var(--text-muted);">
                            Chưa có bản ghi nhật ký nào phù hợp.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($logs as $log): ?>
                        <tr>
                            <td style="white-space: nowrap;">
                                <?= date('d/m/Y H:i:s', strtotime($log['created_at'])) ?>
                            </td>
                            <td>
                                <strong><?= htmlspecialchars($log['full_name'] ?? 'Hệ thống') ?></strong>
                                <?php if (!empty($log['email'])): ?>
                                    <div style="font-size: 12px; color: var(--text-muted);">
                                        <?= htmlspecialchars($log['email']) ?>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php $r = $log['role'] ?? ''; ?>
                                <span class="badge badge-info">
                                    <?= htmlspecialchars($roleLabels[$r] ?? ($r ?: 'System')) ?>
                                </span>
                            </td>
                            <td><strong><?= htmlspecialchars($log['action']) ?></strong></td>
                            <td><?= htmlspecialchars($log['description'] ?? '') ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if (($totalPages ?? 1) > 1): ?>
        <div class="pagination" style="margin-top: 16px; display:flex; gap:8px; justify-content:flex-end; flex-wrap:wrap;">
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
                   style="padding: 6px 12px;">
                    <?= $i ?>
                </a>
            <?php endfor; ?>
        </div>
    <?php endif; ?>
</div>

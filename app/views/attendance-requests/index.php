<?php
$statusFilter = $statusFilter ?? '';
$typeFilter = $typeFilter ?? '';
$statusLabels = [
    'pending' => ['Chờ duyệt', 'badge-warning'],
    'approved' => ['Đã duyệt', 'badge-success'],
    'rejected' => ['Từ chối', 'badge-danger'],
];
?>

<div class="page-heading">
    <div>
        <h1>Quản lý giải trình & Tăng ca (OT)</h1>
        <p>Phê duyệt đơn giải trình quên chấm công và đăng ký làm thêm giờ của nhân viên.</p>
    </div>
</div>

<?php if (!empty($_SESSION['success'])): ?>
    <div class="alert alert-success"><?= htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></div>
<?php endif; ?>
<?php if (!empty($_SESSION['error'])): ?>
    <div class="alert alert-error"><?= htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
<?php endif; ?>

<div class="content-card" style="margin-bottom: 20px;">
    <form method="get" action="<?= BASE_URL ?>/" class="filter-bar">
        <input type="hidden" name="page" value="attendance-requests">

        <div class="filter-group">
            <label for="type">Loại đơn</label>
            <select id="type" name="type">
                <option value="">Tất cả loại đơn</option>
                <option value="correction" <?= $typeFilter === 'correction' ? 'selected' : '' ?>>Giải trình chấm công</option>
                <option value="overtime" <?= $typeFilter === 'overtime' ? 'selected' : '' ?>>Đăng ký tăng ca (OT)</option>
            </select>
        </div>

        <div class="filter-group">
            <label for="status">Trạng thái</label>
            <select id="status" name="status">
                <option value="">Tất cả trạng thái</option>
                <option value="pending" <?= $statusFilter === 'pending' ? 'selected' : '' ?>>Chờ duyệt</option>
                <option value="approved" <?= $statusFilter === 'approved' ? 'selected' : '' ?>>Đã duyệt</option>
                <option value="rejected" <?= $statusFilter === 'rejected' ? 'selected' : '' ?>>Từ chối</option>
            </select>
        </div>

        <div class="filter-actions">
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-filter"></i> Lọc
            </button>
            <a href="<?= BASE_URL ?>/?page=attendance-requests" class="btn btn-secondary">Đặt lại</a>
        </div>
    </form>
</div>

<div class="content-card">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Nhân viên</th>
                    <th>Phòng ban</th>
                    <th>Loại đơn</th>
                    <th>Ngày</th>
                    <th>Chi tiết giờ</th>
                    <th>Lý do</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($requests)): ?>
                    <tr>
                        <td colspan="8" style="text-align:center; padding: 28px; color: var(--text-muted);">
                            Không có đơn giải trình hoặc tăng ca nào.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($requests as $req): ?>
                        <?php
                        $isOt = ($req['request_type'] === 'overtime');
                        $st = $statusLabels[$req['status']] ?? ['Không rõ', 'badge-info'];
                        ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($req['employee_name']) ?></strong>
                                <div style="font-size: 12px; color: var(--text-muted);">
                                    <?= htmlspecialchars($req['employee_code'] ?? '') ?>
                                </div>
                            </td>
                            <td><?= htmlspecialchars($req['department_name'] ?? '—') ?></td>
                            <td>
                                <span class="badge <?= $isOt ? 'badge-info' : 'badge-warning' ?>">
                                    <?= $isOt ? 'Tăng ca (OT)' : 'Giải trình công' ?>
                                </span>
                            </td>
                            <td style="white-space: nowrap;"><?= date('d/m/Y', strtotime($req['work_date'])) ?></td>
                            <td style="white-space: nowrap;">
                                <?php if ($isOt): ?>
                                    <strong>+<?= number_format((float)$req['overtime_hours'], 1) ?> giờ</strong>
                                <?php else: ?>
                                    <?= htmlspecialchars(substr((string)$req['check_in'], 0, 5)) ?> -
                                    <?= htmlspecialchars(substr((string)$req['check_out'], 0, 5)) ?>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($req['reason']) ?></td>
                            <td>
                                <span class="badge <?= $st[1] ?>"><?= $st[0] ?></span>
                                <?php if (!empty($req['approver_name']) && $req['status'] !== 'pending'): ?>
                                    <div style="font-size: 11px; color: var(--text-muted); margin-top: 3px;">
                                        Bởi: <?= htmlspecialchars($req['approver_name']) ?>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($req['status'] === 'pending'): ?>
                                    <div style="display:flex; gap:6px;">
                                        <form method="post" action="<?= BASE_URL ?>/?page=attendance-requests&action=updateStatus" style="margin:0;">
                                            <input type="hidden" name="id" value="<?= (int)$req['id'] ?>">
                                            <input type="hidden" name="status" value="approved">
                                            <button type="submit" class="btn btn-success" style="padding: 6px 10px; font-size: 12px;">
                                                Duyệt
                                            </button>
                                        </form>
                                        <form method="post" action="<?= BASE_URL ?>/?page=attendance-requests&action=updateStatus" style="margin:0;">
                                            <input type="hidden" name="id" value="<?= (int)$req['id'] ?>">
                                            <input type="hidden" name="status" value="rejected">
                                            <button type="submit" class="btn btn-danger" style="padding: 6px 10px; font-size: 12px;">
                                                Từ chối
                                            </button>
                                        </form>
                                    </div>
                                <?php else: ?>
                                    <span style="color: var(--text-muted); font-size: 12px;">Đã xử lý</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

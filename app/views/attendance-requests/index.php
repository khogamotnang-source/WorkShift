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
        <h1>Quản lý giải trình &amp; Tăng ca (OT)</h1>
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
        <table class="data-table" style="width: 100%; table-layout: auto;">
            <thead>
                <tr>
                    <th style="width: 22%;">Nhân viên</th>
                    <th style="width: 20%;">Loại đơn &amp; Thời gian</th>
                    <th style="width: 28%;">Lý do</th>
                    <th style="width: 14%;">Trạng thái</th>
                    <th style="width: 16%; text-align: right;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($requests)): ?>
                    <tr>
                        <td colspan="5" style="text-align:center; padding: 28px; color: #64748b;">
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
                                <div style="font-size: 12px; color: #64748b; margin-top: 2px;">
                                    <?= htmlspecialchars($req['employee_code'] ?? '') ?>
                                    <?php if (!empty($req['department_name'])): ?>
                                        · <?= htmlspecialchars($req['department_name']) ?>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <div>
                                    <span class="badge <?= $isOt ? 'badge-info' : 'badge-warning' ?>">
                                        <?= $isOt ? 'Tăng ca (OT)' : 'Giải trình công' ?>
                                    </span>
                                </div>
                                <div style="font-size: 12px; color: #334155; margin-top: 4px; font-weight: 500;">
                                    <?= date('d/m/Y', strtotime($req['work_date'])) ?> ·
                                    <?php if ($isOt): ?>
                                        <strong>+<?= number_format((float)$req['overtime_hours'], 1) ?> giờ</strong>
                                    <?php else: ?>
                                        <?= htmlspecialchars(substr((string)$req['check_in'], 0, 5)) ?>–<?= htmlspecialchars(substr((string)$req['check_out'], 0, 5)) ?>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td style="white-space: normal; word-break: break-word; line-height: 1.45; color: #334155; font-size: 13px;">
                                <?= htmlspecialchars($req['reason']) ?>
                            </td>
                            <td>
                                <span class="badge <?= $st[1] ?>"><?= $st[0] ?></span>
                                <?php if (!empty($req['approver_name']) && $req['status'] !== 'pending'): ?>
                                    <div style="font-size: 11px; color: #64748b; margin-top: 3px;">
                                        Bởi: <?= htmlspecialchars($req['approver_name']) ?>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td style="text-align: right;">
                                <?php if ($req['status'] === 'pending'): ?>
                                    <div style="display:inline-flex; gap:6px; justify-content: flex-end; flex-wrap: wrap;">
                                        <form method="post" action="<?= BASE_URL ?>/?page=attendance-requests&action=updateStatus" style="margin:0;">
                                            <input type="hidden" name="id" value="<?= (int)$req['id'] ?>">
                                            <input type="hidden" name="status" value="approved">
                                            <button type="submit" class="btn btn-success" style="padding: 6px 10px; font-size: 12px;" title="Duyệt đơn">
                                                <i class="fa-solid fa-check"></i> Duyệt
                                            </button>
                                        </form>
                                        <form method="post" action="<?= BASE_URL ?>/?page=attendance-requests&action=updateStatus" style="margin:0;">
                                            <input type="hidden" name="id" value="<?= (int)$req['id'] ?>">
                                            <input type="hidden" name="status" value="rejected">
                                            <button type="submit" class="btn btn-danger" style="padding: 6px 10px; font-size: 12px;" title="Từ chối đơn">
                                                <i class="fa-solid fa-xmark"></i> Từ chối
                                            </button>
                                        </form>
                                    </div>
                                <?php else: ?>
                                    <span style="color: #94a3b8; font-size: 12px;">Đã xử lý</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

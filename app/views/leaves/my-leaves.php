<div class="page-heading">
    <div>
        <h1>Đơn nghỉ phép của tôi</h1>
        <p>Theo dõi trạng thái và hủy đơn đang chờ duyệt</p>
    </div>

    <a href="<?= BASE_URL ?>/?page=leaves&action=create" class="btn-primary">
        <i class="fa-solid fa-plus"></i>
        Gửi đơn mới
    </a>
</div>

<div class="content-card">

    <?php if (!empty($_SESSION['error'])): ?>
        <div class="login-error">
            <?= htmlspecialchars($_SESSION['error']) ?>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <?php if (!empty($_SESSION['success'])): ?>
        <div class="status-active" style="padding:10px 14px; margin-bottom:16px; border-radius:6px; display:block;">
            <?= htmlspecialchars($_SESSION['success']) ?>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <div style="margin-bottom:16px; padding:10px 14px; background:#f8fafc; border-radius:6px; border:1px solid #e2e8f0;">
        <strong>Quỹ phép năm <?= date('Y') ?>:</strong>
        <?= (int)($annualQuota ?? 12) ?> ngày |
        Đã dùng: <strong><?= (int)($usedDays ?? 0) ?></strong> ngày |
        Còn lại: <strong><?= (int)($remainingDays ?? 12) ?></strong> ngày
    </div>

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Từ ngày</th>
                    <th>Đến ngày</th>
                    <th>Số ngày</th>
                    <th>Lý do</th>
                    <th>Trạng thái</th>
                    <th>Người duyệt</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($leaveRequests)): ?>
                    <?php foreach ($leaveRequests as $request): ?>
                        <tr>
                            <td><?= htmlspecialchars($request['start_date']) ?></td>
                            <td><?= htmlspecialchars($request['end_date']) ?></td>
                            <td><strong><?= (int)($request['leave_days'] ?? 0) ?> ngày</strong></td>
                            <td><?= htmlspecialchars($request['reason'] ?? '') ?></td>
                            <td>
                                <?php if ($request['status'] === 'pending'): ?>
                                    <span class="status-badge status-pending">Chờ duyệt</span>
                                <?php elseif ($request['status'] === 'approved'): ?>
                                    <span class="status-badge status-active">Đã duyệt</span>
                                <?php else: ?>
                                    <span class="status-badge status-inactive">Từ chối</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($request['approver_name'] ?? '—') ?></td>
                            <td>
                                <?php if ($request['status'] === 'pending'): ?>
                                    <form method="POST"
                                          action="<?= BASE_URL ?>/?page=leaves&action=cancel"
                                          onsubmit="return confirm('Bạn có chắc muốn hủy đơn nghỉ phép này?');">
                                        <input type="hidden" name="id" value="<?= (int)$request['id'] ?>">
                                        <button type="submit" class="btn-secondary">Hủy đơn</button>
                                    </form>
                                <?php else: ?>
                                    <span>—</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="text-align:center; padding:24px;">
                            Bạn chưa gửi đơn nghỉ phép nào.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

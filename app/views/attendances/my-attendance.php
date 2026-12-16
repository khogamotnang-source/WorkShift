<div class="page-heading">
    <div>
        <h1>Chấm công của tôi</h1>
        <p>Tự Check-in / Check-out hôm nay và theo dõi bảng công cá nhân</p>
    </div>

    <div class="today">
        <i class="fa-regular fa-calendar"></i>
        <?= date('d/m/Y') ?>
    </div>
</div>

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

<div class="content-card" style="margin-bottom:20px;">
    <div class="section-heading">
        <div>
            <h3>Chấm công hôm nay (<?= date('d/m/Y') ?>)</h3>
            <?php if (!empty($todayShift)): ?>
                <p>
                    Ca được phân: <strong><?= htmlspecialchars($todayShift['shift_name']) ?></strong>
                    (<?= htmlspecialchars(substr($todayShift['start_time'], 0, 5) . ' - ' . substr($todayShift['end_time'], 0, 5)) ?>)
                </p>
            <?php else: ?>
                <p>Chưa có lịch phân ca riêng hôm nay.</p>
            <?php endif; ?>
        </div>

        <div>
            <?php if (empty($todayRecord)): ?>
                <form method="POST" action="<?= BASE_URL ?>/?page=attendances&action=checkIn">
                    <button type="submit" class="btn-primary">
                        <i class="fa-solid fa-right-to-bracket"></i>
                        Check-in ngay
                    </button>
                </form>
            <?php elseif (!empty($todayRecord['check_in']) && empty($todayRecord['check_out'])): ?>
                <form method="POST" action="<?= BASE_URL ?>/?page=attendances&action=checkOut">
                    <button type="submit" class="btn-success">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        Check-out ngay
                    </button>
                </form>
            <?php else: ?>
                <span class="status-badge status-active">Đã hoàn tất chấm công hôm nay</span>
            <?php endif; ?>
        </div>
    </div>

    <?php if (!empty($todayRecord)): ?>
        <p style="margin-top:8px;">
            Giờ vào: <strong><?= htmlspecialchars($todayRecord['check_in'] ?? '—') ?></strong> |
            Giờ ra: <strong><?= htmlspecialchars($todayRecord['check_out'] ?? 'Chưa check-out') ?></strong> |
            Ghi chú: <?= htmlspecialchars($todayRecord['note'] ?? '') ?>
        </p>
    <?php endif; ?>
</div>

<div class="content-card">
    <div class="section-heading">
        <h3>Bảng công tháng <?= (int)$month ?>/<?= (int)$year ?></h3>

        <form method="GET" action="<?= BASE_URL ?>/" class="filter-row">
            <input type="hidden" name="page" value="attendances">
            <input type="hidden" name="action" value="myAttendance">

            <select name="month">
                <?php for ($m = 1; $m <= 12; $m++): ?>
                    <option value="<?= $m ?>" <?= $m === (int)$month ? 'selected' : '' ?>>Tháng <?= $m ?></option>
                <?php endfor; ?>
            </select>

            <input type="number" name="year" value="<?= (int)$year ?>" min="2020" max="2100">
            <button type="submit" class="btn-secondary">Xem</button>
        </form>
    </div>

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Ngày</th>
                    <th>Giờ vào</th>
                    <th>Giờ ra</th>
                    <th>Trạng thái</th>
                    <th>Ghi chú</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $labels = [
                    'present' => 'Có mặt',
                    'late' => 'Đi muộn',
                    'half_day' => 'Làm nửa ngày',
                    'absent' => 'Vắng mặt',
                    'leave' => 'Nghỉ phép'
                ];
                ?>
                <?php if (!empty($records)): ?>
                    <?php foreach ($records as $item): ?>
                        <tr>
                            <td><strong><?= date('d/m/Y', strtotime($item['attendance_date'])) ?></strong></td>
                            <td><?= htmlspecialchars($item['check_in'] ?? '—') ?></td>
                            <td><?= htmlspecialchars($item['check_out'] ?? '—') ?></td>
                            <td><?= htmlspecialchars($labels[$item['status']] ?? $item['status']) ?></td>
                            <td><?= htmlspecialchars($item['note'] ?? '') ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align:center; padding:24px;">Chưa có dữ liệu chấm công trong tháng này.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

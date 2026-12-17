<?php
$month = (int)($month ?? date('n'));
$year = (int)($year ?? date('Y'));
$departmentFilter = (int)($departmentFilter ?? 0);
?>

<div class="page-heading">
    <div>
        <h1>Bảng công tổng hợp tháng <?= str_pad((string)$month, 2, '0', STR_PAD_LEFT) ?>/<?= $year ?></h1>
        <p>Tổng hợp ngày công, đi muộn, nghỉ phép, tổng giờ làm và giờ tăng ca (OT) đã duyệt.</p>
    </div>

    <div style="display:flex; gap:10px; flex-wrap:wrap;">
        <a href="<?= BASE_URL ?>/?page=attendances" class="btn btn-secondary">
            <i class="fa-solid fa-list"></i> Nhật ký chấm công ngày
        </a>
        <a href="<?= BASE_URL ?>/?page=attendances&action=exportSummary&month=<?= $month ?>&year=<?= $year ?>&department_id=<?= $departmentFilter ?>"
           class="btn btn-success">
            <i class="fa-solid fa-file-excel"></i> Xuất CSV
        </a>
    </div>
</div>

<div class="content-card" style="margin-bottom: 20px;">
    <form method="get" action="<?= BASE_URL ?>/" class="filter-bar">
        <input type="hidden" name="page" value="attendances">
        <input type="hidden" name="action" value="summary">

        <div class="filter-group">
            <label for="month">Tháng</label>
            <select id="month" name="month">
                <?php for ($m = 1; $m <= 12; $m++): ?>
                    <option value="<?= $m ?>" <?= $m === $month ? 'selected' : '' ?>>
                        Tháng <?= $m ?>
                    </option>
                <?php endfor; ?>
            </select>
        </div>

        <div class="filter-group">
            <label for="year">Năm</label>
            <select id="year" name="year">
                <?php for ($y = (int)date('Y') - 2; $y <= (int)date('Y') + 1; $y++): ?>
                    <option value="<?= $y ?>" <?= $y === $year ? 'selected' : '' ?>>
                        <?= $y ?>
                    </option>
                <?php endfor; ?>
            </select>
        </div>

        <?php if (empty($isManager)): ?>
            <div class="filter-group">
                <label for="department_id">Phòng ban</label>
                <select id="department_id" name="department_id">
                    <option value="0">Tất cả phòng ban</option>
                    <?php foreach (($departments ?? []) as $dept): ?>
                        <option value="<?= (int)$dept['id'] ?>" <?= $departmentFilter === (int)$dept['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($dept['department_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        <?php endif; ?>

        <div class="filter-actions">
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-filter"></i> Xem bảng công
            </button>
        </div>
    </form>
</div>

<div class="content-card">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Mã NV</th>
                    <th>Họ và tên</th>
                    <th>Phòng ban</th>
                    <th style="text-align:center;">Đúng giờ</th>
                    <th style="text-align:center;">Đi muộn</th>
                    <th style="text-align:center;">Nửa ngày</th>
                    <th style="text-align:center;">Nghỉ phép</th>
                    <th style="text-align:center;">Vắng mặt</th>
                    <th style="text-align:center;">Công quy đổi</th>
                    <th style="text-align:center;">Tổng giờ làm</th>
                    <th style="text-align:center;">OT đã duyệt</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($rows)): ?>
                    <tr>
                        <td colspan="11" style="text-align:center; padding: 28px; color: var(--text-muted);">
                            Chưa có dữ liệu nhân viên trong phạm vi lọc.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($rows as $r): ?>
                        <?php
                        $stdDays = (int)$r->present_days + (int)$r->late_days + ((int)$r->half_days * 0.5);
                        $workHours = round(((int)$r->total_work_minutes) / 60, 1);
                        ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($r->employee_code) ?></strong></td>
                            <td><?= htmlspecialchars($r->full_name) ?></td>
                            <td><?= htmlspecialchars($r->department_name) ?></td>
                            <td style="text-align:center;"><span class="badge badge-success"><?= (int)$r->present_days ?></span></td>
                            <td style="text-align:center;"><span class="badge badge-warning"><?= (int)$r->late_days ?></span></td>
                            <td style="text-align:center;"><?= (int)$r->half_days ?></td>
                            <td style="text-align:center;"><?= (int)$r->leave_days ?></td>
                            <td style="text-align:center;"><span class="badge badge-danger"><?= (int)$r->absent_days ?></span></td>
                            <td style="text-align:center;"><strong><?= number_format($stdDays, 1) ?></strong></td>
                            <td style="text-align:center;"><?= number_format($workHours, 1) ?>h</td>
                            <td style="text-align:center;">
                                <?php if ((float)$r->approved_ot_hours > 0): ?>
                                    <span class="badge badge-info">+<?= number_format((float)$r->approved_ot_hours, 1) ?>h</span>
                                <?php else: ?>
                                    0h
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
$dayNames = ['T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'CN'];
$todayStr = date('Y-m-d');
$currentUrl = '/?page=shifts&action=weekly&week=' . urlencode($monday) . '&department_id=' . (int)$departmentFilter;
?>

<div class="page-heading">
    <div>
        <h1>Lịch phân ca theo tuần</h1>
        <p>
            Tuần từ <strong><?= date('d/m/Y', strtotime($monday)) ?></strong>
            đến <strong><?= date('d/m/Y', strtotime($sunday)) ?></strong>
        </p>
    </div>

    <div style="display:flex; gap:10px; flex-wrap:wrap;">
        <a href="<?= BASE_URL ?>/?page=shifts" class="btn btn-secondary">
            <i class="fa-solid fa-list"></i> Danh sách &amp; Thiết lập ca
        </a>
    </div>
</div>

<?php if (!empty($_SESSION['error'])): ?>
    <div class="alert alert-error"><?= htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
<?php endif; ?>
<?php if (!empty($_SESSION['success'])): ?>
    <div class="alert alert-success"><?= htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></div>
<?php endif; ?>

<div class="content-card" style="margin-bottom: 20px;">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
        <div style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
            <a href="<?= BASE_URL ?>/?page=shifts&action=weekly&week=<?= urlencode($prevWeek) ?>&department_id=<?= (int)$departmentFilter ?>"
               class="btn btn-secondary">
                <i class="fa-solid fa-chevron-left"></i> Tuần trước
            </a>
            <a href="<?= BASE_URL ?>/?page=shifts&action=weekly&week=<?= date('Y-m-d') ?>&department_id=<?= (int)$departmentFilter ?>"
               class="btn btn-primary">
                Tuần hiện tại
            </a>
            <a href="<?= BASE_URL ?>/?page=shifts&action=weekly&week=<?= urlencode($nextWeek) ?>&department_id=<?= (int)$departmentFilter ?>"
               class="btn btn-secondary">
                Tuần sau <i class="fa-solid fa-chevron-right"></i>
            </a>
        </div>

        <?php if (empty($isManager)): ?>
            <form method="get" action="<?= BASE_URL ?>/" style="display:flex; gap:8px; align-items:center; margin:0;">
                <input type="hidden" name="page" value="shifts">
                <input type="hidden" name="action" value="weekly">
                <input type="hidden" name="week" value="<?= htmlspecialchars($monday) ?>">
                <select name="department_id" onchange="this.form.submit()" style="padding:8px 12px; border-radius:8px; border:1px solid #cbd5e1;">
                    <option value="0">Tất cả phòng ban</option>
                    <?php foreach (($departments ?? []) as $dept): ?>
                        <option value="<?= (int)$dept['id'] ?>" <?= ((int)$departmentFilter === (int)$dept['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($dept['department_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </form>
        <?php endif; ?>
    </div>
</div>

<div class="content-card">
    <div class="table-responsive">
        <table class="data-table roster-table">
            <thead>
                <tr>
                    <th style="min-width: 190px;">Nhân viên</th>
                    <?php foreach ($weekDates as $idx => $d): ?>
                        <?php $isToday = ($d === $todayStr); ?>
                        <th style="min-width: 135px; text-align:center; <?= $isToday ? 'background:#eff6ff; color:#1d4ed8;' : '' ?>">
                            <div><?= $dayNames[$idx] ?></div>
                            <div style="font-size: 12px; font-weight: 500; opacity: 0.85;">
                                <?= date('d/m', strtotime($d)) ?>
                            </div>
                        </th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($employees)): ?>
                    <tr>
                        <td colspan="8" style="text-align:center; padding: 28px; color: var(--text-muted);">
                            Không có nhân viên đang làm việc trong phạm vi lọc.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($employees as $emp): ?>
                        <?php $empId = (int)$emp['id']; ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($emp['full_name']) ?></strong>
                                <div style="font-size: 12px; color: var(--text-muted);">
                                    <?= htmlspecialchars($emp['employee_code'] ?? '') ?>
                                    <?php if (!empty($emp['department_name'])): ?>
                                        · <?= htmlspecialchars($emp['department_name']) ?>
                                    <?php endif; ?>
                                </div>
                            </td>

                            <?php foreach ($weekDates as $d): ?>
                                <?php $assign = $assignmentGrid[$empId][$d] ?? null; ?>
                                <td style="vertical-align: middle; text-align: center; padding: 8px;">
                                    <?php if ($assign): ?>
                                        <div style="background:#eff6ff; border:1px solid #bfdbfe; border-radius:8px; padding:6px 8px; text-align:left; position:relative;">
                                            <div style="font-weight:600; font-size:12px; color:#1e40af;">
                                                <?= htmlspecialchars($assign['shift_name']) ?>
                                            </div>
                                            <div style="font-size:11px; color:#475569; margin-top:2px;">
                                                <?= htmlspecialchars(substr((string)$assign['start_time'], 0, 5)) ?> -
                                                <?= htmlspecialchars(substr((string)$assign['end_time'], 0, 5)) ?>
                                            </div>
                                            <form method="post"
                                                  action="<?= BASE_URL ?>/?page=shifts&action=deleteAssignment"
                                                  style="position:absolute; top:4px; right:4px; margin:0;">
                                                <input type="hidden" name="id" value="<?= (int)$assign['id'] ?>">
                                                <input type="hidden" name="redirect_to" value="<?= htmlspecialchars($currentUrl) ?>">
                                                <button type="submit"
                                                        title="Xóa ca này"
                                                        onclick="return confirm('Xóa phân ca ngày <?= date('d/m/Y', strtotime($d)) ?>?');"
                                                        style="border:none; background:none; color:#ef4444; cursor:pointer; font-size:12px; padding:2px;">
                                                    <i class="fa-solid fa-xmark"></i>
                                                </button>
                                            </form>
                                        </div>
                                    <?php else: ?>
                                        <form method="post" action="<?= BASE_URL ?>/?page=shifts&action=assign" style="margin:0;">
                                            <input type="hidden" name="employee_id" value="<?= $empId ?>">
                                            <input type="hidden" name="start_date" value="<?= htmlspecialchars($d) ?>">
                                            <input type="hidden" name="end_date" value="<?= htmlspecialchars($d) ?>">
                                            <input type="hidden" name="redirect_to" value="<?= htmlspecialchars($currentUrl) ?>">
                                            <select name="shift_id"
                                                    onchange="if(this.value) this.form.submit();"
                                                    style="width:100%; font-size:12px; padding:5px 6px; border:1px dashed #cbd5e1; border-radius:6px; color:#64748b; background:#fff;">
                                                <option value="">+ Phân ca</option>
                                                <?php foreach (($shifts ?? []) as $sh): ?>
                                                    <option value="<?= (int)$sh['id'] ?>">
                                                        <?= htmlspecialchars($sh['shift_name']) ?> (<?= substr((string)$sh['start_time'], 0, 5) ?>)
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

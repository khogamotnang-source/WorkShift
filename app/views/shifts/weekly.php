<?php
$dayNames = ['T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'CN'];
$todayStr = date('Y-m-d');
$totalEmpCount = count($employees ?? []);

$shiftPaletteColors = ['shift-theme-0', 'shift-theme-1', 'shift-theme-2', 'shift-theme-3', 'shift-theme-4'];
$shiftColorMap = [];
foreach (($shifts ?? []) as $idx => $sh) {
    $shiftColorMap[(int)$sh['id']] = $shiftPaletteColors[$idx % count($shiftPaletteColors)];
}
?>

<div class="page-heading">
    <div>
        <h1>Bảng tổng quan &amp; Xếp ca tuần</h1>
        <p>
            Tuần từ <strong><?= date('d/m/Y', strtotime($monday)) ?></strong>
            đến <strong><?= date('d/m/Y', strtotime($sunday)) ?></strong>
            · Lịch tổng quan theo ca &amp; kéo thả nhân viên
        </p>
    </div>

    <div style="display:flex; gap:10px; flex-wrap:wrap; align-items:center;">
        <button type="button" class="btn btn-warning-solid" id="btnEnableEdit" onclick="enableRosterEditMode()">
            <i class="fa-solid fa-pen-to-square"></i> Thay đổi ca
        </button>

        <button type="button" class="btn btn-success" id="btnConfirmChanges" style="display:none;" onclick="confirmRosterChanges()">
            <i class="fa-solid fa-check-double"></i> Xác nhận thay đổi ca (<span id="pendingChangeCount">0</span>)
        </button>

        <button type="button" class="btn btn-secondary" id="btnCancelChanges" style="display:none;" onclick="cancelRosterChanges()">
            <i class="fa-solid fa-xmark"></i> Hủy thay đổi
        </button>

        <button type="button" class="btn btn-ai" onclick="openAiScheduleModal()">
            <i class="fa-solid fa-wand-magic-sparkles"></i> AI Xếp ca ngẫu nhiên
        </button>

        <a href="<?= BASE_URL ?>/?page=shifts" class="btn btn-secondary">
            <i class="fa-solid fa-sliders"></i> Thiết lập ca
        </a>
    </div>
</div>

<?php if (!empty($_SESSION['error'])): ?>
    <div class="alert alert-error"><?= htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
<?php endif; ?>
<?php if (!empty($_SESSION['success'])): ?>
    <div class="alert alert-success"><?= htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></div>
<?php endif; ?>

<div id="editModeBanner" class="roster-lock-banner locked">
    <i class="fa-solid fa-shield-halved"></i>
    <span id="editModeText">
        <strong>Chế độ xem an toàn:</strong> Kéo thả đang được khóa để tránh thao tác nhầm. Bấm <strong>"Thay đổi ca"</strong> để bắt đầu điều chỉnh lịch.
    </span>
</div>

<!-- TỔNG QUAN TUẦN -->
<div class="stats-grid" style="margin-bottom: 20px;">
    <div class="stat-card">
        <div class="stat-top">
            <span>Tổng lượt phân ca</span>
            <div class="stat-icon"><i class="fa-solid fa-calendar-check"></i></div>
        </div>
        <h2 id="kpiTotalAssignments"><?= number_format((int)($totalAssignments ?? 0)) ?></h2>
        <p>Ca đã xếp trong tuần</p>
    </div>

    <div class="stat-card">
        <div class="stat-top">
            <span>Nhân sự có lịch</span>
            <div class="stat-icon"><i class="fa-solid fa-users"></i></div>
        </div>
        <h2><?= number_format((int)($scheduledEmployeeCount ?? 0)) ?> / <?= number_format($totalEmpCount) ?></h2>
        <p>Nhân viên đã được phân ca</p>
    </div>

    <div class="stat-card">
        <div class="stat-top">
            <span>Tổng giờ dự kiến</span>
            <div class="stat-icon"><i class="fa-solid fa-clock"></i></div>
        </div>
        <h2><?= number_format((float)($totalScheduledHours ?? 0), 1) ?>h</h2>
        <p>Tổng thời lượng ca tuần</p>
    </div>

    <div class="stat-card">
        <div class="stat-top">
            <span>Độ phủ trung bình</span>
            <div class="stat-icon"><i class="fa-solid fa-chart-line"></i></div>
        </div>
        <h2><?= number_format(((int)($totalAssignments ?? 0)) / 7, 1) ?> ca/ngày</h2>
        <p>Trung bình 7 ngày trong tuần</p>
    </div>
</div>

<!-- ĐIỀU HƯỚNG TUẦN & DANH SÁCH NHÂN VIÊN KÉO THẢ -->
<div class="content-card" style="margin-bottom: 20px;">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom: 16px;">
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

        <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
            <input type="text"
                   id="empPoolSearch"
                   placeholder="Tìm nhân viên để kéo..."
                   oninput="filterEmployeePool(this.value)"
                   style="padding:8px 12px; border-radius:10px; border:1px solid #cbd5e1; font-size:13px; width:210px;">

            <?php if (empty($isManager)): ?>
                <form method="get" action="<?= BASE_URL ?>/" style="display:flex; gap:8px; align-items:center; margin:0;">
                    <input type="hidden" name="page" value="shifts">
                    <input type="hidden" name="action" value="weekly">
                    <input type="hidden" name="week" value="<?= htmlspecialchars($monday) ?>">
                    <select name="department_id" onchange="this.form.submit()" style="padding:8px 12px; border-radius:10px; border:1px solid #cbd5e1; font-size:13px;">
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

    <div class="shift-palette-bar">
        <span class="shift-palette-label">
            <i class="fa-solid fa-users-viewfinder"></i> Kéo nhân viên vào ô ca bên dưới:
        </span>
        <div class="shift-palette-list" id="employeePoolList">
            <?php if (empty($employees)): ?>
                <span style="color:#94a3b8; font-size:13px;">Không có nhân viên đang làm việc.</span>
            <?php else: ?>
                <?php foreach ($employees as $emp): ?>
                    <?php
                    $empId = (int)$emp['id'];
                    $st = $empStats[$empId] ?? ['count' => 0, 'hours' => 0];
                    $initial = mb_strtoupper(mb_substr(trim($emp['full_name']), 0, 1, 'UTF-8'), 'UTF-8');
                    ?>
                    <div class="emp-drag-chip locked"
                         draggable="false"
                         data-drag-type="employee-pool"
                         data-emp-id="<?= $empId ?>"
                         data-emp-name="<?= htmlspecialchars($emp['full_name']) ?>"
                         data-emp-code="<?= htmlspecialchars($emp['employee_code'] ?? '') ?>"
                         data-search="<?= htmlspecialchars(mb_strtolower($emp['full_name'] . ' ' . ($emp['employee_code'] ?? ''), 'UTF-8')) ?>">
                        <span class="emp-chip-avatar"><?= htmlspecialchars($initial) ?></span>
                        <span class="emp-chip-name"><?= htmlspecialchars($emp['full_name']) ?></span>
                        <small class="emp-chip-meta"><?= (int)$st['count'] ?> ca</small>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- BẢNG TỔNG QUAN CA x NGÀY (KÉO THẢ NHÂN VIÊN) -->
<div class="content-card">
    <div class="table-responsive">
        <table class="data-table roster-table" id="rosterBoard">
            <thead>
                <tr>
                    <th style="min-width: 185px;">Ca làm việc</th>
                    <?php foreach ($weekDates as $idx => $d): ?>
                        <?php $isToday = ($d === $todayStr); ?>
                        <th style="min-width: 155px; text-align:center; <?= $isToday ? 'background:#eff6ff; color:#1d4ed8;' : '' ?>">
                            <div><?= $dayNames[$idx] ?> · <?= date('d/m', strtotime($d)) ?></div>
                            <div style="margin-top:4px;">
                                <span class="badge badge-info day-coverage-badge" data-date="<?= htmlspecialchars($d) ?>">
                                    <?= (int)($dayCounts[$d] ?? 0) ?> nhân sự
                                </span>
                            </div>
                        </th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($shifts)): ?>
                    <tr>
                        <td colspan="8" style="text-align:center; padding: 28px; color: #64748b;">
                            Chưa có ca làm việc nào đang hoạt động.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($shifts as $sh): ?>
                        <?php
                        $sId = (int)$sh['id'];
                        $themeClass = $shiftColorMap[$sId] ?? 'shift-theme-0';
                        ?>
                        <tr>
                            <td style="vertical-align: top;">
                                <div class="shift-row-header <?= $themeClass ?>">
                                    <strong><?= htmlspecialchars($sh['shift_name']) ?></strong>
                                    <div style="font-size:12px; opacity:0.85; margin-top:2px;">
                                        <i class="fa-regular fa-clock"></i>
                                        <?= substr((string)$sh['start_time'], 0, 5) ?> – <?= substr((string)$sh['end_time'], 0, 5) ?>
                                    </div>
                                </div>
                            </td>

                            <?php foreach ($weekDates as $d): ?>
                                <?php $assignedList = $shiftDayGrid[$sId][$d] ?? []; ?>
                                <td class="roster-cell shift-drop-zone"
                                    data-shift-id="<?= $sId ?>"
                                    data-date="<?= htmlspecialchars($d) ?>">
                                    <div class="shift-emp-stack">
                                        <?php foreach ($assignedList as $item): ?>
                                            <div class="emp-assigned-pill <?= $themeClass ?>"
                                                 draggable="false"
                                                 data-drag-type="assigned-emp"
                                                 data-assign-id="<?= (int)$item['id'] ?>"
                                                 data-emp-id="<?= (int)$item['employee_id'] ?>"
                                                 data-emp-name="<?= htmlspecialchars($item['employee_name']) ?>"
                                                 data-emp-code="<?= htmlspecialchars($item['employee_code'] ?? '') ?>"
                                                 data-shift-id="<?= $sId ?>"
                                                 data-date="<?= htmlspecialchars($d) ?>">
                                                <div class="emp-pill-info">
                                                    <strong><?= htmlspecialchars($item['employee_name']) ?></strong>
                                                    <?php if (!empty($item['employee_code'])): ?>
                                                        <span><?= htmlspecialchars($item['employee_code']) ?></span>
                                                    <?php endif; ?>
                                                </div>
                                                <button type="button"
                                                        class="roster-card-del"
                                                        title="Xóa khỏi ca"
                                                        style="display:none;"
                                                        onclick="stageRemoveEmployee(this)">
                                                    <i class="fa-solid fa-xmark"></i>
                                                </button>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                    <div class="roster-drop-placeholder">+ Thả nhân viên</div>
                                </td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL AI XẾP CA NGẪU NHIÊN -->
<div class="ai-modal-backdrop" id="aiScheduleModal">
    <div class="ai-modal-box">
        <div class="ai-modal-header">
            <div>
                <h3><i class="fa-solid fa-wand-magic-sparkles"></i> AI Xếp ca ngẫu nhiên thông minh</h3>
                <p>Tự động cân bằng số ca giữa nhân viên, phân bổ đều các ca và tránh ngày nghỉ phép đã duyệt.</p>
            </div>
            <button type="button" class="ai-modal-close" onclick="closeAiScheduleModal()">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form method="post" action="<?= BASE_URL ?>/?page=shifts&action=aiAutoAssign" class="ai-modal-body">
            <input type="hidden" name="week" value="<?= htmlspecialchars($monday) ?>">
            <input type="hidden" name="department_id" value="<?= (int)$departmentFilter ?>">

            <div class="form-group" style="margin-bottom: 14px;">
                <label for="days_mode">Phạm vi ngày làm việc</label>
                <select id="days_mode" name="days_mode">
                    <option value="mon_fri">Thứ 2 – Thứ 6 (5 ngày)</option>
                    <option value="mon_sat" selected>Thứ 2 – Thứ 7 (6 ngày)</option>
                    <option value="all_week">Cả tuần Thứ 2 – Chủ nhật (7 ngày)</option>
                </select>
            </div>

            <div class="form-group" style="margin-bottom: 14px;">
                <label for="overwrite">Chế độ xử lý ô đã có ca</label>
                <select id="overwrite" name="overwrite">
                    <option value="0" selected>Chỉ xếp ngẫu nhiên vào các ô còn trống</option>
                    <option value="1">Xếp lại ngẫu nhiên toàn bộ tuần (ghi đè ca cũ)</option>
                </select>
            </div>

            <div class="form-group" style="margin-bottom: 18px;">
                <label>Các ca tham gia xếp lịch</label>
                <div style="display:flex; flex-direction:column; gap:8px; margin-top:6px;">
                    <?php foreach (($shifts ?? []) as $sh): ?>
                        <label style="display:flex; align-items:center; gap:8px; font-weight:500; cursor:pointer;">
                            <input type="checkbox" name="shift_ids[]" value="<?= (int)$sh['id'] ?>" checked style="width:auto; height:auto;">
                            <span><?= htmlspecialchars($sh['shift_name']) ?> (<?= substr((string)$sh['start_time'], 0, 5) ?> – <?= substr((string)$sh['end_time'], 0, 5) ?>)</span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <div style="display:flex; justify-content:flex-end; gap:10px;">
                <button type="button" class="btn btn-secondary" onclick="closeAiScheduleModal()">Hủy</button>
                <button type="submit" class="btn btn-ai">
                    <i class="fa-solid fa-bolt"></i> Chạy AI xếp ca ngay
                </button>
            </div>
        </form>
    </div>
</div>

<script>
const WORKSHIFT_CSRF = <?= json_encode(csrf_token()) ?>;
const WORKSHIFT_BASE = <?= json_encode(BASE_URL) ?>;
const SHIFT_THEME_MAP = <?= json_encode($shiftColorMap) ?>;

let rosterEditMode = false;
let stagedOps = [];
let dragItem = null;

function openAiScheduleModal() {
    const m = document.getElementById('aiScheduleModal');
    if (m) m.classList.add('open');
}

function closeAiScheduleModal() {
    const m = document.getElementById('aiScheduleModal');
    if (m) m.classList.remove('open');
}

function filterEmployeePool(q) {
    const term = (q || '').trim().toLowerCase();
    document.querySelectorAll('#employeePoolList .emp-drag-chip').forEach(chip => {
        const hay = chip.dataset.search || '';
        chip.style.display = (!term || hay.includes(term)) ? '' : 'none';
    });
}

function enableRosterEditMode() {
    rosterEditMode = true;
    document.getElementById('btnEnableEdit').style.display = 'none';
    document.getElementById('btnConfirmChanges').style.display = '';
    document.getElementById('btnCancelChanges').style.display = '';

    const banner = document.getElementById('editModeBanner');
    banner.classList.remove('locked');
    banner.classList.add('editing');
    document.getElementById('editModeText').innerHTML =
        '<strong>Đang ở chế độ Thay đổi ca:</strong> Kéo thả nhân viên vào các ô ca hoặc bấm <strong>×</strong> để xóa. Sau đó bấm <strong>"Xác nhận thay đổi ca"</strong> để lưu.';

    document.querySelectorAll('.emp-drag-chip, .emp-assigned-pill').forEach(el => {
        el.setAttribute('draggable', 'true');
        el.classList.remove('locked');
    });
    document.querySelectorAll('.emp-assigned-pill .roster-card-del').forEach(btn => {
        btn.style.display = '';
    });
    document.querySelectorAll('.roster-drop-placeholder').forEach(ph => {
        ph.style.display = 'block';
    });
}

function cancelRosterChanges() {
    if (stagedOps.length > 0 && !confirm('Bạn có thay đổi chưa lưu. Hủy bỏ tất cả thay đổi này?')) {
        return;
    }
    window.location.reload();
}

function updatePendingBadge() {
    const el = document.getElementById('pendingChangeCount');
    if (el) el.textContent = stagedOps.length;
}

function refreshCoverageBadges() {
    let total = 0;
    document.querySelectorAll('.day-coverage-badge').forEach(badge => {
        const d = badge.dataset.date;
        const cnt = document.querySelectorAll(`.shift-drop-zone[data-date="${d}"] .emp-assigned-pill`).length;
        badge.textContent = cnt + ' nhân sự';
        total += cnt;
    });
    const kpi = document.getElementById('kpiTotalAssignments');
    if (kpi) kpi.textContent = total.toLocaleString('vi-VN');
}

function escapeHtml(str) {
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}

function createAssignedPill(empId, empName, empCode, shiftId, dateStr, assignId) {
    const theme = SHIFT_THEME_MAP[shiftId] || 'shift-theme-0';
    const div = document.createElement('div');
    div.className = `emp-assigned-pill ${theme} pending-change`;
    div.setAttribute('draggable', rosterEditMode ? 'true' : 'false');
    div.dataset.dragType = 'assigned-emp';
    div.dataset.assignId = assignId || '';
    div.dataset.empId = empId;
    div.dataset.empName = empName;
    div.dataset.empCode = empCode || '';
    div.dataset.shiftId = shiftId;
    div.dataset.date = dateStr;

    div.innerHTML = `
        <div class="emp-pill-info">
            <strong>${escapeHtml(empName)}</strong>
            ${empCode ? `<span>${escapeHtml(empCode)}</span>` : ''}
        </div>
        <button type="button"
                class="roster-card-del"
                title="Xóa khỏi ca"
                style="${rosterEditMode ? '' : 'display:none;'}"
                onclick="stageRemoveEmployee(this)">
            <i class="fa-solid fa-xmark"></i>
        </button>
    `;
    bindDraggable(div);
    return div;
}

function stageRemoveEmployee(btn) {
    if (!rosterEditMode) return;
    const pill = btn.closest('.emp-assigned-pill');
    if (!pill) return;

    stagedOps.push({
        op: 'delete',
        assign_id: pill.dataset.assignId || 0,
        employee_id: pill.dataset.empId,
        work_date: pill.dataset.date
    });
    pill.remove();
    updatePendingBadge();
    refreshCoverageBadges();
}

async function confirmRosterChanges() {
    if (stagedOps.length === 0) {
        alert('Chưa có thay đổi nào để xác nhận.');
        return;
    }

    if (!confirm(`Xác nhận lưu ${stagedOps.length} thay đổi phân ca vào hệ thống?`)) {
        return;
    }

    const fd = new FormData();
    fd.append('csrf_token', WORKSHIFT_CSRF);
    fd.append('changes', JSON.stringify(stagedOps));

    try {
        const res = await fetch(`${WORKSHIFT_BASE}/?page=shifts&action=saveWeeklyBatch`, {
            method: 'POST',
            body: fd
        });
        const data = await res.json();
        if (data.success) {
            window.location.reload();
        } else {
            alert(data.message || 'Không thể lưu thay đổi ca.');
        }
    } catch (err) {
        alert('Lỗi kết nối khi lưu thay đổi ca.');
    }
}

function bindDraggable(el) {
    if (el.dataset.dragBound) return;
    el.dataset.dragBound = '1';

    el.addEventListener('dragstart', function (e) {
        if (!rosterEditMode) {
            e.preventDefault();
            return;
        }
        dragItem = {
            dragType: this.dataset.dragType,
            empId: this.dataset.empId,
            empName: this.dataset.empName,
            empCode: this.dataset.empCode || '',
            assignId: this.dataset.assignId || '',
            sourceShiftId: this.dataset.shiftId || '',
            sourceDate: this.dataset.date || '',
            sourceEl: this
        };
        this.classList.add('dragging');
        e.dataTransfer.effectAllowed = 'move';
        e.dataTransfer.setData('text/plain', dragItem.empId);
    });

    el.addEventListener('dragend', function () {
        this.classList.remove('dragging');
        document.querySelectorAll('.shift-drop-zone.drop-hover').forEach(z => z.classList.remove('drop-hover'));
    });
}

document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.emp-drag-chip, .emp-assigned-pill').forEach(bindDraggable);

    document.querySelectorAll('.shift-drop-zone').forEach(zone => {
        zone.addEventListener('dragover', function (e) {
            if (!rosterEditMode) return;
            e.preventDefault();
            e.dataTransfer.dropEffect = 'move';
            this.classList.add('drop-hover');
        });

        zone.addEventListener('dragleave', function () {
            this.classList.remove('drop-hover');
        });

        zone.addEventListener('drop', function (e) {
            e.preventDefault();
            this.classList.remove('drop-hover');
            if (!rosterEditMode || !dragItem) return;

            const targetShiftId = this.dataset.shiftId;
            const targetDate = this.dataset.date;
            const empId = dragItem.empId;

            if (dragItem.dragType === 'assigned-emp' &&
                dragItem.sourceShiftId === targetShiftId &&
                dragItem.sourceDate === targetDate) {
                dragItem = null;
                return;
            }

            // Nếu nhân viên đã có ca khác trong cùng ngày targetDate -> gỡ pill cũ ở ngày đó (vì 1 NV / 1 ngày chỉ 1 ca)
            document.querySelectorAll(`.shift-drop-zone[data-date="${targetDate}"] .emp-assigned-pill[data-emp-id="${empId}"]`).forEach(oldPill => {
                oldPill.remove();
            });

            // Nếu kéo từ 1 ô ca khác ngày -> xóa bản ghi nguồn
            if (dragItem.dragType === 'assigned-emp') {
                if (dragItem.sourceDate !== targetDate) {
                    stagedOps.push({
                        op: 'delete',
                        assign_id: dragItem.assignId || 0,
                        employee_id: empId,
                        work_date: dragItem.sourceDate
                    });
                }
                if (dragItem.sourceEl && dragItem.sourceEl.parentNode) {
                    dragItem.sourceEl.remove();
                }
            }

            // Thêm pill vào ô đích & ghi nhận staged assign
            const stack = this.querySelector('.shift-emp-stack');
            if (stack) {
                stack.appendChild(createAssignedPill(empId, dragItem.empName, dragItem.empCode, targetShiftId, targetDate, ''));
            }

            stagedOps.push({
                op: 'assign',
                employee_id: empId,
                shift_id: targetShiftId,
                work_date: targetDate
            });

            updatePendingBadge();
            refreshCoverageBadges();
            dragItem = null;
        });
    });
});
</script>

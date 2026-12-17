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
            · Kéo thả ca làm việc trực tiếp trên lịch
        </p>
    </div>

    <div style="display:flex; gap:10px; flex-wrap:wrap;">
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

<!-- ĐIỀU HƯỚNG TUẦN & BẢNG KÉO THẢ CA MẪU -->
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

    <div class="shift-palette-bar">
        <span class="shift-palette-label">
            <i class="fa-solid fa-hand-pointer"></i> Kéo ca vào lịch:
        </span>
        <div class="shift-palette-list">
            <?php foreach (($shifts ?? []) as $sh): ?>
                <?php $themeClass = $shiftColorMap[(int)$sh['id']] ?? 'shift-theme-0'; ?>
                <div class="shift-chip <?= $themeClass ?>"
                     draggable="true"
                     data-drag-type="palette"
                     data-shift-id="<?= (int)$sh['id'] ?>"
                     data-shift-name="<?= htmlspecialchars($sh['shift_name']) ?>"
                     data-start-time="<?= substr((string)$sh['start_time'], 0, 5) ?>"
                     data-end-time="<?= substr((string)$sh['end_time'], 0, 5) ?>"
                     data-theme="<?= $themeClass ?>">
                    <i class="fa-solid fa-grip-vertical"></i>
                    <span><?= htmlspecialchars($sh['shift_name']) ?></span>
                    <small><?= substr((string)$sh['start_time'], 0, 5) ?>–<?= substr((string)$sh['end_time'], 0, 5) ?></small>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- MA TRẬN PHÂN CA KÉO THẢ -->
<div class="content-card">
    <div class="table-responsive">
        <table class="data-table roster-table" id="rosterTable">
            <thead>
                <tr>
                    <th style="min-width: 210px;">Nhân viên</th>
                    <?php foreach ($weekDates as $idx => $d): ?>
                        <?php $isToday = ($d === $todayStr); ?>
                        <th style="min-width: 140px; text-align:center; <?= $isToday ? 'background:#eff6ff; color:#1d4ed8;' : '' ?>">
                            <div style="display:flex; justify-content:center; align-items:center; gap:6px;">
                                <span><?= $dayNames[$idx] ?> · <?= date('d/m', strtotime($d)) ?></span>
                            </div>
                            <div style="margin-top:4px;">
                                <span class="badge badge-info day-coverage-badge" data-date="<?= htmlspecialchars($d) ?>">
                                    <?= (int)($dayCounts[$d] ?? 0) ?> ca
                                </span>
                            </div>
                        </th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($employees)): ?>
                    <tr>
                        <td colspan="8" style="text-align:center; padding: 28px; color: #64748b;">
                            Không có nhân viên đang làm việc trong phạm vi lọc.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($employees as $emp): ?>
                        <?php
                        $empId = (int)$emp['id'];
                        $st = $empStats[$empId] ?? ['count' => 0, 'hours' => 0];
                        ?>
                        <tr data-emp-row="<?= $empId ?>">
                            <td>
                                <strong><?= htmlspecialchars($emp['full_name']) ?></strong>
                                <div style="font-size: 12px; color: #64748b;">
                                    <?= htmlspecialchars($emp['employee_code'] ?? '') ?>
                                    <?php if (!empty($emp['department_name'])): ?>
                                        · <?= htmlspecialchars($emp['department_name']) ?>
                                    <?php endif; ?>
                                </div>
                                <div style="margin-top:4px; font-size:11px; color:#2563eb; font-weight:600;">
                                    <?= (int)$st['count'] ?> ca · <?= number_format((float)$st['hours'], 1) ?>h
                                </div>
                            </td>

                            <?php foreach ($weekDates as $d): ?>
                                <?php
                                $assign = $assignmentGrid[$empId][$d] ?? null;
                                $themeClass = $assign ? ($shiftColorMap[(int)$assign['shift_id']] ?? 'shift-theme-0') : '';
                                ?>
                                <td class="roster-cell"
                                    data-emp-id="<?= $empId ?>"
                                    data-date="<?= htmlspecialchars($d) ?>">
                                    <?php if ($assign): ?>
                                        <div class="roster-card <?= $themeClass ?>"
                                             draggable="true"
                                             data-drag-type="assignment"
                                             data-assign-id="<?= (int)$assign['id'] ?>"
                                             data-shift-id="<?= (int)$assign['shift_id'] ?>"
                                             data-theme="<?= $themeClass ?>">
                                            <div class="roster-card-title">
                                                <?= htmlspecialchars($assign['shift_name']) ?>
                                            </div>
                                            <div class="roster-card-time">
                                                <?= substr((string)$assign['start_time'], 0, 5) ?> –
                                                <?= substr((string)$assign['end_time'], 0, 5) ?>
                                            </div>
                                            <button type="button"
                                                    class="roster-card-del"
                                                    title="Xóa ca này"
                                                    onclick="deleteRosterAssignment(<?= (int)$assign['id'] ?>, this)">
                                                <i class="fa-solid fa-xmark"></i>
                                            </button>
                                        </div>
                                    <?php else: ?>
                                        <div class="roster-empty-hint">Kéo ca vào đây</div>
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
function openAiScheduleModal() {
    const m = document.getElementById('aiScheduleModal');
    if (m) m.classList.add('open');
}

function closeAiScheduleModal() {
    const m = document.getElementById('aiScheduleModal');
    if (m) m.classList.remove('open');
}

const WORKSHIP_CSRF = <?= json_encode(csrf_token()) ?>;
const WORKSHIP_BASE = <?= json_encode(BASE_URL) ?>;
const SHIFT_THEME_MAP = <?= json_encode($shiftColorMap) ?>;

let dragPayload = null;

function buildRosterCardHtml(assign) {
    const theme = SHIFT_THEME_MAP[assign.shift_id] || 'shift-theme-0';
    const start = String(assign.start_time || '').slice(0, 5);
    const end = String(assign.end_time || '').slice(0, 5);
    return `
        <div class="roster-card ${theme}"
             draggable="true"
             data-drag-type="assignment"
             data-assign-id="${assign.id}"
             data-shift-id="${assign.shift_id}"
             data-theme="${theme}">
            <div class="roster-card-title">${escapeHtml(assign.shift_name)}</div>
            <div class="roster-card-time">${start} – ${end}</div>
            <button type="button"
                    class="roster-card-del"
                    title="Xóa ca này"
                    onclick="deleteRosterAssignment(${assign.id}, this)">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    `;
}

function escapeHtml(str) {
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}

function refreshRosterCounters() {
    let total = 0;
    document.querySelectorAll('.day-coverage-badge').forEach(badge => {
        const d = badge.dataset.date;
        const count = document.querySelectorAll(`.roster-cell[data-date="${d}"] .roster-card`).length;
        badge.textContent = count + ' ca';
        total += count;
    });
    const kpi = document.getElementById('kpiTotalAssignments');
    if (kpi) {
        kpi.textContent = total.toLocaleString('vi-VN');
    }
}

async function deleteRosterAssignment(id, btn) {
    const cell = btn.closest('.roster-cell');
    const fd = new FormData();
    fd.append('csrf_token', WORKSHIP_CSRF);
    fd.append('id', id);

    try {
        const res = await fetch(`${WORKSHIP_BASE}/?page=shifts&action=deleteAssignmentAjax`, {
            method: 'POST',
            body: fd
        });
        const data = await res.json();
        if (data.success && cell) {
            cell.innerHTML = '<div class="roster-empty-hint">Kéo ca vào đây</div>';
            refreshRosterCounters();
        } else {
            alert(data.message || 'Không thể xóa phân ca.');
        }
    } catch (e) {
        alert('Lỗi kết nối khi xóa phân ca.');
    }
}

function bindDragEvents() {
    document.querySelectorAll('[draggable="true"]').forEach(el => {
        if (el.dataset.dragBound) return;
        el.dataset.dragBound = '1';

        el.addEventListener('dragstart', function (e) {
            dragPayload = {
                type: this.dataset.dragType,
                shiftId: this.dataset.shiftId,
                assignId: this.dataset.assignId || null,
                sourceCell: this.closest('.roster-cell')
            };
            this.classList.add('dragging');
            e.dataTransfer.effectAllowed = 'move';
            e.dataTransfer.setData('text/plain', JSON.stringify({
                type: dragPayload.type,
                shiftId: dragPayload.shiftId,
                assignId: dragPayload.assignId
            }));
        });

        el.addEventListener('dragend', function () {
            this.classList.remove('dragging');
            document.querySelectorAll('.roster-cell.drop-hover').forEach(c => c.classList.remove('drop-hover'));
        });
    });
}

document.addEventListener('DOMContentLoaded', function () {
    bindDragEvents();

    document.querySelectorAll('.roster-cell').forEach(cell => {
        cell.addEventListener('dragover', function (e) {
            e.preventDefault();
            e.dataTransfer.dropEffect = 'move';
            this.classList.add('drop-hover');
        });

        cell.addEventListener('dragleave', function () {
            this.classList.remove('drop-hover');
        });

        cell.addEventListener('drop', async function (e) {
            e.preventDefault();
            this.classList.remove('drop-hover');
            if (!dragPayload) return;

            const targetEmpId = this.dataset.empId;
            const targetDate = this.dataset.date;
            const fd = new FormData();
            fd.append('csrf_token', WORKSHIP_CSRF);

            try {
                if (dragPayload.type === 'palette') {
                    fd.append('employee_id', targetEmpId);
                    fd.append('shift_id', dragPayload.shiftId);
                    fd.append('work_date', targetDate);

                    const res = await fetch(`${WORKSHIP_BASE}/?page=shifts&action=assignAjax`, {
                        method: 'POST',
                        body: fd
                    });
                    const data = await res.json();
                    if (data.success && data.assignment) {
                        this.innerHTML = buildRosterCardHtml(data.assignment);
                        bindDragEvents();
                        refreshRosterCounters();
                    } else {
                        alert(data.message || 'Không thể phân ca.');
                    }
                } else if (dragPayload.type === 'assignment' && dragPayload.assignId) {
                    if (dragPayload.sourceCell === this) return;

                    fd.append('source_id', dragPayload.assignId);
                    fd.append('target_employee_id', targetEmpId);
                    fd.append('target_date', targetDate);

                    const res = await fetch(`${WORKSHIP_BASE}/?page=shifts&action=moveAssignment`, {
                        method: 'POST',
                        body: fd
                    });
                    const data = await res.json();
                    if (data.success && data.assignment) {
                        this.innerHTML = buildRosterCardHtml(data.assignment);
                        if (dragPayload.sourceCell) {
                            dragPayload.sourceCell.innerHTML = '<div class="roster-empty-hint">Kéo ca vào đây</div>';
                        }
                        bindDragEvents();
                        refreshRosterCounters();
                    } else if (!data.unchanged) {
                        alert(data.message || 'Không thể di chuyển ca.');
                    }
                }
            } catch (err) {
                alert('Lỗi kết nối khi cập nhật phân ca.');
            } finally {
                dragPayload = null;
            }
        });
    });
});
</script>

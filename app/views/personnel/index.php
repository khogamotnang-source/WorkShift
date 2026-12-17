<?php
$total = (int)($statistics['total'] ?? 0);
$working = (int)($statistics['working'] ?? 0);
$onLeave = (int)($statistics['on_leave'] ?? 0);
$resigned = (int)($statistics['resigned'] ?? 0);

$statusLabels = [
    'working' => ['Đang làm việc', 'badge-success'],
    'on_leave' => ['Đang nghỉ phép', 'badge-warning'],
    'resigned' => ['Đã nghỉ việc', 'badge-danger'],
];
?>

<div class="page-heading">
    <div>
        <h1>Quản lý nhân sự</h1>
        <p>Quản lý hồ sơ và theo dõi tình trạng nhân sự trong WorkShift</p>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-info">
            <span>Tổng nhân sự</span>
            <h2><?= $total ?></h2>
        </div>
        <div class="stat-icon"><i class="fa-solid fa-users"></i></div>
    </div>

    <div class="stat-card">
        <div class="stat-info">
            <span>Đang làm việc</span>
            <h2><?= $working ?></h2>
        </div>
        <div class="stat-icon"><i class="fa-solid fa-user-check"></i></div>
    </div>

    <div class="stat-card">
        <div class="stat-info">
            <span>Đang nghỉ phép</span>
            <h2><?= $onLeave ?></h2>
        </div>
        <div class="stat-icon"><i class="fa-solid fa-calendar-minus"></i></div>
    </div>

    <div class="stat-card">
        <div class="stat-info">
            <span>Đã nghỉ việc</span>
            <h2><?= $resigned ?></h2>
        </div>
        <div class="stat-icon"><i class="fa-solid fa-user-minus"></i></div>
    </div>
</div>

<div class="content-card">
    <div class="page-heading">
        <div>
            <h2>Danh sách hồ sơ nhân sự</h2>
            <p>Tra cứu và lọc thông tin nhân viên. Bấm "Thông tin" để xem đầy đủ chi tiết.</p>
        </div>
    </div>

    <form method="GET" action="<?= BASE_URL ?>/">
        <input type="hidden" name="page" value="personnel">

        <div class="filter-row">
            <input
                type="text"
                name="keyword"
                placeholder="Tìm mã, tên, email hoặc số điện thoại..."
                value="<?= htmlspecialchars($keyword ?? '') ?>"
            >

            <select name="department_id">
                <option value="">Tất cả phòng ban</option>
                <?php foreach ($departments as $department): ?>
                    <option
                        value="<?= $department['id'] ?>"
                        <?= (string)$departmentId === (string)$department['id'] ? 'selected' : '' ?>
                    >
                        <?= htmlspecialchars($department['department_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <select name="status">
                <option value="">Tất cả trạng thái</option>
                <option value="working" <?= $status === 'working' ? 'selected' : '' ?>>
                    Đang làm việc
                </option>
                <option value="on_leave" <?= $status === 'on_leave' ? 'selected' : '' ?>>
                    Đang nghỉ phép
                </option>
                <option value="resigned" <?= $status === 'resigned' ? 'selected' : '' ?>>
                    Đã nghỉ việc
                </option>
            </select>

            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-filter"></i> Lọc dữ liệu
            </button>

            <a href="<?= BASE_URL ?>/?page=personnel" class="btn btn-secondary">
                Làm mới
            </a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="data-table" style="width: 100%;">
            <thead>
                <tr>
                    <th>Mã nhân viên</th>
                    <th>Họ và tên</th>
                    <th>Phòng ban</th>
                    <th>Chức vụ</th>
                    <th>Trạng thái</th>
                    <th style="text-align: right;">Thông tin</th>
                </tr>
            </thead>

            <tbody>
                <?php if (!empty($employees)): ?>
                    <?php foreach ($employees as $employee): ?>
                        <?php
                        $stKey = $employee['employment_status'] ?? 'working';
                        $st = $statusLabels[$stKey] ?? [$stKey, 'badge-info'];
                        $infoPayload = [
                            'employee_code' => $employee['employee_code'] ?? '—',
                            'full_name' => $employee['full_name'] ?? '',
                            'department_name' => $employee['department_name'] ?? 'Chưa phân phòng ban',
                            'position_name' => $employee['position_name'] ?? 'Chưa có chức vụ',
                            'email' => !empty($employee['email']) ? $employee['email'] : '—',
                            'phone' => !empty($employee['phone']) ? $employee['phone'] : '—',
                            'hire_date' => !empty($employee['hire_date']) ? date('d/m/Y', strtotime($employee['hire_date'])) : '—',
                            'address' => !empty($employee['address']) ? $employee['address'] : 'Chưa cập nhật',
                            'status_label' => $st[0],
                            'status_class' => $st[1],
                        ];
                        ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($employee['employee_code'] ?? '') ?></strong>
                            </td>
                            <td><?= htmlspecialchars($employee['full_name'] ?? '') ?></td>
                            <td><?= htmlspecialchars($employee['department_name'] ?? 'Chưa phân phòng ban') ?></td>
                            <td><?= htmlspecialchars($employee['position_name'] ?? 'Chưa có chức vụ') ?></td>
                            <td>
                                <span class="badge <?= $st[1] ?>"><?= htmlspecialchars($st[0]) ?></span>
                            </td>
                            <td style="text-align: right;">
                                <button type="button"
                                        class="btn btn-secondary"
                                        style="padding: 6px 12px; font-size: 12px;"
                                        onclick='openPersonnelInfoModal(<?= json_encode($infoPayload, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) ?>)'>
                                    <i class="fa-solid fa-circle-info"></i> Thông tin
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="empty-data">
                            Không tìm thấy dữ liệu nhân sự phù hợp.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL THÔNG TIN NHÂN SỰ -->
<div class="ai-modal-backdrop" id="personnelInfoModal">
    <div class="ai-modal-box" style="max-width: 560px;">
        <div class="ai-modal-header">
            <div>
                <h3 id="piName">Thông tin nhân sự</h3>
                <p id="piCode" style="margin-top:4px;"></p>
            </div>
            <button type="button" class="ai-modal-close" onclick="closePersonnelInfoModal()">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="ai-modal-body">
            <div style="display:grid; grid-template-columns: 1fr 1fr; gap:12px; background:#f8fafc; padding:14px; border-radius:10px; margin-bottom:18px; font-size:13px;">
                <div>
                    <div style="color:#64748b; font-size:12px;">Phòng ban</div>
                    <strong id="piDept">—</strong>
                </div>
                <div>
                    <div style="color:#64748b; font-size:12px;">Chức vụ</div>
                    <strong id="piPos">—</strong>
                </div>
                <div>
                    <div style="color:#64748b; font-size:12px;">Email</div>
                    <strong id="piEmail">—</strong>
                </div>
                <div>
                    <div style="color:#64748b; font-size:12px;">Số điện thoại</div>
                    <strong id="piPhone">—</strong>
                </div>
                <div>
                    <div style="color:#64748b; font-size:12px;">Ngày vào làm</div>
                    <strong id="piHireDate">—</strong>
                </div>
                <div>
                    <div style="color:#64748b; font-size:12px;">Trạng thái làm việc</div>
                    <span id="piStatusBadge" class="badge"></span>
                </div>
                <div style="grid-column: 1 / -1;">
                    <div style="color:#64748b; font-size:12px;">Địa chỉ thường trú</div>
                    <strong id="piAddress">—</strong>
                </div>
            </div>

            <div style="display:flex; justify-content:flex-end;">
                <button type="button" class="btn btn-secondary" onclick="closePersonnelInfoModal()">Đóng</button>
            </div>
        </div>
    </div>
</div>

<script>
function openPersonnelInfoModal(p) {
    document.getElementById('piName').textContent = p.full_name || 'Thông tin nhân sự';
    document.getElementById('piCode').textContent = 'Mã nhân viên: ' + (p.employee_code || '—');
    document.getElementById('piDept').textContent = p.department_name || '—';
    document.getElementById('piPos').textContent = p.position_name || '—';
    document.getElementById('piEmail').textContent = p.email || '—';
    document.getElementById('piPhone').textContent = p.phone || '—';
    document.getElementById('piHireDate').textContent = p.hire_date || '—';
    document.getElementById('piAddress').textContent = p.address || 'Chưa cập nhật';

    const badge = document.getElementById('piStatusBadge');
    badge.className = 'badge ' + (p.status_class || 'badge-info');
    badge.textContent = p.status_label || '';

    document.getElementById('personnelInfoModal').classList.add('open');
}

function closePersonnelInfoModal() {
    document.getElementById('personnelInfoModal').classList.remove('open');
}

document.getElementById('personnelInfoModal').addEventListener('click', function (e) {
    if (e.target === this) {
        closePersonnelInfoModal();
    }
});
</script>

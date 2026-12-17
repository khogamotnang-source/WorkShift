<?php
$isAdminOrHr = in_array($_SESSION['user_role'] ?? '', ['admin', 'hr'], true);
$statusLabels = [
    'working' => ['Đang làm việc', 'badge-success'],
    'on_leave' => ['Nghỉ phép', 'badge-warning'],
    'resigned' => ['Đã nghỉ việc', 'badge-danger'],
];
$genderLabels = [
    'male' => 'Nam',
    'female' => 'Nữ',
    'other' => 'Khác',
];
?>

<div class="page-heading">
    <div>
        <h1>Quản lý nhân viên</h1>
        <p>Danh sách và thông tin nhân viên trong hệ thống WorkShift. Bấm "Chi tiết" để xem hoặc thao tác.</p>
    </div>

    <?php if ($isAdminOrHr): ?>
        <a href="<?= BASE_URL ?>/?page=employees&action=create" class="btn btn-primary">
            <i class="fa-solid fa-plus"></i> Thêm nhân viên
        </a>
    <?php endif; ?>
</div>

<?php if (!empty($_SESSION['success'])): ?>
    <div class="alert alert-success"><?= htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></div>
<?php endif; ?>
<?php if (!empty($_SESSION['error'])): ?>
    <div class="alert alert-error"><?= htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
<?php endif; ?>

<div class="content-card">

    <form method="GET" action="<?= BASE_URL ?>/" class="search-form">
        <input type="hidden" name="page" value="employees">

        <input
            type="text"
            name="keyword"
            placeholder="Tìm theo mã, tên, email, số điện thoại..."
            value="<?= htmlspecialchars($keyword ?? '') ?>"
        >

        <button type="submit" class="btn btn-primary">
            <i class="fa-solid fa-magnifying-glass"></i> Tìm kiếm
        </button>
    </form>

    <div class="table-responsive">
        <table class="data-table" style="width: 100%;">
            <thead>
                <tr>
                    <th>Nhân viên</th>
                    <th>Liên hệ</th>
                    <th>Phòng ban &amp; Chức vụ</th>
                    <th>Trạng thái</th>
                    <th style="text-align: right;">Chi tiết</th>
                </tr>
            </thead>

            <tbody>
                <?php if (!empty($employees)): ?>
                    <?php foreach ($employees as $employee): ?>
                        <?php
                        $stKey = $employee['employment_status'] ?? 'working';
                        $st = $statusLabels[$stKey] ?? [$stKey, 'badge-info'];
                        $empPayload = [
                            'id' => (int)$employee['id'],
                            'employee_code' => $employee['employee_code'] ?? '—',
                            'full_name' => $employee['full_name'] ?? '',
                            'gender' => $genderLabels[$employee['gender'] ?? ''] ?? '—',
                            'date_of_birth' => !empty($employee['date_of_birth']) ? date('d/m/Y', strtotime($employee['date_of_birth'])) : '—',
                            'email' => $employee['email'] ?? '—',
                            'phone' => $employee['phone'] ?? '—',
                            'address' => $employee['address'] ?? '—',
                            'hire_date' => !empty($employee['hire_date']) ? date('d/m/Y', strtotime($employee['hire_date'])) : '—',
                            'department_name' => $employee['department_name'] ?? 'Chưa phân công',
                            'position_name' => $employee['position_name'] ?? 'Chưa có chức vụ',
                            'status' => $stKey,
                            'status_label' => $st[0],
                            'status_class' => $st[1],
                        ];
                        ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($employee['full_name'] ?? '') ?></strong>
                                <div style="font-size: 12px; color: #64748b; margin-top: 2px;">
                                    <?= htmlspecialchars($employee['employee_code'] ?? '') ?>
                                </div>
                            </td>
                            <td>
                                <div><?= htmlspecialchars($employee['email'] ?: '—') ?></div>
                                <div style="font-size: 12px; color: #64748b; margin-top: 2px;">
                                    <?= htmlspecialchars($employee['phone'] ?: '—') ?>
                                </div>
                            </td>
                            <td>
                                <div><?= htmlspecialchars($employee['department_name'] ?? 'Chưa phân công') ?></div>
                                <div style="font-size: 12px; color: #64748b; margin-top: 2px;">
                                    <?= htmlspecialchars($employee['position_name'] ?? 'Chưa có chức vụ') ?>
                                </div>
                            </td>
                            <td>
                                <span class="badge <?= $st[1] ?>"><?= htmlspecialchars($st[0]) ?></span>
                            </td>
                            <td style="text-align: right;">
                                <button type="button"
                                        class="btn btn-secondary"
                                        style="padding: 6px 12px; font-size: 12px;"
                                        onclick='openEmployeeDetailModal(<?= json_encode($empPayload, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) ?>)'>
                                    <i class="fa-regular fa-eye"></i> Chi tiết
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="empty-data">
                            Chưa có dữ liệu nhân viên.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

<!-- MODAL CHI TIẾT & THAO TÁC NHÂN VIÊN -->
<div class="ai-modal-backdrop" id="employeeDetailModal">
    <div class="ai-modal-box" style="max-width: 580px;">
        <div class="ai-modal-header">
            <div>
                <h3 id="edName">Hồ sơ nhân viên</h3>
                <p id="edCode" style="margin-top:4px;"></p>
            </div>
            <button type="button" class="ai-modal-close" onclick="closeEmployeeDetailModal()">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="ai-modal-body">
            <div style="display:grid; grid-template-columns: 1fr 1fr; gap:12px; background:#f8fafc; padding:14px; border-radius:10px; margin-bottom:18px; font-size:13px;">
                <div>
                    <div style="color:#64748b; font-size:12px;">Phòng ban</div>
                    <strong id="edDept">—</strong>
                </div>
                <div>
                    <div style="color:#64748b; font-size:12px;">Chức vụ</div>
                    <strong id="edPos">—</strong>
                </div>
                <div>
                    <div style="color:#64748b; font-size:12px;">Email</div>
                    <strong id="edEmail">—</strong>
                </div>
                <div>
                    <div style="color:#64748b; font-size:12px;">Số điện thoại</div>
                    <strong id="edPhone">—</strong>
                </div>
                <div>
                    <div style="color:#64748b; font-size:12px;">Giới tính / Ngày sinh</div>
                    <strong id="edGenderDob">—</strong>
                </div>
                <div>
                    <div style="color:#64748b; font-size:12px;">Ngày vào làm</div>
                    <strong id="edHireDate">—</strong>
                </div>
                <div style="grid-column: 1 / -1;">
                    <div style="color:#64748b; font-size:12px;">Địa chỉ</div>
                    <strong id="edAddress">—</strong>
                </div>
                <div>
                    <div style="color:#64748b; font-size:12px;">Trạng thái</div>
                    <span id="edStatusBadge" class="badge"></span>
                </div>
            </div>

            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; border-top:1px solid #f1f5f9; padding-top:16px;">
                <div style="display:flex; gap:8px; flex-wrap:wrap;">
                    <a id="edShowLink" href="#" class="btn btn-secondary">
                        <i class="fa-solid fa-id-card"></i> Xem hồ sơ đầy đủ
                    </a>
                    <?php if ($isAdminOrHr): ?>
                        <a id="edEditLink" href="#" class="btn btn-primary">
                            <i class="fa-solid fa-pen-to-square"></i> Chỉnh sửa
                        </a>
                        <form id="edDeactivateForm" method="POST" action="<?= BASE_URL ?>/?page=employees&action=delete" style="margin:0;"
                              onsubmit="return confirm('Bạn có chắc chắn muốn ngừng hoạt động nhân viên này? Tài khoản liên kết sẽ bị khóa và hợp đồng đang hiệu lực sẽ bị chấm dứt.');">
                            <input type="hidden" name="id" id="edDeactivateId" value="">
                            <button type="submit" class="btn btn-danger">
                                <i class="fa-solid fa-user-slash"></i> Ngừng hoạt động
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
                <button type="button" class="btn btn-secondary" onclick="closeEmployeeDetailModal()">Đóng</button>
            </div>
        </div>
    </div>
</div>

<script>
const EMP_BASE_URL = <?= json_encode(BASE_URL) ?>;

function openEmployeeDetailModal(emp) {
    document.getElementById('edName').textContent = emp.full_name || 'Hồ sơ nhân viên';
    document.getElementById('edCode').textContent = 'Mã nhân viên: ' + (emp.employee_code || '—');
    document.getElementById('edDept').textContent = emp.department_name || '—';
    document.getElementById('edPos').textContent = emp.position_name || '—';
    document.getElementById('edEmail').textContent = emp.email || '—';
    document.getElementById('edPhone').textContent = emp.phone || '—';
    document.getElementById('edGenderDob').textContent = (emp.gender || '—') + ' · ' + (emp.date_of_birth || '—');
    document.getElementById('edHireDate').textContent = emp.hire_date || '—';
    document.getElementById('edAddress').textContent = emp.address || '—';

    const stBadge = document.getElementById('edStatusBadge');
    stBadge.className = 'badge ' + (emp.status_class || 'badge-info');
    stBadge.textContent = emp.status_label || emp.status;

    document.getElementById('edShowLink').href = EMP_BASE_URL + '/?page=employees&action=show&id=' + emp.id;

    const editLink = document.getElementById('edEditLink');
    if (editLink) {
        editLink.href = EMP_BASE_URL + '/?page=employees&action=edit&id=' + emp.id;
    }

    const deactForm = document.getElementById('edDeactivateForm');
    const deactId = document.getElementById('edDeactivateId');
    if (deactForm && deactId) {
        deactId.value = emp.id;
        deactForm.style.display = (emp.status !== 'resigned') ? '' : 'none';
    }

    document.getElementById('employeeDetailModal').classList.add('open');
}

function closeEmployeeDetailModal() {
    document.getElementById('employeeDetailModal').classList.remove('open');
}

document.getElementById('employeeDetailModal').addEventListener('click', function (e) {
    if (e.target === this) {
        closeEmployeeDetailModal();
    }
});
</script>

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
        <p>Bấm "Chi tiết" từng đơn để xem đầy đủ lý do và thực hiện duyệt hoặc từ chối an toàn.</p>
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
        <table class="data-table" style="width: 100%;">
            <thead>
                <tr>
                    <th>Nhân viên</th>
                    <th>Loại đơn</th>
                    <th>Ngày &amp; Giờ</th>
                    <th>Trạng thái</th>
                    <th style="text-align: right;">Chi tiết</th>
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
                        $timeText = $isOt
                            ? ('+' . number_format((float)$req['overtime_hours'], 1) . ' giờ OT')
                            : (substr((string)$req['check_in'], 0, 5) . ' – ' . substr((string)$req['check_out'], 0, 5));

                        $detailPayload = [
                            'id' => (int)$req['id'],
                            'employee_name' => $req['employee_name'] ?? '',
                            'employee_code' => $req['employee_code'] ?? '',
                            'department_name' => $req['department_name'] ?? '—',
                            'type_label' => $isOt ? 'Đăng ký tăng ca (OT)' : 'Giải trình chấm công',
                            'is_ot' => $isOt,
                            'work_date' => date('d/m/Y', strtotime($req['work_date'])),
                            'time_text' => $timeText,
                            'reason' => $req['reason'] ?? '',
                            'status' => $req['status'],
                            'status_label' => $st[0],
                            'status_class' => $st[1],
                            'approver_name' => $req['approver_name'] ?? '',
                        ];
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
                                <span class="badge <?= $isOt ? 'badge-info' : 'badge-warning' ?>">
                                    <?= $isOt ? 'Tăng ca (OT)' : 'Giải trình công' ?>
                                </span>
                            </td>
                            <td style="white-space: nowrap;">
                                <strong><?= date('d/m/Y', strtotime($req['work_date'])) ?></strong>
                                <div style="font-size: 12px; color: #475569; margin-top: 2px;">
                                    <?= htmlspecialchars($timeText) ?>
                                </div>
                            </td>
                            <td>
                                <span class="badge <?= $st[1] ?>"><?= $st[0] ?></span>
                            </td>
                            <td style="text-align: right;">
                                <button type="button"
                                        class="btn btn-secondary"
                                        style="padding: 6px 12px; font-size: 12px;"
                                        onclick='openRequestDetailModal(<?= json_encode($detailPayload, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) ?>)'>
                                    <i class="fa-regular fa-eye"></i> Chi tiết
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL CHI TIẾT & DUYỆT ĐƠN -->
<div class="ai-modal-backdrop" id="requestDetailModal">
    <div class="ai-modal-box" style="max-width: 540px;">
        <div class="ai-modal-header">
            <div>
                <h3 id="rdTitle">Chi tiết đơn #</h3>
                <p id="rdSubtitle" style="margin-top:4px;"></p>
            </div>
            <button type="button" class="ai-modal-close" onclick="closeRequestDetailModal()">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="ai-modal-body">
            <div style="display:grid; grid-template-columns: 1fr 1fr; gap:12px; background:#f8fafc; padding:14px; border-radius:10px; margin-bottom:16px; font-size:13px;">
                <div>
                    <div style="color:#64748b; font-size:12px;">Nhân viên</div>
                    <strong id="rdEmployee">—</strong>
                </div>
                <div>
                    <div style="color:#64748b; font-size:12px;">Phòng ban</div>
                    <strong id="rdDepartment">—</strong>
                </div>
                <div>
                    <div style="color:#64748b; font-size:12px;">Ngày làm việc</div>
                    <strong id="rdDate">—</strong>
                </div>
                <div>
                    <div style="color:#64748b; font-size:12px;">Chi tiết giờ / OT</div>
                    <strong id="rdTime">—</strong>
                </div>
            </div>

            <div style="margin-bottom: 16px;">
                <div style="font-size:12px; font-weight:600; color:#475569; margin-bottom:6px;">Lý do chi tiết</div>
                <div id="rdReason" style="background:#fff; border:1px solid #e2e8f0; border-radius:10px; padding:12px 14px; font-size:13px; color:#0f172a; line-height:1.5; white-space: pre-wrap;"></div>
            </div>

            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 18px; font-size:13px;">
                <div>
                    Trạng thái: <span id="rdStatusBadge" class="badge"></span>
                </div>
                <div id="rdApprover" style="color:#64748b; font-size:12px;"></div>
            </div>

            <div id="rdActionRow" style="display:flex; justify-content:flex-end; gap:10px; border-top:1px solid #f1f5f9; padding-top:16px;">
                <button type="button" class="btn btn-secondary" onclick="closeRequestDetailModal()">Đóng</button>

                <form method="post" action="<?= BASE_URL ?>/?page=attendance-requests&action=updateStatus" style="margin:0;" id="rdRejectForm">
                    <input type="hidden" name="id" id="rdRejectId" value="">
                    <input type="hidden" name="status" value="rejected">
                    <button type="submit" class="btn btn-danger"
                            onclick="return confirm('Xác nhận TỪ CHỐI đơn này?');">
                        <i class="fa-solid fa-xmark"></i> Từ chối đơn
                    </button>
                </form>

                <form method="post" action="<?= BASE_URL ?>/?page=attendance-requests&action=updateStatus" style="margin:0;" id="rdApproveForm">
                    <input type="hidden" name="id" id="rdApproveId" value="">
                    <input type="hidden" name="status" value="approved">
                    <button type="submit" class="btn btn-success"
                            onclick="return confirm('Xác nhận DUYỆT đơn này?');">
                        <i class="fa-solid fa-check"></i> Duyệt đơn
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function openRequestDetailModal(data) {
    document.getElementById('rdTitle').textContent = 'Chi tiết đơn #' + data.id;
    document.getElementById('rdSubtitle').textContent = data.type_label;
    document.getElementById('rdEmployee').textContent = data.employee_name + (data.employee_code ? ' (' + data.employee_code + ')' : '');
    document.getElementById('rdDepartment').textContent = data.department_name || '—';
    document.getElementById('rdDate').textContent = data.work_date;
    document.getElementById('rdTime').textContent = data.time_text;
    document.getElementById('rdReason').textContent = data.reason || '—';

    const badge = document.getElementById('rdStatusBadge');
    badge.className = 'badge ' + (data.status_class || 'badge-info');
    badge.textContent = data.status_label || '';

    const approverEl = document.getElementById('rdApprover');
    approverEl.textContent = (data.status !== 'pending' && data.approver_name)
        ? ('Người xử lý: ' + data.approver_name)
        : '';

    const isPending = (data.status === 'pending');
    document.getElementById('rdApproveForm').style.display = isPending ? '' : 'none';
    document.getElementById('rdRejectForm').style.display = isPending ? '' : 'none';
    document.getElementById('rdApproveId').value = data.id;
    document.getElementById('rdRejectId').value = data.id;

    document.getElementById('requestDetailModal').classList.add('open');
}

function closeRequestDetailModal() {
    document.getElementById('requestDetailModal').classList.remove('open');
}

document.getElementById('requestDetailModal').addEventListener('click', function (e) {
    if (e.target === this) {
        closeRequestDetailModal();
    }
});
</script>

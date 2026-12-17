<?php
$statusLabels = [
    'pending' => ['Chờ duyệt', 'badge-warning'],
    'approved' => ['Đã duyệt', 'badge-success'],
    'rejected' => ['Từ chối', 'badge-danger'],
];
?>

<div class="page-heading">
    <div>
        <h1>Quản lý nghỉ phép</h1>
        <p>Danh sách đơn xin nghỉ phép. Bấm "Chi tiết" để xem lý do và thực hiện duyệt hoặc từ chối an toàn.</p>
    </div>
</div>

<div class="content-card">

    <?php if (!empty($_SESSION['error'])): ?>
        <div class="alert alert-error">
            <?= htmlspecialchars($_SESSION['error']) ?>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <?php if (!empty($_SESSION['success'])): ?>
        <div class="alert alert-success">
            <?= htmlspecialchars($_SESSION['success']) ?>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <form method="GET" action="<?= BASE_URL ?>/" class="search-form">
        <input type="hidden" name="page" value="leaves">

        <input
            type="text"
            name="keyword"
            placeholder="Tìm theo mã nhân viên hoặc tên nhân viên..."
            value="<?= htmlspecialchars($keyword ?? '') ?>"
        >

        <select name="status">
            <option value="">Tất cả trạng thái</option>
            <option value="pending" <?= ($status ?? '') === 'pending' ? 'selected' : '' ?>>Chờ duyệt</option>
            <option value="approved" <?= ($status ?? '') === 'approved' ? 'selected' : '' ?>>Đã duyệt</option>
            <option value="rejected" <?= ($status ?? '') === 'rejected' ? 'selected' : '' ?>>Từ chối</option>
        </select>

        <button type="submit" class="btn btn-primary">
            <i class="fa-solid fa-magnifying-glass"></i> Tìm kiếm
        </button>
    </form>

    <div class="table-responsive">
        <table class="data-table" style="width: 100%;">
            <thead>
                <tr>
                    <th style="width: 55px;">STT</th>
                    <th>Nhân viên</th>
                    <th>Thời gian nghỉ</th>
                    <th>Trạng thái</th>
                    <th style="text-align: right;">Chi tiết</th>
                </tr>
            </thead>

            <tbody>
                <?php if (!empty($leaveRequests)): ?>
                    <?php foreach ($leaveRequests as $index => $leave): ?>
                        <?php
                        $stKey = $leave['status'] ?? 'pending';
                        $st = $statusLabels[$stKey] ?? [$stKey, 'badge-info'];
                        $startText = !empty($leave['start_date']) ? date('d/m/Y', strtotime($leave['start_date'])) : '—';
                        $endText = !empty($leave['end_date']) ? date('d/m/Y', strtotime($leave['end_date'])) : '—';
                        $leaveDays = (int)($leave['leave_days'] ?? 0);

                        $leavePayload = [
                            'id' => (int)$leave['id'],
                            'full_name' => $leave['full_name'] ?? '',
                            'employee_code' => $leave['employee_code'] ?? '',
                            'department_name' => $leave['department_name'] ?? 'Chưa phân phòng ban',
                            'start_date' => $startText,
                            'end_date' => $endText,
                            'leave_days' => $leaveDays,
                            'reason' => $leave['reason'] ?? '',
                            'status' => $stKey,
                            'status_label' => $st[0],
                            'status_class' => $st[1],
                            'approver_name' => $leave['approver_name'] ?? 'Chưa xử lý',
                        ];
                        ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td>
                                <strong><?= htmlspecialchars($leave['full_name']) ?></strong>
                                <div style="font-size: 12px; color: #64748b; margin-top: 2px;">
                                    <?= htmlspecialchars($leave['employee_code']) ?> · <?= htmlspecialchars($leave['department_name'] ?? 'Chưa phân phòng ban') ?>
                                </div>
                            </td>
                            <td style="white-space: nowrap;">
                                <strong><?= $startText ?> → <?= $endText ?></strong>
                                <div style="font-size: 12px; color: #2563eb; font-weight: 600; margin-top: 2px;">
                                    <?= $leaveDays ?> ngày
                                </div>
                            </td>
                            <td>
                                <span class="badge <?= $st[1] ?>"><?= htmlspecialchars($st[0]) ?></span>
                            </td>
                            <td style="text-align: right;">
                                <button type="button"
                                        class="btn btn-secondary"
                                        style="padding: 6px 12px; font-size: 12px;"
                                        onclick='openLeaveDetailModal(<?= json_encode($leavePayload, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) ?>)'>
                                    <i class="fa-regular fa-eye"></i> Chi tiết
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align:center; padding: 28px; color: #64748b;">
                            Chưa có đơn nghỉ phép nào.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

<!-- MODAL CHI TIẾT & DUYỆT ĐƠN NGHỈ PHÉP -->
<div class="ai-modal-backdrop" id="leaveDetailModal">
    <div class="ai-modal-box" style="max-width: 540px;">
        <div class="ai-modal-header">
            <div>
                <h3 id="ldTitle">Chi tiết đơn nghỉ phép #</h3>
                <p id="ldEmployee" style="margin-top:4px;"></p>
            </div>
            <button type="button" class="ai-modal-close" onclick="closeLeaveDetailModal()">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="ai-modal-body">
            <div style="display:grid; grid-template-columns: 1fr 1fr; gap:12px; background:#f8fafc; padding:14px; border-radius:10px; margin-bottom:16px; font-size:13px;">
                <div>
                    <div style="color:#64748b; font-size:12px;">Mã nhân viên</div>
                    <strong id="ldCode">—</strong>
                </div>
                <div>
                    <div style="color:#64748b; font-size:12px;">Phòng ban</div>
                    <strong id="ldDept">—</strong>
                </div>
                <div>
                    <div style="color:#64748b; font-size:12px;">Thời gian nghỉ</div>
                    <strong id="ldRange">—</strong>
                </div>
                <div>
                    <div style="color:#64748b; font-size:12px;">Số ngày nghỉ</div>
                    <strong id="ldDays">—</strong>
                </div>
            </div>

            <div style="margin-bottom: 16px;">
                <div style="font-size:12px; font-weight:600; color:#475569; margin-bottom:6px;">Lý do nghỉ phép</div>
                <div id="ldReason" style="background:#fff; border:1px solid #e2e8f0; border-radius:10px; padding:12px 14px; font-size:13px; color:#0f172a; line-height:1.5; white-space: pre-wrap;"></div>
            </div>

            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 18px; font-size:13px;">
                <div>
                    Trạng thái: <span id="ldStatusBadge" class="badge"></span>
                </div>
                <div id="ldApprover" style="color:#64748b; font-size:12px;"></div>
            </div>

            <div style="display:flex; justify-content:flex-end; gap:10px; border-top:1px solid #f1f5f9; padding-top:16px;">
                <button type="button" class="btn btn-secondary" onclick="closeLeaveDetailModal()">Đóng</button>

                <form method="POST" action="<?= BASE_URL ?>/?page=leaves&action=updateStatus" style="margin:0;" id="ldRejectForm">
                    <input type="hidden" name="id" id="ldRejectId" value="">
                    <input type="hidden" name="status" value="rejected">
                    <button type="submit" class="btn btn-danger"
                            onclick="return confirm('Bạn có chắc chắn muốn TỪ CHỐI đơn nghỉ phép này?');">
                        <i class="fa-solid fa-xmark"></i> Từ chối đơn
                    </button>
                </form>

                <form method="POST" action="<?= BASE_URL ?>/?page=leaves&action=updateStatus" style="margin:0;" id="ldApproveForm">
                    <input type="hidden" name="id" id="ldApproveId" value="">
                    <input type="hidden" name="status" value="approved">
                    <button type="submit" class="btn btn-success"
                            onclick="return confirm('Bạn có chắc chắn muốn DUYỆT đơn nghỉ phép này?');">
                        <i class="fa-solid fa-check"></i> Duyệt đơn
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function openLeaveDetailModal(l) {
    document.getElementById('ldTitle').textContent = 'Chi tiết đơn nghỉ phép #' + l.id;
    document.getElementById('ldEmployee').textContent = l.full_name || '';
    document.getElementById('ldCode').textContent = l.employee_code || '—';
    document.getElementById('ldDept').textContent = l.department_name || '—';
    document.getElementById('ldRange').textContent = l.start_date + ' → ' + l.end_date;
    document.getElementById('ldDays').textContent = (l.leave_days || 0) + ' ngày';
    document.getElementById('ldReason').textContent = l.reason || '—';

    const badge = document.getElementById('ldStatusBadge');
    badge.className = 'badge ' + (l.status_class || 'badge-info');
    badge.textContent = l.status_label || '';

    document.getElementById('ldApprover').textContent = (l.status !== 'pending' && l.approver_name)
        ? ('Người xử lý: ' + l.approver_name)
        : '';

    const isPending = (l.status === 'pending');
    document.getElementById('ldApproveForm').style.display = isPending ? '' : 'none';
    document.getElementById('ldRejectForm').style.display = isPending ? '' : 'none';
    document.getElementById('ldApproveId').value = l.id;
    document.getElementById('ldRejectId').value = l.id;

    document.getElementById('leaveDetailModal').classList.add('open');
}

function closeLeaveDetailModal() {
    document.getElementById('leaveDetailModal').classList.remove('open');
}

document.getElementById('leaveDetailModal').addEventListener('click', function (e) {
    if (e.target === this) {
        closeLeaveDetailModal();
    }
});
</script>

<?php
$statusLabels = [
    'pending' => ['Chờ duyệt', 'badge-warning'],
    'approved' => ['Đã duyệt', 'badge-success'],
    'rejected' => ['Từ chối', 'badge-danger'],
];
?>

<div class="page-heading">
    <div>
        <h1>Giải trình chấm công & Đăng ký OT</h1>
        <p>Gửi yêu cầu bổ sung giờ công khi quên chấm công hoặc đăng ký làm thêm giờ.</p>
    </div>
</div>

<?php if (!empty($_SESSION['success'])): ?>
    <div class="alert alert-success"><?= htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></div>
<?php endif; ?>
<?php if (!empty($_SESSION['error'])): ?>
    <div class="alert alert-error"><?= htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
<?php endif; ?>

<div class="content-card" style="margin-bottom: 24px;">
    <h3 style="margin-top: 0; margin-bottom: 16px;">Tạo đơn mới</h3>

    <form method="post" action="<?= BASE_URL ?>/?page=attendance-requests&action=store" class="form-grid" id="arForm">
        <div class="form-group">
            <label for="request_type">Loại đơn *</label>
            <select id="request_type" name="request_type" required>
                <option value="correction">Giải trình chấm công (quên check-in/out)</option>
                <option value="overtime">Đăng ký tăng ca (OT)</option>
            </select>
        </div>

        <div class="form-group">
            <label for="work_date">Ngày làm việc *</label>
            <input type="date" id="work_date" name="work_date" value="<?= date('Y-m-d') ?>" required>
        </div>

        <div class="form-group ar-correction-field">
            <label for="check_in">Giờ vào *</label>
            <input type="time" id="check_in" name="check_in" value="08:00">
        </div>

        <div class="form-group ar-correction-field">
            <label for="check_out">Giờ ra *</label>
            <input type="time" id="check_out" name="check_out" value="17:00">
        </div>

        <div class="form-group ar-ot-field" style="display: none;">
            <label for="overtime_hours">Số giờ tăng ca (OT) *</label>
            <input type="number" id="overtime_hours" name="overtime_hours" step="0.5" min="0.5" max="12" value="2">
        </div>

        <div class="form-group" style="grid-column: 1 / -1;">
            <label for="reason">Lý do *</label>
            <textarea id="reason" name="reason" rows="2" required placeholder="Nhập lý do chi tiết..."></textarea>
        </div>

        <div style="grid-column: 1 / -1;">
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-paper-plane"></i> Gửi đơn
            </button>
        </div>
    </form>
</div>

<div class="content-card">
    <h3 style="margin-top: 0; margin-bottom: 16px;">Lịch sử đơn của tôi</h3>

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Loại đơn</th>
                    <th>Ngày</th>
                    <th>Chi tiết giờ</th>
                    <th>Lý do</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($requests)): ?>
                    <tr>
                        <td colspan="6" style="text-align:center; padding: 28px; color: var(--text-muted);">
                            Bạn chưa gửi đơn giải trình hoặc tăng ca nào.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($requests as $req): ?>
                        <?php
                        $isOt = ($req['request_type'] === 'overtime');
                        $st = $statusLabels[$req['status']] ?? ['Không rõ', 'badge-info'];
                        ?>
                        <tr>
                            <td>
                                <span class="badge <?= $isOt ? 'badge-info' : 'badge-warning' ?>">
                                    <?= $isOt ? 'Tăng ca (OT)' : 'Giải trình công' ?>
                                </span>
                            </td>
                            <td><?= date('d/m/Y', strtotime($req['work_date'])) ?></td>
                            <td>
                                <?php if ($isOt): ?>
                                    <strong>+<?= number_format((float)$req['overtime_hours'], 1) ?> giờ</strong>
                                <?php else: ?>
                                    <?= htmlspecialchars(substr((string)$req['check_in'], 0, 5)) ?> -
                                    <?= htmlspecialchars(substr((string)$req['check_out'], 0, 5)) ?>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($req['reason']) ?></td>
                            <td>
                                <span class="badge <?= $st[1] ?>"><?= $st[0] ?></span>
                                <?php if (!empty($req['approver_name']) && $req['status'] !== 'pending'): ?>
                                    <div style="font-size: 11px; color: var(--text-muted); margin-top: 3px;">
                                        Bởi: <?= htmlspecialchars($req['approver_name']) ?>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($req['status'] === 'pending'): ?>
                                    <form method="post" action="<?= BASE_URL ?>/?page=attendance-requests&action=cancel" style="margin:0;">
                                        <input type="hidden" name="id" value="<?= (int)$req['id'] ?>">
                                        <button type="submit" class="btn btn-danger" style="padding: 6px 10px; font-size: 12px;"
                                                onclick="return confirm('Bạn chắc chắn muốn hủy đơn này?');">
                                            Hủy đơn
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <span style="color: var(--text-muted); font-size: 12px;">—</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const typeSelect = document.getElementById('request_type');
    const corrFields = document.querySelectorAll('.ar-correction-field');
    const otFields = document.querySelectorAll('.ar-ot-field');

    function syncFields() {
        const isOt = typeSelect.value === 'overtime';
        corrFields.forEach(el => el.style.display = isOt ? 'none' : '');
        otFields.forEach(el => el.style.display = isOt ? '' : 'none');
    }

    typeSelect.addEventListener('change', syncFields);
    syncFields();
});
</script>

<?php
$emp = $employee ?? [];
$contract = $activeContract ?? null;
$contractTypeLabels = [
    'probation' => 'Thử việc',
    'fixed_term' => 'Có thời hạn',
    'indefinite' => 'Không thời hạn',
];
?>

<div class="page-heading">
    <div>
        <h1>Hồ sơ cá nhân của tôi</h1>
        <p>Thông tin nhân sự, hợp đồng lao động và quỹ phép năm <?= date('Y') ?>.</p>
    </div>

    <a href="<?= BASE_URL ?>/?page=users&action=changePassword" class="btn btn-secondary">
        <i class="fa-solid fa-key"></i> Đổi mật khẩu
    </a>
</div>

<div class="dashboard-grid">
    <div class="content-card">
        <div class="section-heading">
            <div>
                <h3>Thông tin cá nhân</h3>
                <p>Mã nhân viên: <strong><?= htmlspecialchars($emp['employee_code'] ?? '—') ?></strong></p>
            </div>
            <i class="fa-solid fa-id-card"></i>
        </div>

        <table class="data-table">
            <tbody>
                <tr>
                    <th style="width: 180px;">Họ và tên</th>
                    <td><strong><?= htmlspecialchars($emp['full_name'] ?? '—') ?></strong></td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td><?= htmlspecialchars($emp['email'] ?? '—') ?></td>
                </tr>
                <tr>
                    <th>Số điện thoại</th>
                    <td><?= htmlspecialchars($emp['phone'] ?? '—') ?></td>
                </tr>
                <tr>
                    <th>Phòng ban</th>
                    <td><?= htmlspecialchars($emp['department_name'] ?? '—') ?></td>
                </tr>
                <tr>
                    <th>Chức vụ</th>
                    <td><?= htmlspecialchars($emp['position_name'] ?? '—') ?></td>
                </tr>
                <tr>
                    <th>Ngày vào làm</th>
                    <td><?= !empty($emp['hire_date']) ? date('d/m/Y', strtotime($emp['hire_date'])) : '—' ?></td>
                </tr>
                <tr>
                    <th>Trạng thái</th>
                    <td>
                        <span class="badge <?= ($emp['employment_status'] ?? '') === 'working' ? 'badge-success' : 'badge-danger' ?>">
                            <?= ($emp['employment_status'] ?? '') === 'working' ? 'Đang làm việc' : 'Đã nghỉ việc' ?>
                        </span>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="content-card">
        <div class="section-heading">
            <div>
                <h3>Hợp đồng &amp; Quỹ phép năm <?= date('Y') ?></h3>
                <p>Thông tin hợp đồng hiệu lực và ngày phép còn lại</p>
            </div>
            <i class="fa-solid fa-file-signature"></i>
        </div>

        <div class="dashboard-mini-stats" style="margin-bottom: 20px;">
            <div>
                <span class="mini-label">Định mức phép năm</span>
                <strong><?= (int)($annualQuota ?? 12) ?> ngày</strong>
            </div>
            <div>
                <span class="mini-label">Đã sử dụng</span>
                <strong><?= number_format((float)($usedLeaveDays ?? 0), 1) ?> ngày</strong>
            </div>
            <div>
                <span class="mini-label">Còn lại</span>
                <strong style="color:#16a34a;"><?= number_format((float)($remainingLeaveDays ?? 0), 1) ?> ngày</strong>
            </div>
        </div>

        <?php if ($contract): ?>
            <table class="data-table">
                <tbody>
                    <tr>
                        <th style="width: 180px;">Mã hợp đồng</th>
                        <td><strong><?= htmlspecialchars($contract->contract_code ?? '') ?></strong></td>
                    </tr>
                    <tr>
                        <th>Loại hợp đồng</th>
                        <td><?= htmlspecialchars($contractTypeLabels[$contract->contract_type ?? ''] ?? ($contract->contract_type ?? '—')) ?></td>
                    </tr>
                    <tr>
                        <th>Lương cơ bản</th>
                        <td><strong><?= number_format((float)($contract->base_salary ?? 0), 0, ',', '.') ?> đ</strong></td>
                    </tr>
                    <tr>
                        <th>Thời hạn</th>
                        <td>
                            <?= !empty($contract->start_date) ? date('d/m/Y', strtotime($contract->start_date)) : '—' ?>
                            →
                            <?= !empty($contract->end_date) ? date('d/m/Y', strtotime($contract->end_date)) : 'Không xác định' ?>
                        </td>
                    </tr>
                </tbody>
            </table>
        <?php else: ?>
            <p style="color: var(--text-muted);">Hiện chưa có hợp đồng lao động đang hiệu lực.</p>
        <?php endif; ?>
    </div>
</div>

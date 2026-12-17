<?php
$user = $user ?? [];
$emp = $employee ?? null;
$contract = $activeContract ?? null;

$roleLabels = [
    'admin' => ['Administrator', 'badge-danger'],
    'hr' => ['Nhân sự (HR)', 'badge-info'],
    'manager' => ['Quản lý (Manager)', 'badge-warning'],
    'employee' => ['Nhân viên', 'badge-success'],
];
$genderLabels = [
    'male' => 'Nam',
    'female' => 'Nữ',
    'other' => 'Khác',
];
$empStatusLabels = [
    'working' => ['Đang làm việc', 'badge-success'],
    'on_leave' => ['Đang nghỉ phép', 'badge-warning'],
    'resigned' => ['Đã nghỉ việc', 'badge-danger'],
];
$contractTypeLabels = [
    'probation' => 'Thử việc',
    'fixed_term' => 'Có thời hạn',
    'indefinite' => 'Không thời hạn',
];

$rInfo = $roleLabels[$user['role'] ?? ''] ?? [($user['role'] ?? 'Người dùng'), 'badge-info'];
?>

<div class="page-heading">
    <div>
        <h1>Thông tin tài khoản</h1>
        <p>Thông tin đăng nhập, hồ sơ cá nhân, chức vụ, phòng ban và ngày vào làm của bạn.</p>
    </div>

    <a href="<?= BASE_URL ?>/?page=users&action=changePassword" class="btn btn-secondary">
        <i class="fa-solid fa-key"></i> Đổi mật khẩu
    </a>
</div>

<?php if (!empty($_SESSION['success'])): ?>
    <div class="alert alert-success"><?= htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></div>
<?php endif; ?>
<?php if (!empty($_SESSION['error'])): ?>
    <div class="alert alert-error"><?= htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
<?php endif; ?>

<div class="dashboard-grid" style="margin-bottom: 24px;">
    <!-- THÔNG TIN TÀI KHOẢN -->
    <div class="content-card">
        <div class="section-heading">
            <div>
                <h3>Tài khoản hệ thống</h3>
                <p>Thông tin đăng nhập và phân quyền</p>
            </div>
            <i class="fa-solid fa-user-shield"></i>
        </div>

        <table class="data-table">
            <tbody>
                <tr>
                    <th style="width: 170px;">Họ và tên</th>
                    <td><strong><?= htmlspecialchars($user['full_name'] ?? '—') ?></strong></td>
                </tr>
                <tr>
                    <th>Email đăng nhập</th>
                    <td><?= htmlspecialchars($user['email'] ?? '—') ?></td>
                </tr>
                <tr>
                    <th>Vai trò</th>
                    <td><span class="badge <?= $rInfo[1] ?>"><?= htmlspecialchars($rInfo[0]) ?></span></td>
                </tr>
                <tr>
                    <th>Trạng thái</th>
                    <td>
                        <?php if (($user['status'] ?? '') === 'active'): ?>
                            <span class="badge badge-success">Đang hoạt động</span>
                        <?php else: ?>
                            <span class="badge badge-danger">Đã khóa</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <tr>
                    <th>Đăng nhập gần nhất</th>
                    <td><?= !empty($user['last_login']) ? date('d/m/Y H:i', strtotime($user['last_login'])) : 'Chưa ghi nhận' ?></td>
                </tr>
                <tr>
                    <th>Ngày tạo tài khoản</th>
                    <td><?= !empty($user['created_at']) ? date('d/m/Y', strtotime($user['created_at'])) : '—' ?></td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- THÔNG TIN CÁ NHÂN & CÔNG VIỆC -->
    <div class="content-card">
        <div class="section-heading">
            <div>
                <h3>Thông tin cá nhân &amp; Công việc</h3>
                <p>Chức vụ, phòng ban và ngày vào làm</p>
            </div>
            <i class="fa-solid fa-id-card"></i>
        </div>

        <?php if ($emp): ?>
            <?php
            $stKey = $emp['employment_status'] ?? 'working';
            $st = $empStatusLabels[$stKey] ?? [$stKey, 'badge-info'];
            ?>
            <table class="data-table">
                <tbody>
                    <tr>
                        <th style="width: 170px;">Mã nhân viên</th>
                        <td><strong><?= htmlspecialchars($emp['employee_code'] ?? '—') ?></strong></td>
                    </tr>
                    <tr>
                        <th>Phòng ban</th>
                        <td><strong><?= htmlspecialchars($emp['department_name'] ?? 'Chưa phân công') ?></strong></td>
                    </tr>
                    <tr>
                        <th>Chức vụ</th>
                        <td><strong><?= htmlspecialchars($emp['position_name'] ?? 'Chưa có chức vụ') ?></strong></td>
                    </tr>
                    <tr>
                        <th>Ngày vào làm</th>
                        <td><strong><?= !empty($emp['hire_date']) ? date('d/m/Y', strtotime($emp['hire_date'])) : '—' ?></strong></td>
                    </tr>
                    <tr>
                        <th>Trạng thái làm việc</th>
                        <td><span class="badge <?= $st[1] ?>"><?= htmlspecialchars($st[0]) ?></span></td>
                    </tr>
                    <tr>
                        <th>Giới tính / Ngày sinh</th>
                        <td>
                            <?= htmlspecialchars($genderLabels[$emp['gender'] ?? ''] ?? '—') ?>
                            ·
                            <?= !empty($emp['date_of_birth']) ? date('d/m/Y', strtotime($emp['date_of_birth'])) : '—' ?>
                        </td>
                    </tr>
                    <tr>
                        <th>Số điện thoại</th>
                        <td><?= htmlspecialchars(!empty($emp['phone']) ? $emp['phone'] : '—') ?></td>
                    </tr>
                    <tr>
                        <th>Email cá nhân</th>
                        <td><?= htmlspecialchars(!empty($emp['email']) ? $emp['email'] : '—') ?></td>
                    </tr>
                    <tr>
                        <th>Địa chỉ thường trú</th>
                        <td><?= htmlspecialchars(!empty($emp['address']) ? $emp['address'] : 'Chưa cập nhật') ?></td>
                    </tr>
                </tbody>
            </table>
        <?php else: ?>
            <div style="padding: 16px; background:#f8fafc; border-radius:10px; color:#475569; font-size:13px; line-height:1.5;">
                Tài khoản quản trị hệ thống (<strong><?= htmlspecialchars($rInfo[0]) ?></strong>) không gắn với hồ sơ nhân viên cụ thể.
            </div>
        <?php endif; ?>
    </div>
</div>

<?php if ($emp): ?>
    <div class="content-card" style="margin-bottom: 24px;">
        <div class="section-heading">
            <div>
                <h3>Hợp đồng hiệu lực &amp; Quỹ phép năm <?= date('Y') ?></h3>
                <p>Thông tin hợp đồng lao động và số ngày phép còn lại</p>
            </div>
            <i class="fa-solid fa-file-signature"></i>
        </div>

        <div class="dashboard-mini-stats" style="margin-bottom: 18px;">
            <div>
                <span class="mini-label">Định mức phép năm</span>
                <strong><?= (int)$annualQuota ?> ngày</strong>
            </div>
            <div>
                <span class="mini-label">Đã sử dụng</span>
                <strong><?= number_format((float)$usedLeaveDays, 1) ?> ngày</strong>
            </div>
            <div>
                <span class="mini-label">Còn lại</span>
                <strong style="color:#16a34a;"><?= number_format((float)$remainingLeaveDays, 1) ?> ngày</strong>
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
                        <th>Thời hạn hợp đồng</th>
                        <td>
                            <?= !empty($contract->start_date) ? date('d/m/Y', strtotime($contract->start_date)) : '—' ?>
                            →
                            <?= !empty($contract->end_date) ? date('d/m/Y', strtotime($contract->end_date)) : 'Không xác định' ?>
                        </td>
                    </tr>
                </tbody>
            </table>
        <?php else: ?>
            <p style="color:#64748b; margin:0;">Hiện chưa có hợp đồng lao động đang hiệu lực.</p>
        <?php endif; ?>
    </div>
<?php endif; ?>

<!-- CẬP NHẬT THÔNG TIN TÀI KHOẢN & CÁ NHÂN -->
<div class="content-card">
    <div class="section-heading">
        <div>
            <h3>Cập nhật thông tin tài khoản</h3>
            <p>Chỉnh sửa họ tên, email đăng nhập và thông tin liên hệ cá nhân</p>
        </div>
        <i class="fa-solid fa-user-pen"></i>
    </div>

    <form method="POST" action="<?= BASE_URL ?>/?page=users&action=updateProfile" class="form-grid">
        <div class="form-group">
            <label for="pf_full_name">Họ và tên *</label>
            <input type="text"
                   id="pf_full_name"
                   name="full_name"
                   required
                   value="<?= htmlspecialchars($user['full_name'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label for="pf_email">Email đăng nhập *</label>
            <input type="email"
                   id="pf_email"
                   name="email"
                   required
                   value="<?= htmlspecialchars($user['email'] ?? '') ?>">
        </div>

        <?php if ($emp): ?>
            <div class="form-group">
                <label for="pf_phone">Số điện thoại</label>
                <input type="text"
                       id="pf_phone"
                       name="phone"
                       value="<?= htmlspecialchars($emp['phone'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label for="pf_gender">Giới tính</label>
                <select id="pf_gender" name="gender">
                    <option value="">Chọn giới tính</option>
                    <option value="male" <?= ($emp['gender'] ?? '') === 'male' ? 'selected' : '' ?>>Nam</option>
                    <option value="female" <?= ($emp['gender'] ?? '') === 'female' ? 'selected' : '' ?>>Nữ</option>
                    <option value="other" <?= ($emp['gender'] ?? '') === 'other' ? 'selected' : '' ?>>Khác</option>
                </select>
            </div>

            <div class="form-group">
                <label for="pf_dob">Ngày sinh</label>
                <input type="date"
                       id="pf_dob"
                       name="date_of_birth"
                       value="<?= htmlspecialchars($emp['date_of_birth'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label for="pf_address">Địa chỉ thường trú</label>
                <input type="text"
                       id="pf_address"
                       name="address"
                       value="<?= htmlspecialchars($emp['address'] ?? '') ?>">
            </div>
        <?php endif; ?>

        <div style="grid-column: 1 / -1; display:flex; justify-content:flex-end;">
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-floppy-disk"></i> Lưu cập nhật
            </button>
        </div>
    </form>
</div>

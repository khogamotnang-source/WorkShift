
<?php
$statusLabels = [
    'working' => 'Đang làm việc',
    'on_leave' => 'Nghỉ phép',
    'resigned' => 'Đã nghỉ việc'
];

$genderLabels = [
    'male' => 'Nam',
    'female' => 'Nữ',
    'other' => 'Khác'
];

$status = $employee['employment_status'] ?? '';
$gender = $employee['gender'] ?? '';
?>

<div class="page-heading">
    <div>
        <h1>Chi tiết nhân viên</h1>
        <p>Thông tin hồ sơ nhân viên WorkShift</p>
    </div>

    <div>
        <a href="<?= BASE_URL ?>/?page=employees&action=edit&id=<?= (int)$employee['id'] ?>"
           class="btn-primary">
            <i class="fa-solid fa-pen-to-square"></i>
            Chỉnh sửa
        </a>

        <a href="<?= BASE_URL ?>/?page=employees"
           class="btn-secondary">
            <i class="fa-solid fa-arrow-left"></i>
            Quay lại
        </a>
    </div>
</div>

<div class="content-card">

    <div class="employee-profile-header">
        <div class="employee-avatar">
            <i class="fa-solid fa-user"></i>
        </div>

        <div>
            <h2><?= htmlspecialchars($employee['full_name'] ?? '') ?></h2>

            <p>
                <?= htmlspecialchars($employee['employee_code'] ?? '') ?>
            </p>

            <span class="status-badge">
                <?= htmlspecialchars($statusLabels[$status] ?? $status) ?>
            </span>
        </div>
    </div>

    <hr>

    <h3>Thông tin cá nhân</h3>

    <div class="employee-detail-grid">

        <div>
            <label>Mã nhân viên</label>
            <strong><?= htmlspecialchars($employee['employee_code'] ?? '') ?></strong>
        </div>

        <div>
            <label>Họ và tên</label>
            <strong><?= htmlspecialchars($employee['full_name'] ?? '') ?></strong>
        </div>

        <div>
            <label>Giới tính</label>
            <strong><?= htmlspecialchars($genderLabels[$gender] ?? 'Chưa cập nhật') ?></strong>
        </div>

        <div>
            <label>Ngày sinh</label>
            <strong><?= htmlspecialchars($employee['date_of_birth'] ?? 'Chưa cập nhật') ?></strong>
        </div>

        <div>
            <label>Số điện thoại</label>
            <strong><?= htmlspecialchars($employee['phone'] ?? 'Chưa cập nhật') ?></strong>
        </div>

        <div>
            <label>Email</label>
            <strong><?= htmlspecialchars($employee['email'] ?? 'Chưa cập nhật') ?></strong>
        </div>

        <div>
            <label>Địa chỉ</label>
            <strong><?= htmlspecialchars($employee['address'] ?? 'Chưa cập nhật') ?></strong>
        </div>

    </div>

    <hr>

    <h3>Thông tin công việc</h3>

    <div class="employee-detail-grid">

        <div>
            <label>Phòng ban</label>
            <strong>
                <?= htmlspecialchars($employee['department_name'] ?? 'Chưa phân công') ?>
            </strong>
        </div>

        <div>
            <label>Chức vụ</label>
            <strong>
                <?= htmlspecialchars($employee['position_name'] ?? 'Chưa có chức vụ') ?>
            </strong>
        </div>

        <div>
            <label>Ngày vào làm</label>
            <strong>
                <?= htmlspecialchars($employee['hire_date'] ?? 'Chưa cập nhật') ?>
            </strong>
        </div>

        <div>
            <label>Trạng thái làm việc</label>
            <strong>
                <?= htmlspecialchars($statusLabels[$status] ?? $status) ?>
            </strong>
        </div>

        <div>
            <label>Ngày tạo hồ sơ</label>
            <strong>
                <?= htmlspecialchars($employee['created_at'] ?? 'Chưa có dữ liệu') ?>
            </strong>
        </div>

    </div>

</div>

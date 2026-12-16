
<div class="page-heading">
    <div>
        <h1>Quản lý nhân viên</h1>
        <p>Danh sách và thông tin nhân viên trong hệ thống WorkShip</p>
    </div>

    <a href="<?= BASE_URL ?>/?page=employees&action=create" class="btn-primary">
        <i class="fa-solid fa-plus"></i>
        Thêm nhân viên
    </a>
</div>

<div class="content-card">

    <form method="GET" action="" class="search-form">
        <input type="hidden" name="page" value="employees">

        <input
            type="text"
            name="keyword"
            placeholder="Tìm theo mã, tên, email, số điện thoại..."
            value="<?= htmlspecialchars($keyword ?? '') ?>"
        >

        <button type="submit" class="btn-primary">
            <i class="fa-solid fa-magnifying-glass"></i>
            Tìm kiếm
        </button>
    </form>

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Mã nhân viên</th>
                    <th>Họ và tên</th>
                    <th>Email</th>
                    <th>Số điện thoại</th>
                    <th>Phòng ban</th>
                    <th>Chức vụ</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>
            </thead>

            <tbody>
                <?php if (!empty($employees)): ?>

                    <?php foreach ($employees as $employee): ?>
                        <tr>
                            <td>
                                <?= htmlspecialchars($employee['employee_code'] ?? '') ?>
                            </td>

                            <td>
                                <strong>
                                    <?= htmlspecialchars($employee['full_name'] ?? '') ?>
                                </strong>
                            </td>

                            <td>
                                <?= htmlspecialchars($employee['email'] ?? '') ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($employee['phone'] ?? '') ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($employee['department_name'] ?? 'Chưa phân công') ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($employee['position_name'] ?? 'Chưa có chức vụ') ?>
                            </td>

                            <td>
                                <?php
                                $statusLabels = [
                                    'working' => 'Đang làm việc',
                                    'on_leave' => 'Nghỉ phép',
                                    'resigned' => 'Đã nghỉ việc'
                                ];

                                $status = $employee['employment_status'] ?? '';

                                echo htmlspecialchars($statusLabels[$status] ?? $status);
                                ?>
                            </td>

                            


<td>
    <div class="employee-actions">

        <a
            class="btn-secondary"
            href="<?= BASE_URL ?>/?page=employees&action=show&id=<?= (int)$employee['id'] ?>"
        >
            <i class="fa-solid fa-eye"></i>
            Chi tiết
        </a>

        <a
            class="btn-secondary"
            href="<?= BASE_URL ?>/?page=employees&action=edit&id=<?= (int)$employee['id'] ?>"
        >
            <i class="fa-solid fa-pen-to-square"></i>
            Sửa
        </a>

        <?php if (($employee['employment_status'] ?? '') !== 'resigned'): ?>
            <form
                method="POST"
                action="<?= BASE_URL ?>/?page=employees&action=delete"
                onsubmit="return confirm('Bạn có chắc chắn muốn ngừng hoạt động nhân viên này? Tài khoản liên kết sẽ bị khóa và hợp đồng đang hiệu lực sẽ bị chấm dứt.');"
            >
                <input
                    type="hidden"
                    name="id"
                    value="<?= (int)$employee['id'] ?>"
                >

                <button type="submit" class="btn-secondary">
                    <i class="fa-solid fa-user-slash"></i>
                    Ngừng hoạt động
                </button>
            </form>
        <?php endif; ?>

    </div>
</td>


                        </tr>
                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="8" style="text-align:center;">
                            Không tìm thấy nhân viên nào.
                        </td>
                    </tr>

                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

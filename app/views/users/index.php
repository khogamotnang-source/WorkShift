
<div class="page-heading">
    <div>
        <h1>Quản lý tài khoản</h1>
        <p>Quản lý tài khoản và phân quyền người dùng WorkShip</p>
    </div>

    <a href="<?= BASE_URL ?>/?page=users&action=create"
       class="btn-primary">
        + Tạo tài khoản
    </a>
</div>

<div class="content-card">

    <form method="GET" action="<?= BASE_URL ?>/" class="search-form">
        <input type="hidden" name="page" value="users">

        <input
            type="text"
            name="keyword"
            placeholder="Tìm tên, email hoặc mã nhân viên..."
            value="<?= htmlspecialchars($keyword ?? '') ?>"
        >

        <button type="submit">Tìm kiếm</button>
    </form>

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Mã nhân viên</th>
                    <th>Họ và tên</th>
                    <th>Email</th>
                    <th>Vai trò</th>
                    <th>Trạng thái</th>
                    <th>Đăng nhập gần nhất</th>
                    <th>Thao tác</th>
                </tr>
            </thead>

            <tbody>
                <?php if (!empty($users)): ?>

                    <?php foreach ($users as $index => $user): ?>

                        <tr>
                            <td><?= $index + 1 ?></td>

                            <td>
                                <?= htmlspecialchars($user['employee_code'] ?? '—') ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($user['full_name']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($user['email']) ?>
                            </td>

                            <td>
                                <?php
                                $roleLabels = [
                                    'admin' => 'Admin',
                                    'hr' => 'HR',
                                    'manager' => 'Manager',
                                    'employee' => 'Employee'
                                ];
                                ?>

                                <?= htmlspecialchars($roleLabels[$user['role']] ?? $user['role']) ?>
                            </td>

                            <td>
                                <?php if ($user['status'] === 'active'): ?>
                                    <span class="status-active">Hoạt động</span>
                                <?php else: ?>
                                    <span class="status-inactive">Đã khóa</span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($user['last_login'] ?? 'Chưa đăng nhập') ?>
                            </td>

                            <td>
                                <?php if ($user['role'] !== 'admin'): ?>

                                    <form method="POST"
                                          action="<?= BASE_URL ?>/?page=users&action=updateRole"
                                          class="inline-form">

                                        <input type="hidden"
                                               name="id"
                                               value="<?= (int)$user['id'] ?>">

                                        <select name="role">
                                            <option value="hr" <?= $user['role'] === 'hr' ? 'selected' : '' ?>>HR</option>
                                            <option value="manager" <?= $user['role'] === 'manager' ? 'selected' : '' ?>>Manager</option>
                                            <option value="employee" <?= $user['role'] === 'employee' ? 'selected' : '' ?>>Employee</option>
                                        </select>

                                        <button type="submit" class="btn-small">
                                            Lưu quyền
                                        </button>
                                    </form>

                                    <form method="POST"
                                          action="<?= BASE_URL ?>/?page=users&action=toggleStatus"
                                          class="inline-form"
                                          onsubmit="return confirm('Bạn có chắc muốn thay đổi trạng thái tài khoản?')">

                                        <input type="hidden"
                                               name="id"
                                               value="<?= (int)$user['id'] ?>">

                                        <button type="submit" class="btn-small">
                                            <?= $user['status'] === 'active' ? 'Khóa' : 'Mở khóa' ?>
                                        </button>
                                    </form>

                                <?php else: ?>
                                    <span>Quản trị hệ thống</span>
                                <?php endif; ?>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="8" class="empty-data">
                            Chưa có tài khoản nào.
                        </td>
                    </tr>

                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

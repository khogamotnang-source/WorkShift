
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

    <?php if (!empty($_SESSION['error'])): ?>
        <div class="login-error">
            <?= htmlspecialchars($_SESSION['error']) ?>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <?php if (!empty($_SESSION['success'])): ?>
        <div class="status-active" style="padding:10px 14px; margin-bottom:16px; border-radius:6px; display:block;">
            <?= htmlspecialchars($_SESSION['success']) ?>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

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
                                <?php
                                $currentRole = $_SESSION['user_role'] ?? '';
                                $canManage = $user['role'] !== 'admin'
                                    && !($currentRole === 'hr' && $user['role'] === 'hr');
                                ?>

                                <?php if ($canManage): ?>

                                    <form method="POST"
                                          action="<?= BASE_URL ?>/?page=users&action=updateRole"
                                          class="inline-form">

                                        <input type="hidden"
                                               name="id"
                                               value="<?= (int)$user['id'] ?>">

                                        <select name="role">
                                            <?php if ($currentRole === 'admin'): ?>
                                                <option value="hr" <?= $user['role'] === 'hr' ? 'selected' : '' ?>>HR</option>
                                            <?php endif; ?>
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

                                    <form method="POST"
                                          action="<?= BASE_URL ?>/?page=users&action=resetPassword"
                                          class="inline-form"
                                          onsubmit="return confirm('Đặt lại mật khẩu cho tài khoản này?')">

                                        <input type="hidden"
                                               name="id"
                                               value="<?= (int)$user['id'] ?>">

                                        <input type="password"
                                               name="password"
                                               minlength="8"
                                               placeholder="Mật khẩu mới"
                                               required
                                               style="width:120px;">

                                        <button type="submit" class="btn-small">
                                            Đặt lại MK
                                        </button>
                                    </form>

                                <?php else: ?>
                                    <span><?= $user['role'] === 'admin' ? 'Quản trị hệ thống' : 'Nhân sự (HR)' ?></span>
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

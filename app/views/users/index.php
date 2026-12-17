<?php
$currentRole = $_SESSION['user_role'] ?? '';
$roleLabels = [
    'admin' => ['Admin', 'badge-danger'],
    'hr' => ['HR', 'badge-info'],
    'manager' => ['Manager', 'badge-warning'],
    'employee' => ['Employee', 'badge-success'],
];
?>

<div class="page-heading">
    <div>
        <h1>Quản lý tài khoản</h1>
        <p>Quản lý tài khoản và phân quyền người dùng WorkShift. Bấm "Chi tiết" để chỉnh sửa an toàn.</p>
    </div>

    <a href="<?= BASE_URL ?>/?page=users&action=create" class="btn btn-primary">
        <i class="fa-solid fa-user-plus"></i> Tạo tài khoản
    </a>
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
        <table class="data-table" style="width: 100%;">
            <thead>
                <tr>
                    <th style="width: 55px;">STT</th>
                    <th>Tài khoản</th>
                    <th>Vai trò</th>
                    <th>Trạng thái</th>
                    <th>Đăng nhập gần nhất</th>
                    <th style="text-align: right;">Chi tiết</th>
                </tr>
            </thead>

            <tbody>
                <?php if (!empty($users)): ?>
                    <?php foreach ($users as $index => $user): ?>
                        <?php
                        $rInfo = $roleLabels[$user['role']] ?? [$user['role'], 'badge-info'];
                        $canManage = $user['role'] !== 'admin'
                            && !($currentRole === 'hr' && $user['role'] === 'hr');
                        $lastLoginText = !empty($user['last_login'])
                            ? date('d/m/Y H:i', strtotime($user['last_login']))
                            : 'Chưa đăng nhập';

                        $userPayload = [
                            'id' => (int)$user['id'],
                            'employee_code' => $user['employee_code'] ?? '—',
                            'full_name' => $user['full_name'] ?? '',
                            'email' => $user['email'] ?? '',
                            'initial_password' => $user['initial_password'] ?? '',
                            'role' => $user['role'] ?? 'employee',
                            'role_label' => $rInfo[0],
                            'role_class' => $rInfo[1],
                            'status' => $user['status'] ?? 'active',
                            'last_login' => $lastLoginText,
                            'can_manage' => $canManage,
                        ];
                        ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td>
                                <strong><?= htmlspecialchars($user['full_name']) ?></strong>
                                <div style="font-size: 12px; color: #64748b; margin-top: 2px;">
                                    <?= htmlspecialchars($user['employee_code'] ?? '—') ?> · <?= htmlspecialchars($user['email']) ?>
                                </div>
                            </td>
                            <td>
                                <span class="badge <?= $rInfo[1] ?>"><?= htmlspecialchars($rInfo[0]) ?></span>
                            </td>
                            <td>
                                <?php if ($user['status'] === 'active'): ?>
                                    <span class="badge badge-success">Hoạt động</span>
                                <?php else: ?>
                                    <span class="badge badge-danger">Đã khóa</span>
                                <?php endif; ?>
                            </td>
                            <td style="white-space: nowrap; color: #475569; font-size: 13px;">
                                <?= htmlspecialchars($lastLoginText) ?>
                            </td>
                            <td style="text-align: right;">
                                <button type="button"
                                        class="btn btn-secondary"
                                        style="padding: 6px 12px; font-size: 12px;"
                                        onclick='openUserDetailModal(<?= json_encode($userPayload, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) ?>)'>
                                    <i class="fa-regular fa-eye"></i> Chi tiết
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="empty-data">
                            Chưa có tài khoản nào.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

<!-- MODAL CHI TIẾT & QUẢN LÝ TÀI KHOẢN -->
<div class="ai-modal-backdrop" id="userDetailModal">
    <div class="ai-modal-box" style="max-width: 540px;">
        <div class="ai-modal-header">
            <div>
                <h3 id="udTitle">Chi tiết tài khoản</h3>
                <p id="udEmail" style="margin-top:4px;"></p>
            </div>
            <button type="button" class="ai-modal-close" onclick="closeUserDetailModal()">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="ai-modal-body">
            <div style="display:grid; grid-template-columns: 1fr 1fr; gap:12px; background:#f8fafc; padding:14px; border-radius:10px; margin-bottom:18px; font-size:13px;">
                <div>
                    <div style="color:#64748b; font-size:12px;">Mã nhân viên</div>
                    <strong id="udCode">—</strong>
                </div>
                <div>
                    <div style="color:#64748b; font-size:12px;">Đăng nhập gần nhất</div>
                    <strong id="udLastLogin">—</strong>
                </div>
                <div>
                    <div style="color:#64748b; font-size:12px;">Vai trò hiện tại</div>
                    <span id="udRoleBadge" class="badge"></span>
                </div>
                <div>
                    <div style="color:#64748b; font-size:12px;">Trạng thái</div>
                    <span id="udStatusBadge" class="badge"></span>
                </div>
            </div>

            <div id="udInitPassBox" style="display:none; background:#eff6ff; border:1px solid #bfdbfe; border-radius:10px; padding:10px 14px; margin-bottom:16px; justify-content:space-between; align-items:center; gap:10px;">
                <div style="font-size:13px;">
                    <div style="color:#1e40af; font-size:12px; font-weight:600;">Mật khẩu khởi tạo tự động</div>
                    <code id="udInitPassText" style="font-size:14px; font-weight:700; color:#0f172a;"></code>
                </div>
                <button type="button" class="btn btn-secondary" style="padding:5px 10px; font-size:12px;" onclick="copyInitPass()">
                    <i class="fa-regular fa-copy"></i> Sao chép
                </button>
            </div>

            <div id="udManageSection">
                <!-- 1. Cập nhật vai trò -->
                <form method="POST" action="<?= BASE_URL ?>/?page=users&action=updateRole"
                      style="display:flex; gap:10px; align-items:end; margin-bottom:14px; padding-bottom:14px; border-bottom:1px solid #f1f5f9;">
                    <input type="hidden" name="id" id="udRoleId" value="">
                    <div class="form-group" style="flex:1; margin:0;">
                        <label for="udRoleSelect">Thay đổi vai trò</label>
                        <select name="role" id="udRoleSelect">
                            <?php if ($currentRole === 'admin'): ?>
                                <option value="hr">HR</option>
                            <?php endif; ?>
                            <option value="manager">Manager</option>
                            <option value="employee">Employee</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary"
                            onclick="return confirm('Xác nhận cập nhật vai trò cho tài khoản này?');">
                        <i class="fa-solid fa-floppy-disk"></i> Lưu quyền
                    </button>
                </form>

                <!-- 2. Đặt lại mật khẩu -->
                <form method="POST" action="<?= BASE_URL ?>/?page=users&action=resetPassword"
                      style="display:flex; gap:10px; align-items:end; margin-bottom:14px; padding-bottom:14px; border-bottom:1px solid #f1f5f9;">
                    <input type="hidden" name="id" id="udResetId" value="">
                    <div class="form-group" style="flex:1; margin:0;">
                        <label for="udNewPassword">Đặt lại mật khẩu mới (tối thiểu 8 ký tự)</label>
                        <input type="password" id="udNewPassword" name="password" minlength="8" placeholder="Nhập mật khẩu mới..." required>
                    </div>
                    <button type="submit" class="btn btn-secondary"
                            onclick="return confirm('Xác nhận đặt lại mật khẩu cho tài khoản này?');">
                        <i class="fa-solid fa-key"></i> Đặt lại MK
                    </button>
                </form>

                <!-- 3. Khóa / Mở khóa -->
                <div style="display:flex; justify-content:space-between; align-items:center;">
                    <form method="POST" action="<?= BASE_URL ?>/?page=users&action=toggleStatus" style="margin:0;">
                        <input type="hidden" name="id" id="udToggleId" value="">
                        <button type="submit" id="udToggleBtn" class="btn btn-danger"
                                onclick="return confirm('Bạn có chắc muốn thay đổi trạng thái khóa/mở khóa tài khoản này?');">
                            Khóa tài khoản
                        </button>
                    </form>
                    <button type="button" class="btn btn-secondary" onclick="closeUserDetailModal()">Đóng</button>
                </div>
            </div>

            <div id="udReadOnlyNotice" style="display:none; text-align:right;">
                <p style="text-align:left; font-size:13px; color:#64748b; margin-bottom:14px;">
                    <i class="fa-solid fa-lock"></i> Tài khoản cấp quản trị hoặc đồng cấp — không thể chỉnh sửa tại đây.
                </p>
                <button type="button" class="btn btn-secondary" onclick="closeUserDetailModal()">Đóng</button>
            </div>
        </div>
    </div>
</div>

<script>
function openUserDetailModal(u) {
    document.getElementById('udTitle').textContent = u.full_name || 'Chi tiết tài khoản';
    document.getElementById('udEmail').textContent = u.email || '';
    document.getElementById('udCode').textContent = u.employee_code || '—';
    document.getElementById('udLastLogin').textContent = u.last_login || 'Chưa đăng nhập';

    const roleBadge = document.getElementById('udRoleBadge');
    roleBadge.className = 'badge ' + (u.role_class || 'badge-info');
    roleBadge.textContent = u.role_label || u.role;

    const statusBadge = document.getElementById('udStatusBadge');
    if (u.status === 'active') {
        statusBadge.className = 'badge badge-success';
        statusBadge.textContent = 'Hoạt động';
    } else {
        statusBadge.className = 'badge badge-danger';
        statusBadge.textContent = 'Đã khóa';
    }

    const initPassBox = document.getElementById('udInitPassBox');
    if (u.initial_password) {
        document.getElementById('udInitPassText').textContent = u.initial_password;
        initPassBox.style.display = 'flex';
    } else {
        initPassBox.style.display = 'none';
    }

    const manageSec = document.getElementById('udManageSection');
    const readOnlySec = document.getElementById('udReadOnlyNotice');

    if (u.can_manage) {
        manageSec.style.display = '';
        readOnlySec.style.display = 'none';
        document.getElementById('udRoleId').value = u.id;
        document.getElementById('udResetId').value = u.id;
        document.getElementById('udToggleId').value = u.id;
        document.getElementById('udRoleSelect').value = u.role;
        const udNewPass = document.getElementById('udNewPassword');
        udNewPass.value = '';
        if (udNewPass.type !== 'password') {
            const toggle = udNewPass.parentElement && udNewPass.parentElement.querySelector('.password-toggle');
            if (toggle) toggle.click();
        }

        const toggleBtn = document.getElementById('udToggleBtn');
        if (u.status === 'active') {
            toggleBtn.className = 'btn btn-danger';
            toggleBtn.innerHTML = '<i class="fa-solid fa-user-lock"></i> Khóa tài khoản';
        } else {
            toggleBtn.className = 'btn btn-success';
            toggleBtn.innerHTML = '<i class="fa-solid fa-unlock"></i> Mở khóa tài khoản';
        }
    } else {
        manageSec.style.display = 'none';
        readOnlySec.style.display = '';
    }

    document.getElementById('userDetailModal').classList.add('open');
}

function copyInitPass() {
    const txt = document.getElementById('udInitPassText').textContent;
    if (navigator.clipboard && txt) {
        navigator.clipboard.writeText(txt).then(() => alert('Đã sao chép mật khẩu: ' + txt));
    }
}

function closeUserDetailModal() {
    document.getElementById('userDetailModal').classList.remove('open');
}

document.getElementById('userDetailModal').addEventListener('click', function (e) {
    if (e.target === this) {
        closeUserDetailModal();
    }
});
</script>

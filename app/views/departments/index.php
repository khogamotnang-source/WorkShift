
<div class="page-heading">

    <div>
        <h1>Quản lý phòng ban</h1>

        <p>
            Quản lý danh sách và thông tin các phòng ban.
        </p>
    </div>

    <div class="today">
        <?= count($departments) ?> phòng ban
    </div>

</div>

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

<?php if (!empty($isAdminOrHr)): ?>
    <div class="content-card" style="margin-bottom:20px;">
        <div class="section-heading">
            <div>
                <h3>Thêm phòng ban mới</h3>
                <p>Nhập mã, tên và mô tả phòng ban</p>
            </div>
        </div>

        <form method="POST" action="<?= BASE_URL ?>/?page=departments&action=store" class="filter-row">
            <input type="text" name="department_code" placeholder="Mã phòng ban (VD: IT)" required>
            <input type="text" name="department_name" placeholder="Tên phòng ban" required>
            <input type="text" name="description" placeholder="Mô tả">
            <button type="submit" class="btn-primary">
                <i class="fa-solid fa-plus"></i>
                Thêm phòng ban
            </button>
        </form>
    </div>
<?php endif; ?>

<div class="content-card">

    <div class="table-header">

        <div>
            <h3>Danh sách phòng ban</h3>

            <p>Thông tin các phòng ban trong công ty</p>
        </div>

    </div>

    <div class="table-responsive">

        <table>

            <thead>
                <tr>
                    <th>STT</th>
                    <th>Mã phòng ban</th>
                    <th>Tên phòng ban</th>
                    <th>Mô tả</th>
                    <?php if (!empty($isAdminOrHr)): ?>
                        <th>Thao tác</th>
                    <?php endif; ?>
                </tr>
            </thead>

            <tbody>

                <?php if (!empty($departments)): ?>

                    <?php foreach ($departments as $index => $department): ?>

                        <tr>

                            <td><?= $index + 1 ?></td>

                            <td>
                                <span class="department-code">
                                    <?= htmlspecialchars($department['department_code']) ?>
                                </span>
                            </td>

                            <td>
                                <strong>
                                    <?= htmlspecialchars($department['department_name']) ?>
                                </strong>
                            </td>

                            <td>
                                <?= htmlspecialchars($department['description'] ?? '') ?>
                            </td>

                            <?php if (!empty($isAdminOrHr)): ?>
                                <td>
                                    <div class="employee-actions">
                                        <a href="<?= BASE_URL ?>/?page=departments&action=edit&id=<?= (int)$department['id'] ?>"
                                           class="btn-secondary" title="Sửa phòng ban">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>

                                        <form method="POST"
                                              action="<?= BASE_URL ?>/?page=departments&action=delete"
                                              style="display:inline;"
                                              onsubmit="return confirm('Bạn có chắc chắn muốn xóa phòng ban này?');">
                                            <input type="hidden" name="id" value="<?= (int)$department['id'] ?>">
                                            <button type="submit" class="btn-secondary" title="Xóa phòng ban">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            <?php endif; ?>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="<?= !empty($isAdminOrHr) ? 5 : 4 ?>" class="empty">
                            Chưa có phòng ban nào.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

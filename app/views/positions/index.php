<div class="page-heading">
    <div>
        <h1>Quản lý chức vụ</h1>
        <p>Quản lý danh sách chức vụ trong công ty</p>
    </div>

    <div class="today">
        <?= count($positions) ?> chức vụ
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

<div class="content-card" style="margin-bottom:20px;">
    <div class="section-heading">
        <div>
            <h3>Thêm chức vụ mới</h3>
            <p>Nhập tên chức vụ và mô tả công việc</p>
        </div>
    </div>

    <form method="POST" action="<?= BASE_URL ?>/?page=positions&action=store" class="filter-row">
        <input type="text" name="position_name" placeholder="Tên chức vụ (VD: Kỹ sư phần mềm)" required>
        <input type="text" name="description" placeholder="Mô tả">
        <button type="submit" class="btn-primary">
            <i class="fa-solid fa-plus"></i>
            Thêm chức vụ
        </button>
    </form>
</div>

<div class="content-card">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Tên chức vụ</th>
                    <th>Mô tả</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($positions)): ?>
                    <?php foreach ($positions as $index => $position): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><strong><?= htmlspecialchars($position['position_name']) ?></strong></td>
                            <td><?= htmlspecialchars($position['description'] ?? '') ?></td>
                            <td>
                                <div class="employee-actions">
                                    <a href="<?= BASE_URL ?>/?page=positions&action=edit&id=<?= (int)$position['id'] ?>"
                                       class="btn-secondary" title="Sửa chức vụ">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>

                                    <form method="POST"
                                          action="<?= BASE_URL ?>/?page=positions&action=delete"
                                          style="display:inline;"
                                          onsubmit="return confirm('Bạn có chắc chắn muốn xóa chức vụ này?');">
                                        <input type="hidden" name="id" value="<?= (int)$position['id'] ?>">
                                        <button type="submit" class="btn-secondary" title="Xóa chức vụ">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" style="text-align:center; padding:24px;">Chưa có chức vụ nào.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

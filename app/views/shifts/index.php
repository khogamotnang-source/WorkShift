<div class="page-heading">
    <div>
        <h1>Quản lý ca làm việc</h1>
        <p>Thiết lập ca làm việc và phân ca cho nhân viên</p>
    </div>

    <div style="display:flex; gap:10px; flex-wrap:wrap;">
        <a href="<?= BASE_URL ?>/?page=shifts&action=weekly" class="btn btn-secondary">
            <i class="fa-solid fa-calendar-week"></i>
            Lịch phân ca tuần
        </a>
        <a href="<?= BASE_URL ?>/?page=shifts&action=create" class="btn-primary">
            <i class="fa-solid fa-plus"></i>
            Thêm ca làm việc
        </a>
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

<!-- DANH SÁCH CA LÀM VIỆC -->
<div class="content-card">
    <div class="section-heading">
        <div>
            <h3>Danh sách ca làm việc</h3>
            <p>Các ca tiêu chuẩn và số phút cho phép đi muộn</p>
        </div>
    </div>

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Mã ca</th>
                    <th>Tên ca</th>
                    <th>Giờ bắt đầu</th>
                    <th>Giờ kết thúc</th>
                    <th>Cho phép trễ</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($shifts)): ?>
                    <?php foreach ($shifts as $shift): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($shift['shift_code']) ?></strong></td>
                            <td><?= htmlspecialchars($shift['shift_name']) ?></td>
                            <td><?= htmlspecialchars(substr($shift['start_time'], 0, 5)) ?></td>
                            <td><?= htmlspecialchars(substr($shift['end_time'], 0, 5)) ?></td>
                            <td><?= (int)$shift['grace_minutes'] ?> phút</td>
                            <td>
                                <?php if ($shift['status'] === 'active'): ?>
                                    <span class="status-badge status-active">Đang áp dụng</span>
                                <?php else: ?>
                                    <span class="status-badge status-inactive">Ngừng áp dụng</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="employee-actions">
                                    <a href="<?= BASE_URL ?>/?page=shifts&action=edit&id=<?= (int)$shift['id'] ?>"
                                       class="btn-secondary" title="Sửa ca">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>

                                    <form method="POST"
                                          action="<?= BASE_URL ?>/?page=shifts&action=delete"
                                          style="display:inline;"
                                          onsubmit="return confirm('Xóa ca làm việc này sẽ xóa các phân ca liên quan. Bạn chắc chắn chứ?');">
                                        <input type="hidden" name="id" value="<?= (int)$shift['id'] ?>">
                                        <button type="submit" class="btn-secondary" title="Xóa ca">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="text-align:center; padding:24px;">Chưa có ca làm việc nào.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- PHÂN CA NHANH CHO NHÂN VIÊN -->
<div class="content-card" style="margin-top:20px;">
    <div class="section-heading">
        <div>
            <h3>Phân ca cho nhân viên</h3>
            <p>Gán ca làm việc theo ngày hoặc khoảng ngày</p>
        </div>
    </div>

    <form method="POST" action="<?= BASE_URL ?>/?page=shifts&action=assign" class="filter-row">
        <select name="employee_id" required>
            <option value="">-- Chọn nhân viên --</option>
            <?php foreach ($employees as $employee): ?>
                <option value="<?= (int)$employee['id'] ?>">
                    <?= htmlspecialchars($employee['employee_code'] . ' - ' . $employee['full_name']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <select name="shift_id" required>
            <option value="">-- Chọn ca làm việc --</option>
            <?php foreach ($activeShifts as $shift): ?>
                <option value="<?= (int)$shift['id'] ?>">
                    <?= htmlspecialchars($shift['shift_name'] . ' (' . substr($shift['start_time'], 0, 5) . ' - ' . substr($shift['end_time'], 0, 5) . ')') ?>
                </option>
            <?php endforeach; ?>
        </select>

        <input type="date" name="start_date" value="<?= htmlspecialchars($date ?: date('Y-m-d')) ?>" required>
        <input type="date" name="end_date" value="<?= htmlspecialchars($date ?: date('Y-m-d')) ?>" required>
        <input type="text" name="note" placeholder="Ghi chú (nếu có)">

        <button type="submit" class="btn-primary">
            <i class="fa-solid fa-calendar-plus"></i>
            Phân ca
        </button>
    </form>
</div>

<!-- LỊCH PHÂN CA -->
<div class="content-card" style="margin-top:20px;">
    <div class="section-heading">
        <div>
            <h3>Lịch phân ca nhân viên</h3>
            <p>Lọc theo ngày, phòng ban, ca làm việc hoặc nhân viên</p>
        </div>
    </div>

    <form method="GET" action="<?= BASE_URL ?>/" class="filter-row" style="margin-bottom:16px;">
        <input type="hidden" name="page" value="shifts">

        <input type="text" name="keyword" placeholder="Mã NV hoặc họ tên..."
               value="<?= htmlspecialchars($keyword ?? '') ?>">

        <input type="date" name="date" value="<?= htmlspecialchars($date ?? '') ?>">

        <select name="department_id">
            <option value="">Tất cả phòng ban</option>
            <?php foreach ($departments as $department): ?>
                <option value="<?= (int)$department['id'] ?>"
                    <?= (string)$departmentId === (string)$department['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($department['department_name']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <select name="shift_id">
            <option value="">Tất cả ca</option>
            <?php foreach ($shifts as $shift): ?>
                <option value="<?= (int)$shift['id'] ?>"
                    <?= (string)$shiftId === (string)$shift['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($shift['shift_name']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit" class="btn-secondary">Lọc</button>
    </form>

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Ngày</th>
                    <th>Mã NV</th>
                    <th>Họ và tên</th>
                    <th>Phòng ban</th>
                    <th>Ca làm việc</th>
                    <th>Khung giờ</th>
                    <th>Ghi chú</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($assignments)): ?>
                    <?php foreach ($assignments as $item): ?>
                        <tr>
                            <td><?= date('d/m/Y', strtotime($item['work_date'])) ?></td>
                            <td><strong><?= htmlspecialchars($item['employee_code']) ?></strong></td>
                            <td><?= htmlspecialchars($item['full_name']) ?></td>
                            <td><?= htmlspecialchars($item['department_name'] ?? 'Chưa phân phòng ban') ?></td>
                            <td><?= htmlspecialchars($item['shift_name']) ?></td>
                            <td><?= htmlspecialchars(substr($item['start_time'], 0, 5) . ' - ' . substr($item['end_time'], 0, 5)) ?></td>
                            <td><?= htmlspecialchars($item['note'] ?? '') ?></td>
                            <td>
                                <form method="POST"
                                      action="<?= BASE_URL ?>/?page=shifts&action=deleteAssignment"
                                      onsubmit="return confirm('Xóa phân ca này?');">
                                    <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
                                    <button type="submit" class="btn-secondary" title="Xóa phân ca">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" style="text-align:center; padding:24px;">
                            Chưa có lịch phân ca phù hợp bộ lọc.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

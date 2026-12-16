
<div class="page-heading">
    <div>
        <h1>Quản lý nghỉ phép</h1>
        <p>Danh sách và theo dõi đơn xin nghỉ phép của nhân viên</p>
    </div>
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

    <form method="GET" action="" class="search-form">
        <input type="hidden" name="page" value="leaves">

        <input
            type="text"
            name="keyword"
            placeholder="Tìm theo mã nhân viên hoặc tên nhân viên..."
            value="<?= htmlspecialchars($keyword ?? '') ?>"
        >

        <select name="status">
            <option value="">Tất cả trạng thái</option>

            <option value="pending" <?= ($status ?? '') === 'pending' ? 'selected' : '' ?>>
                Chờ duyệt
            </option>

            <option value="approved" <?= ($status ?? '') === 'approved' ? 'selected' : '' ?>>
                Đã duyệt
            </option>

            <option value="rejected" <?= ($status ?? '') === 'rejected' ? 'selected' : '' ?>>
                Từ chối
            </option>
        </select>

        <button type="submit" class="btn-primary">
            <i class="fa-solid fa-magnifying-glass"></i>
            Tìm kiếm
        </button>
    </form>

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Nhân viên</th>
                    <th>Phòng ban</th>
                    <th>Ngày bắt đầu</th>
                    <th>Ngày kết thúc</th>
                    <th>Số ngày</th>
                    <th>Lý do nghỉ</th>
                    <th>Trạng thái</th>
                    <th>Người xử lý</th>
                    <th>Thao tác</th>
                </tr>
            </thead>

            <tbody>

                <?php if (!empty($leaveRequests)): ?>

                    <?php foreach ($leaveRequests as $index => $leave): ?>

                        <?php
                        $statusLabels = [
                            'pending' => 'Chờ duyệt',
                            'approved' => 'Đã duyệt',
                            'rejected' => 'Từ chối'
                        ];

                        $status = $leave['status'] ?? '';
                        ?>

                        <tr>
                            <td><?= $index + 1 ?></td>

                            <td>
                                <strong><?= htmlspecialchars($leave['full_name']) ?></strong>
                                <br>
                                <small><?= htmlspecialchars($leave['employee_code']) ?></small>
                            </td>

                            <td><?= htmlspecialchars($leave['department_name'] ?? 'Chưa phân phòng ban') ?></td>

                            <td><?= htmlspecialchars($leave['start_date']) ?></td>

                            <td><?= htmlspecialchars($leave['end_date']) ?></td>

                            <td><strong><?= (int)($leave['leave_days'] ?? 0) ?> ngày</strong></td>

                            <td><?= htmlspecialchars($leave['reason']) ?></td>

                            <td>
                                <?= htmlspecialchars($statusLabels[$status] ?? $status) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($leave['approver_name'] ?? 'Chưa xử lý') ?>
                            </td>

                            <td>
                                <?php if ($status === 'pending'): ?>

                                    <div class="employee-actions">

                                        <form method="POST"
                                              action="<?= BASE_URL ?>/?page=leaves&action=updateStatus">

                                            <input type="hidden" name="id"
                                                   value="<?= (int)$leave['id'] ?>">

                                            <input type="hidden" name="status"
                                                   value="approved">

                                            <button type="submit" class="btn-primary"
                                                    onclick="return confirm('Bạn có chắc chắn muốn duyệt đơn này?')">
                                                <i class="fa-solid fa-check"></i>
                                                Duyệt
                                            </button>
                                        </form>

                                        <form method="POST"
                                              action="<?= BASE_URL ?>/?page=leaves&action=updateStatus">

                                            <input type="hidden" name="id"
                                                   value="<?= (int)$leave['id'] ?>">

                                            <input type="hidden" name="status"
                                                   value="rejected">

                                            <button type="submit" class="btn-secondary"
                                                    onclick="return confirm('Bạn có chắc chắn muốn từ chối đơn này?')">
                                                <i class="fa-solid fa-xmark"></i>
                                                Từ chối
                                            </button>
                                        </form>

                                    </div>

                                <?php else: ?>

                                    <span>Đã xử lý</span>

                                <?php endif; ?>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="9" style="text-align:center;">
                            Chưa có đơn nghỉ phép nào.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>
        </table>
    </div>

</div>


<div class="page-heading">
    <div>
        <h1>Quản lý hợp đồng</h1>
        <p>Danh sách và thông tin hợp đồng lao động trong WorkShift</p>
    </div>

    <div style="display:flex; gap:10px; flex-wrap:wrap;">

        <a href="<?= BASE_URL ?>/?page=contracts&action=bulkCreate"
           class="btn-success">
            <i class="fa-solid fa-file-signature"></i>
            Ký hợp đồng hàng loạt
        </a>

        <a href="<?= BASE_URL ?>/?page=contracts&action=create"
           class="btn-primary">
            <i class="fa-solid fa-file-circle-plus"></i>
            Thêm hợp đồng
        </a>

    </div>
</div>

<!-- THỐNG KÊ HỢP ĐỒNG -->
<div class="contract-statistics">

    <div class="stat-card">
        <div class="stat-icon"><i class="fa-solid fa-file-contract"></i></div>
        <div>
            <p>Tổng hợp đồng</p>
            <h2><?= (int)($statistics['total'] ?? 0) ?></h2>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon"><i class="fa-solid fa-circle-check"></i></div>
        <div>
            <p>Đang hiệu lực</p>
            <h2><?= (int)($statistics['active_count'] ?? 0) ?></h2>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon"><i class="fa-solid fa-clock"></i></div>
        <div>
            <p>Sắp hết hạn</p>
            <h2><?= (int)($statistics['expiring_count'] ?? 0) ?></h2>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon"><i class="fa-solid fa-circle-xmark"></i></div>
        <div>
            <p>Đã hết hạn</p>
            <h2><?= (int)($statistics['expired_count'] ?? 0) ?></h2>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon"><i class="fa-solid fa-ban"></i></div>
        <div>
            <p>Đã chấm dứt</p>
            <h2><?= (int)($statistics['terminated_count'] ?? 0) ?></h2>
        </div>
    </div>

</div>

<!-- DANH SÁCH HỢP ĐỒNG -->
<div class="content-card">

    <form method="GET" action="" class="search-form">
        <input type="hidden" name="page" value="contracts">

        <input
            type="text"
            name="keyword"
            placeholder="Tìm theo mã hợp đồng, mã nhân viên, tên nhân viên..."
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
                    <th>Mã hợp đồng</th>
                    <th>Nhân viên</th>
                    <th>Loại hợp đồng</th>
                    <th>Ngày bắt đầu</th>
                    <th>Ngày kết thúc</th>
                    <th>Mức lương</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>
            </thead>

            <tbody>
                <?php if (!empty($contracts)): ?>
                    <?php foreach ($contracts as $contract): ?>

                        <?php
                        $statusLabels = [
                            'active' => 'Đang hiệu lực',
                            'expired' => 'Đã hết hạn',
                            'terminated' => 'Đã chấm dứt'
                        ];

                        $status = $contract['status'] ?? '';
                        ?>

                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($contract['contract_code'] ?? '') ?></strong>
                            </td>

                            <td>
                                <strong><?= htmlspecialchars($contract['full_name'] ?? '') ?></strong>
                                <br>
                                <small><?= htmlspecialchars($contract['employee_code'] ?? '') ?></small>
                            </td>

                            <td><?= htmlspecialchars($contract['contract_type'] ?? '') ?></td>

                            <td><?= htmlspecialchars($contract['start_date'] ?? '') ?></td>

                            <td>
                                <?= !empty($contract['end_date'])
                                    ? htmlspecialchars($contract['end_date'])
                                    : 'Không thời hạn' ?>
                            </td>

                            <td>
                                <?= number_format((float)$contract['salary'], 0, ',', '.') ?> VNĐ
                            </td>

                            <td><?= htmlspecialchars($statusLabels[$status] ?? $status) ?></td>

                            
<td>

<div class="employee-actions">
    <a href="<?= BASE_URL ?>/?page=contracts&action=edit&id=<?= (int)$contract['id'] ?>" class="btn-secondary">
        <i class="fa-solid fa-pen-to-square"></i>
        Sửa
    </a>

    <?php if ($status !== 'terminated'): ?>
        <a href="<?= BASE_URL ?>/?page=contracts&action=renew&id=<?= (int)$contract['id'] ?>" class="btn-primary">
            <i class="fa-solid fa-rotate"></i>
            Gia hạn
        </a>
    <?php endif; ?>

    <a href="<?= BASE_URL ?>/?page=contracts&action=history&id=<?= (int)$contract['id'] ?>" class="btn-secondary">
        <i class="fa-solid fa-clock-rotate-left"></i>
        Lịch sử
    </a>
</div>
</td>

                        </tr>

                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" style="text-align:center;">
                            Chưa có hợp đồng nào trong hệ thống.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

<!-- HỢP ĐỒNG SẮP HẾT HẠN -->
<div class="content-card contract-expiring-card">

    <div class="page-heading">
        <div>
            <h2>Hợp đồng sắp hết hạn</h2>
            <p>Các hợp đồng có ngày kết thúc trong vòng 30 ngày tới</p>
        </div>
    </div>

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Mã hợp đồng</th>
                    <th>Nhân viên</th>
                    <th>Số điện thoại</th>
                    <th>Ngày kết thúc</th>
                    <th>Còn lại</th>
                </tr>
            </thead>

            <tbody>
                <?php if (!empty($expiringContracts)): ?>

                    <?php foreach ($expiringContracts as $contract): ?>

                        <?php
                        $today = new DateTime(date('Y-m-d'));
                        $endDate = new DateTime($contract['end_date']);
                        $daysLeft = (int)$today->diff($endDate)->format('%r%a');
                        ?>

                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($contract['contract_code']) ?></strong>
                            </td>

                            <td><?= htmlspecialchars($contract['full_name']) ?></td>

                            <td><?= htmlspecialchars($contract['phone'] ?? '') ?></td>

                            <td><?= htmlspecialchars($contract['end_date']) ?></td>

                            <td>
                                <strong><?= $daysLeft ?> ngày</strong>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="5" style="text-align:center;">
                            Không có hợp đồng nào sắp hết hạn.
                        </td>
                    </tr>

                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

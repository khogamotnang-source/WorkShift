<div class="page-heading">
    <div>
        <h1>Ca làm việc của tôi</h1>
        <p>Lịch phân ca cá nhân của bạn</p>
    </div>
</div>

<div class="content-card">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Ngày làm việc</th>
                    <th>Mã ca</th>
                    <th>Tên ca</th>
                    <th>Khung giờ</th>
                    <th>Cho phép trễ</th>
                    <th>Ghi chú</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($assignments)): ?>
                    <?php foreach ($assignments as $item): ?>
                        <tr>
                            <td><strong><?= date('d/m/Y', strtotime($item['work_date'])) ?></strong></td>
                            <td><?= htmlspecialchars($item['shift_code']) ?></td>
                            <td><?= htmlspecialchars($item['shift_name']) ?></td>
                            <td><?= htmlspecialchars(substr($item['start_time'], 0, 5) . ' - ' . substr($item['end_time'], 0, 5)) ?></td>
                            <td><?= (int)$item['grace_minutes'] ?> phút</td>
                            <td><?= htmlspecialchars($item['note'] ?? '') ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align:center; padding:24px;">
                            Bạn chưa được phân ca làm việc nào.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

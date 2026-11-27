
<div class="page-heading">
    <div>
        <h1>Lịch sử gia hạn hợp đồng</h1>
        <p>Theo dõi các lần thay đổi và gia hạn hợp đồng</p>
    </div>

    <a href="<?= BASE_URL ?>/?page=contracts" class="btn-secondary">
        <i class="fa-solid fa-arrow-left"></i>
        Quay lại
    </a>
</div>

<div class="content-card">
    <h3>Thông tin hợp đồng</h3>

    <div class="form-grid">
        <div class="form-group">
            <label>Mã hợp đồng hiện tại</label>
            <input type="text"
                   value="<?= htmlspecialchars($contract['contract_code']) ?>"
                   disabled>
        </div>

        <div class="form-group">
            <label>Loại hợp đồng</label>
            <input type="text"
                   value="<?= htmlspecialchars($contract['contract_type']) ?>"
                   disabled>
        </div>

        <div class="form-group">
            <label>Ngày bắt đầu</label>
            <input type="text"
                   value="<?= htmlspecialchars($contract['start_date']) ?>"
                   disabled>
        </div>

        <div class="form-group">
            <label>Ngày kết thúc</label>
            <input type="text"
                   value="<?= htmlspecialchars($contract['end_date'] ?? 'Không thời hạn') ?>"
                   disabled>
        </div>
    </div>
</div>

<div class="content-card">
    <h3>Danh sách lịch sử gia hạn</h3>

    <?php if (empty($history)): ?>

        <div class="empty-state">
            <i class="fa-solid fa-clock-rotate-left"></i>
            <p>Hợp đồng này chưa có lịch sử gia hạn.</p>
        </div>

    <?php else: ?>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>STT</th>
                        <th>Mã hợp đồng cũ</th>
                        <th>Mã hợp đồng mới</th>
                        <th>Thời hạn cũ</th>
                        <th>Thời hạn mới</th>
                        <th>Lương cũ</th>
                        <th>Lương mới</th>
                        <th>Người gia hạn</th>
                        <th>Ngày thực hiện</th>
                        <th>Ghi chú</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($history as $index => $item): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>

                            <td>
                                <?= htmlspecialchars($item['old_contract_code']) ?>
                            </td>

                            <td>
                                <strong>
                                    <?= htmlspecialchars($item['new_contract_code']) ?>
                                </strong>
                            </td>

                            <td>
                                <?= htmlspecialchars($item['old_start_date']) ?>
                                <br>
                                <small>
                                    đến <?= htmlspecialchars($item['old_end_date'] ?? 'Không thời hạn') ?>
                                </small>
                            </td>

                            <td>
                                <?= htmlspecialchars($item['new_start_date']) ?>
                                <br>
                                <small>
                                    đến <?= htmlspecialchars($item['new_end_date'] ?? 'Không thời hạn') ?>
                                </small>
                            </td>

                            <td>
                                <?= number_format((float)$item['old_salary'], 0, ',', '.') ?> đ
                            </td>

                            <td>
                                <?= number_format((float)$item['new_salary'], 0, ',', '.') ?> đ
                            </td>

                            <td>
                                <?= htmlspecialchars($item['renewed_by_name'] ?? 'Không xác định') ?>
                            </td>

                            <td>
                                <?= date('d/m/Y H:i', strtotime($item['created_at'])) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($item['note'] ?? '') ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    <?php endif; ?>
</div>

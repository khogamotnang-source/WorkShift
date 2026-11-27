
<div class="page-heading">
    <div>
        <h1>Chỉnh sửa hợp đồng</h1>
        <p>Cập nhật thông tin hợp đồng lao động</p>
    </div>

    <a href="<?= BASE_URL ?>/?page=contracts" class="btn-secondary">
        <i class="fa-solid fa-arrow-left"></i>
        Quay lại
    </a>
</div>

<div class="content-card">

    <form method="POST" action="<?= BASE_URL ?>/?page=contracts&action=update">

        <input type="hidden" name="id" value="<?= (int)$contract['id'] ?>">

        <div class="form-grid">

            <div class="form-group">
                <label>Nhân viên <span>*</span></label>

                <select name="employee_id" required>
                    <?php foreach ($employees as $employee): ?>
                        <?php if (
                            ($employee['employment_status'] ?? '') === 'working'
                            || (int)$employee['id'] === (int)$contract['employee_id']
                        ): ?>
                            <option
                                value="<?= (int)$employee['id'] ?>"
                                <?= (int)$employee['id'] === (int)$contract['employee_id'] ? 'selected' : '' ?>
                            >
                                <?= htmlspecialchars($employee['employee_code']) ?>
                                - <?= htmlspecialchars($employee['full_name']) ?>
                            </option>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Mã hợp đồng <span>*</span></label>

                <input
                    type="text"
                    name="contract_code"
                    value="<?= htmlspecialchars($contract['contract_code']) ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label>Loại hợp đồng <span>*</span></label>

                <select name="contract_type" required>
                    <?php
                    $types = [
                        'Thử việc',
                        'Có thời hạn',
                        'Không thời hạn',
                        'Thời vụ'
                    ];
                    ?>

                    <?php foreach ($types as $type): ?>
                        <option
                            value="<?= htmlspecialchars($type) ?>"
                            <?= $contract['contract_type'] === $type ? 'selected' : '' ?>
                        >
                            <?= htmlspecialchars($type) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Mức lương (VNĐ) <span>*</span></label>

                <input
                    type="number"
                    name="salary"
                    min="0"
                    step="1000"
                    value="<?= htmlspecialchars($contract['salary']) ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label>Ngày bắt đầu <span>*</span></label>

                <input
                    type="date"
                    name="start_date"
                    value="<?= htmlspecialchars($contract['start_date']) ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label>Ngày kết thúc</label>

                <input
                    type="date"
                    name="end_date"
                    value="<?= htmlspecialchars($contract['end_date'] ?? '') ?>"
                >

                <small>Để trống nếu hợp đồng không thời hạn.</small>
            </div>

            <div class="form-group">
                <label>Trạng thái</label>

                <select name="status">
                    <option value="active" <?= $contract['status'] === 'active' ? 'selected' : '' ?>>
                        Đang hiệu lực
                    </option>

                    <option value="expired" <?= $contract['status'] === 'expired' ? 'selected' : '' ?>>
                        Đã hết hạn
                    </option>

                    <option value="terminated" <?= $contract['status'] === 'terminated' ? 'selected' : '' ?>>
                        Đã chấm dứt
                    </option>
                </select>
            </div>

            <div class="form-group full-width">
                <label>Mô tả / Ghi chú</label>

                <textarea name="description" rows="4"><?= htmlspecialchars($contract['description'] ?? '') ?></textarea>
            </div>

        </div>

        <div class="form-actions">
            <a href="<?= BASE_URL ?>/?page=contracts" class="btn-secondary">
                Hủy
            </a>

            <button type="submit" class="btn-primary">
                <i class="fa-solid fa-floppy-disk"></i>
                Cập nhật hợp đồng
            </button>
        </div>

    </form>

</div>

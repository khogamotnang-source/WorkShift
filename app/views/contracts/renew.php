
<div class="page-heading">
    <div>
        <h1>Gia hạn hợp đồng</h1>
        <p>Cập nhật thông tin và lưu lịch sử gia hạn hợp đồng</p>
    </div>

    <a href="<?= BASE_URL ?>/?page=contracts" class="btn-secondary">
        <i class="fa-solid fa-arrow-left"></i>
        Quay lại
    </a>
</div>

<div class="content-card">

    <form method="POST" action="<?= BASE_URL ?>/?page=contracts&action=processRenew">

        <input type="hidden" name="id" value="<?= (int)$contract['id'] ?>">

        <div class="form-grid">

            <div class="form-group">
                <label>Mã hợp đồng mới</label>
                <input
                    type="text"
                    name="contract_code"
                    value="<?= htmlspecialchars($contract['contract_code'] . '-GH') ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label>Loại hợp đồng</label>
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
                <label>Ngày bắt đầu mới</label>
                <input
                    type="date"
                    name="start_date"
                    value="<?= htmlspecialchars($contract['end_date'] ? date('Y-m-d', strtotime($contract['end_date'] . ' +1 day')) : date('Y-m-d')) ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label>Ngày kết thúc mới</label>
                <input
                    type="date"
                    name="end_date"
                    required
                >
            </div>

            <div class="form-group">
                <label>Mức lương mới (VNĐ)</label>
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
                <label>Nhân viên</label>
                <input
                    type="text"
                    value="<?= htmlspecialchars($contract['full_name']) ?>"
                    disabled
                >
            </div>

            <div class="form-group full-width">
                <label>Ghi chú gia hạn</label>
                <textarea
                    name="note"
                    rows="4"
                    placeholder="Nhập lý do hoặc nội dung gia hạn..."
                ></textarea>
            </div>

        </div>

        <div class="form-actions">
            <a href="<?= BASE_URL ?>/?page=contracts" class="btn-secondary">
                Hủy
            </a>

            <button type="submit" class="btn-primary">
                <i class="fa-solid fa-rotate"></i>
                Xác nhận gia hạn
            </button>
        </div>

    </form>

</div>

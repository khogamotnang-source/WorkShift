
<div class="page-heading">
    <div>
        <h1>Thêm hợp đồng</h1>
        <p>Tạo hợp đồng lao động mới cho nhân viên</p>
    </div>

    <a href="<?= BASE_URL ?>/?page=contracts" class="btn-secondary">
        <i class="fa-solid fa-arrow-left"></i>
        Quay lại
    </a>
</div>

<div class="content-card">

    <form method="POST" action="<?= BASE_URL ?>/?page=contracts&action=store">

        <div class="form-grid">

            <div class="form-group">
                <label>Nhân viên <span>*</span></label>

                <select name="employee_id" required>
                    <option value="">-- Chọn nhân viên --</option>

                    <?php foreach ($employees as $employee): ?>
                        <?php if (($employee['employment_status'] ?? '') === 'working'): ?>
                            <option value="<?= (int)$employee['id'] ?>">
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
                    placeholder="Ví dụ: HD001"
                    required
                >
            </div>

            <div class="form-group">
                <label>Loại hợp đồng <span>*</span></label>

                <select name="contract_type" required>
                    <option value="">-- Chọn loại hợp đồng --</option>
                    <option value="Thử việc">Hợp đồng thử việc</option>
                    <option value="Có thời hạn">Hợp đồng có thời hạn</option>
                    <option value="Không thời hạn">Hợp đồng không thời hạn</option>
                    <option value="Thời vụ">Hợp đồng thời vụ</option>
                </select>
            </div>

            <div class="form-group">
                <label>Mức lương (VNĐ) <span>*</span></label>

                <input
                    type="number"
                    name="salary"
                    min="0"
                    step="1000"
                    placeholder="Ví dụ: 12000000"
                    required
                >
            </div>

            <div class="form-group">
                <label>Ngày bắt đầu <span>*</span></label>

                <input
                    type="date"
                    name="start_date"
                    required
                >
            </div>

            <div class="form-group">
                <label>Ngày kết thúc</label>

                <input
                    type="date"
                    name="end_date"
                >

                <small>Để trống nếu hợp đồng không thời hạn.</small>
            </div>

            <div class="form-group">
                <label>Trạng thái hợp đồng</label>

                <select name="status">
                    <option value="active">Đang hiệu lực</option>
                    <option value="expired">Đã hết hạn</option>
                    <option value="terminated">Đã chấm dứt</option>
                </select>
            </div>

            <div class="form-group full-width">
                <label>Mô tả / Ghi chú</label>

                <textarea
                    name="description"
                    rows="4"
                    placeholder="Nhập nội dung hoặc ghi chú hợp đồng..."
                ></textarea>
            </div>

        </div>

        <div class="form-actions">
            <a href="<?= BASE_URL ?>/?page=contracts" class="btn-secondary">
                Hủy
            </a>

            <button type="submit" class="btn-primary">
                <i class="fa-solid fa-floppy-disk"></i>
                Lưu hợp đồng
            </button>
        </div>

    </form>

</div>

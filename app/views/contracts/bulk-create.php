
<div class="page-heading">
    <div>
        <h1>Ký hợp đồng hàng loạt</h1>
        <p>Tạo hợp đồng cho nhân viên chưa có hợp đồng trong hệ thống</p>
    </div>

    <a href="<?= BASE_URL ?>/?page=contracts" class="btn-secondary">
        <i class="fa-solid fa-arrow-left"></i>
        Quay lại
    </a>
</div>

<div class="content-card">

    <h3>Danh sách nhân viên đủ điều kiện</h3>

    <p>
        Hệ thống tìm những nhân viên đang làm việc và chưa có hợp đồng.
    </p>

    <div class="stat-card" style="margin:20px 0;">
        <div class="stat-icon">
            <i class="fa-solid fa-users"></i>
        </div>
        <div>
            <p>Số nhân viên sẽ được tạo hợp đồng</p>
            <h2><?= count($employees) ?></h2>
        </div>
    </div>

    <?php if (empty($employees)): ?>

        <p>Hiện không có nhân viên nào chưa có hợp đồng.</p>

    <?php else: ?>

        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Mã nhân viên</th>
                        <th>Họ và tên</th>
                        <th>Email</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($employees as $employee): ?>
                        <tr>
                            <td><?= htmlspecialchars($employee->employee_code) ?></td>
                            <td><?= htmlspecialchars($employee->full_name) ?></td>
                            <td><?= htmlspecialchars($employee->email ?? '') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <hr style="margin:25px 0;">

        <h3>Thông tin hợp đồng áp dụng chung</h3>

        <form method="POST"
              action="<?= BASE_URL ?>/?page=contracts&action=bulkCreate"
              onsubmit="return confirm('Bạn xác nhận tạo hợp đồng cho tất cả nhân viên trong danh sách?');">

            <div class="form-grid">

                <div class="form-group">
                    <label>Loại hợp đồng</label>
<select name="contract_type" required>
    <option value="">-- Chọn loại hợp đồng --</option>
    <option value="Thử việc">Hợp đồng thử việc</option>
    <option value="Có thời hạn">Hợp đồng có thời hạn</option>
    <option value="Không thời hạn">Hợp đồng không thời hạn</option>
    <option value="Thời vụ">Hợp đồng thời vụ</option>
</select>
                </div>

                <div class="form-group">
                    <label>Mức lương (VNĐ)</label>
                    <input type="number" name="salary"
                           min="1" step="1000" required
                           placeholder="Ví dụ: 10000000">
                </div>

                <div class="form-group">
                    <label>Ngày bắt đầu</label>
                    <input type="date" name="start_date" required>
                </div>

                <div class="form-group">
                    <label>Ngày kết thúc</label>
                    <input type="date" name="end_date">
                    <small>Để trống nếu không xác định thời hạn.</small>
                </div>

                <div class="form-group" style="grid-column:1/-1;">
                    <label>Mô tả / Ghi chú</label>
                    <textarea name="description" rows="4"
                              placeholder="Nhập nội dung chung của hợp đồng..."></textarea>
                </div>

            </div>

            <div style="display:flex; gap:10px; margin-top:20px;">
                <button type="submit" class="btn-success">
                    <i class="fa-solid fa-file-signature"></i>
                    Xác nhận ký hàng loạt
                </button>

                <a href="<?= BASE_URL ?>/?page=contracts"
                   class="btn-secondary">
                    Hủy
                </a>
            </div>

        </form>

    <?php endif; ?>

</div>


<div class="page-heading">

    <div>
        <h1>Quản lý phòng ban</h1>

        <p>
            Quản lý danh sách và thông tin các phòng ban.
        </p>
    </div>

    <div class="today">
        <?= count($departments) ?> phòng ban
    </div>

</div>

<div class="content-card">

    <div class="table-header">

        <div>
            <h3>Danh sách phòng ban</h3>

            <p>Thông tin các phòng ban trong công ty</p>
        </div>

    </div>

    <div class="table-responsive">

        <table>

            <thead>
                <tr>
                    <th>STT</th>
                    <th>Mã phòng ban</th>
                    <th>Tên phòng ban</th>
                    <th>Mô tả</th>
                </tr>
            </thead>

            <tbody>

                <?php if (!empty($departments)): ?>

                    <?php foreach ($departments as $index => $department): ?>

                        <tr>

                            <td><?= $index + 1 ?></td>

                            <td>
                                <span class="department-code">
                                    <?= htmlspecialchars($department['department_code']) ?>
                                </span>
                            </td>

                            <td>
                                <strong>
                                    <?= htmlspecialchars($department['department_name']) ?>
                                </strong>
                            </td>

                            <td>
                                <?= htmlspecialchars($department['description'] ?? '') ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="4" class="empty">
                            Chưa có phòng ban nào.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Quản lý người dùng</h2>
    <a href="index.php?page=user&action=create" class="btn btn-primary">+ Thêm người dùng</a>
</div>
<table class="table table-bordered table-hover">
    <tr><th>ID</th><th>Họ tên</th><th>Email</th><th>Vai trò</th></tr>
    <?php foreach ($rows as $row): ?>
        <tr>
            <?php foreach ($row as $value): ?>
                <td><?= htmlspecialchars((string)$value) ?></td>
            <?php endforeach; ?>
        </tr>
    <?php endforeach; ?>
</table>
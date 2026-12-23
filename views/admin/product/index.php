<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Quản lý sản phẩm</h2>
    <a href="index.php?page=product&action=create" class="btn btn-primary">+ Thêm sản phẩm</a>
</div>
<table class="table table-bordered table-hover">
    <tr><th>ID</th><th>Tên sản phẩm</th><th>Giá</th><th>Số lượng</th></tr>
    <?php foreach ($rows as $row): ?>
        <tr>
            <?php foreach ($row as $value): ?>
                <td><?= htmlspecialchars((string)$value) ?></td>
            <?php endforeach; ?>
        </tr>
    <?php endforeach; ?>
</table>
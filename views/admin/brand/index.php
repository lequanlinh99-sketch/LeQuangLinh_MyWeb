<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Quản lý thương hiệu</h2>
    <a href="index.php?page=brand&action=create" class="btn btn-primary">+ Thêm thương hiệu</a>
</div>
<table class="table table-bordered table-hover">
    <tr><th>ID</th><th>Tên thương hiệu</th><th>Slug</th><th>Trạng thái</th></tr>
    <?php foreach ($rows as $row): ?>
        <tr>
            <td><?= $row["id"] ?></td>
            <td><?= htmlspecialchars($row["name"]) ?></td>
            <td><?= htmlspecialchars($row["slug"] ?? "") ?></td>
            <td><?= $row["status"] == 1 ? "Hoạt động" : "Ngừng hoạt động" ?></td>
        </tr>
    <?php endforeach; ?>
</table>
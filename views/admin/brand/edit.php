<h2>Sửa thương hiệu</h2>
<?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
<form method="POST" action="index.php?page=brand&action=update">
    <input type="hidden" name="id" value="<?= $row["id"] ?>">
    <input name="name" class="form-control mb-3" value="<?= htmlspecialchars($row["name"]) ?>" required>
    <input name="slug" class="form-control mb-3" value="<?= htmlspecialchars($row["slug"] ?? "") ?>">
    <select name="status" class="form-select mb-3">
        <option value="1">Hoạt động</option>
        <option value="0" <?= $row["status"] == 0 ? "selected" : "" ?>>Ngừng hoạt động</option>
    </select>
    <button class="btn btn-primary">Lưu</button>
</form>
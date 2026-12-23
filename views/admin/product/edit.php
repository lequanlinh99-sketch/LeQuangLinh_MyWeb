<h2>Sửa sản phẩm</h2>
<?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
<form method="POST" action="index.php?page=product&action=update">
    <input type="hidden" name="id" value="<?= $row["id"] ?>">
    <input name="name" class="form-control mb-3" value="<?= htmlspecialchars($row["name"]) ?>" required>
    <select name="category_id" class="form-select mb-3">
        <?php foreach ($categories as $c): ?>
            <option value="<?= $c["id"] ?>" <?= $c["id"] == $row["category_id"] ? "selected" : "" ?>><?= htmlspecialchars($c["name"]) ?></option>
        <?php endforeach; ?>
    </select>
    <input type="number" step="0.01" min="0" name="price" class="form-control mb-3" value="<?= $row["price"] ?>">
    <input type="number" min="0" name="quantity" class="form-control mb-3" value="<?= $row["quantity"] ?>">
    <button class="btn btn-primary">Lưu</button>
</form>
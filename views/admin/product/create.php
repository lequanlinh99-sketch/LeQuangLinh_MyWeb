<h2>Thêm sản phẩm</h2>
<?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
<form method="POST" action="index.php?page=product&action=store">
    <input name="name" class="form-control mb-3" placeholder="Tên sản phẩm" required>
    <select name="category_id" class="form-select mb-3" required>
        <option value="">-- Chọn danh mục --</option>
        <?php foreach ($categories as $c): ?>
            <option value="<?= $c["id"] ?>"><?= htmlspecialchars($c["name"]) ?></option>
        <?php endforeach; ?>
    </select>
    <select name="brand_id" class="form-select mb-3">
        <option value="">-- Chọn thương hiệu --</option>
        <?php foreach ($brands as $b): ?>
            <option value="<?= $b["id"] ?>"><?= htmlspecialchars($b["name"]) ?></option>
        <?php endforeach; ?>
    </select>
    <input type="number" name="price" min="0" class="form-control mb-3" placeholder="Giá" required>
    <input type="number" name="quantity" min="0" class="form-control mb-3" placeholder="Số lượng" required>
    <textarea name="description" class="form-control mb-3" placeholder="Mô tả"></textarea>
    <button class="btn btn-primary">Lưu</button>
    <a href="index.php?page=product" class="btn btn-secondary">Quay lại</a>
</form>
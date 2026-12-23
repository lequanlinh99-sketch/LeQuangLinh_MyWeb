<h2>Cập nhật danh mục</h2>
<?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
<form method="POST" action="index.php?page=category&action=update">
    <input type="hidden" name="id" value="<?= $category->id ?>">
    <label class="form-label">Tên danh mục</label>
    <input name="name" class="form-control mb-3" value="<?= htmlspecialchars($category->name) ?>" required>
    <label class="form-label">Slug</label>
    <input name="slug" class="form-control mb-3" value="<?= htmlspecialchars($category->slug ?? "") ?>">
    <label class="form-label">Mô tả</label>
    <textarea name="description" class="form-control mb-3"><?= htmlspecialchars($category->description ?? "") ?></textarea>
    <label class="form-label">Trạng thái</label>
    <select name="status" class="form-select mb-3">
        <option value="1" <?= $category->status === 1 ? "selected" : "" ?>>Hoạt động</option>
        <option value="0" <?= $category->status === 0 ? "selected" : "" ?>>Ngừng hoạt động</option>
    </select>
    <button class="btn btn-primary">Lưu dữ liệu</button>
    <a href="index.php?page=category" class="btn btn-secondary">Quay lại</a>
</form>
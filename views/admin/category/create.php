<h2>Thêm danh mục</h2>
<?php if (!empty($error)): ?>
    <div class="alert alert-danger">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>
<form method="POST"
      action="index.php?page=category&action=store">
    <div class="mb-3">
        <label class="form-label">Tên danh mục</label>
        <input type="text" name="name"
                class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Slug</label>
        <input type="text" name="slug"
                class="form-control">
    </div>
    <div class="mb-3">
        <label class="form-label">Mô tả</label>
        <textarea name="description"
                   class="form-control" rows="4"></textarea>
    </div>
    <div class="mb-3">
        <label class="form-label">Trạng thái</label>
        <select name="status" class="form-select">
            <option value="1">Hoạt động</option>
            <option value="0">Ngừng hoạt động</option>
        </select>
    </div>
    <button type="submit" class="btn btn-primary">
         Lưu dữ liệu
    </button>
    <a href="index.php?page=category"
        class="btn btn-secondary">
         Quay lại
    </a>
</form>
<h2>Thêm thương hiệu</h2>
<?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
<form method="POST" action="index.php?page=brand&action=store">
    <input name="name" class="form-control mb-3" placeholder="Tên thương hiệu" required>
    <input name="slug" class="form-control mb-3" placeholder="Slug">
    <textarea name="description" class="form-control mb-3" placeholder="Mô tả"></textarea>
    <button class="btn btn-primary">Lưu</button>
    <a href="index.php?page=brand" class="btn btn-secondary">Quay lại</a>
</form>
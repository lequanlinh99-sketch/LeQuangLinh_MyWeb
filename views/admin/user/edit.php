<a href="index.php?page=user&action=create" class="btn btn-primary mb-3">Thêm người dùng</a>
<h2>Sửa người dùng</h2>
<?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
<form method="POST" action="index.php?page=user&action=update">
    <input type="hidden" name="id" value="<?= $row["id"] ?>">
    <input name="fullname" class="form-control mb-3" value="<?= htmlspecialchars($row["fullname"]) ?>" required>
    <input type="email" name="email" class="form-control mb-3" value="<?= htmlspecialchars($row["email"]) ?>" required>
    <select name="role" class="form-select mb-3">
        <?php foreach (["customer", "staff", "admin"] as $r): ?>
            <option <?= $r === $row["role"] ? "selected" : "" ?>><?= $r ?></option>
        <?php endforeach; ?>
    </select>
    <input type="password" name="password" class="form-control mb-3" placeholder="Mật khẩu mới (để trống nếu không đổi)">
    <button class="btn btn-primary">Lưu</button>
</form>
<h2>Thêm người dùng</h2>
<?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
<form method="POST" action="index.php?page=user&action=store">
    <input name="fullname" class="form-control mb-3" placeholder="Họ tên" required>
    <input name="username" class="form-control mb-3" placeholder="Tên đăng nhập" required>
    <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
    <input type="password" name="password" class="form-control mb-3" placeholder="Mật khẩu" minlength="6" required>
    <input name="phone" class="form-control mb-3" placeholder="Số điện thoại" maxlength="20">
    <input name="address" class="form-control mb-3" placeholder="Địa chỉ" maxlength="255">

    <label class="form-label">Vai trò</label>
    <select name="role" class="form-select mb-3">
        <option value="customer">Khách hàng</option>
        <option value="staff">Nhân viên</option>
        <option value="admin">Quản trị</option>
    </select>

    <label class="form-label">Trạng thái</label>
    <select name="status" class="form-select mb-3">
        <option value="1">Hoạt động</option>
        <option value="0">Bị khóa</option>
    </select>

    <button class="btn btn-primary">Lưu</button>
    <a href="index.php?page=user" class="btn btn-secondary">Quay lại</a>
</form>
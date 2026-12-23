<?php
require_once PROJECT_ROOT . "/dao/UserDAO.php";

class UserController
{
    public function index(): void
    {
        $title = "Quản lý người dùng";
        $rows = (new UserDAO())->getAll();
        ob_start();
        require PROJECT_ROOT . "/views/admin/user/index.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }
        public function create(string $error = ""): void
    {
        $title = "Thêm người dùng";
        ob_start();
        require PROJECT_ROOT . "/views/admin/user/create.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }

        public function store(): void
    {
        $password = $_POST["password"] ?? "";
        $data = [
            "fullname" => trim($_POST["fullname"] ?? ""),
            "username" => trim($_POST["username"] ?? ""),
            "email"    => trim($_POST["email"] ?? ""),
            "password_hash" => password_hash($password, PASSWORD_DEFAULT),
            "phone"    => trim($_POST["phone"] ?? ""),
            "address"  => trim($_POST["address"] ?? ""),
            "role"     => $_POST["role"] ?? "customer",
            "status"   => ($_POST["status"] ?? "1") === "0" ? 0 : 1,
        ];
        if ($data["fullname"] === "" || $data["username"] === ""
            || !filter_var($data["email"], FILTER_VALIDATE_EMAIL) || strlen($password) < 6
            || !in_array($data["role"], ["admin", "staff", "customer"], true)) {
            $this->create("Dữ liệu chưa hợp lệ (mật khẩu ít nhất 6 ký tự).");
            return;
        }
        try {
            (new UserDAO())->insert($data);
            header("Location: index.php?page=user");
            exit;
        } catch (PDOException $e) {
            $this->create("Không thể thêm. Tên đăng nhập hoặc email có thể đã tồn tại.");
        }
    }
        public function edit(string $error = ""): void
    {
        $row = (new UserDAO())->find((int)($_POST["id"] ?? $_GET["id"] ?? 0));
        if (!$row) { echo "Không tìm thấy."; return; }
        $title = "Sửa người dùng";
        ob_start();
        require PROJECT_ROOT . "/views/admin/user/edit.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }
    public function update(): void
    {
        $fullname = trim($_POST["fullname"] ?? "");
        $email = trim($_POST["email"] ?? "");
        $role = $_POST["role"] ?? "";
        $password = $_POST["password"] ?? "";
        if ($fullname === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)
            || !in_array($role, ["admin", "staff", "customer"], true)
            || ($password !== "" && strlen($password) < 6)) {
            $this->edit("Dữ liệu chưa hợp lệ."); return;
        }
        try {
            (new UserDAO())->update((int)($_POST["id"] ?? 0), $fullname, $email, $role, $password);
            header("Location: index.php?page=user"); exit;
        } catch (PDOException $e) { $this->edit("Không thể cập nhật. Email có thể đã tồn tại."); }
    }
}
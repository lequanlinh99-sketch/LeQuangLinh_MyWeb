<?php
require_once PROJECT_ROOT . "/dao/BrandDAO.php";

class BrandController
{
    public function index(): void
    {
        $title = "Quản lý thương hiệu";
        $rows = (new BrandDAO())->getAll();
        ob_start();
        require PROJECT_ROOT . "/views/admin/brand/index.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }
        public function create(string $error = ""): void
    {
        $title = "Thêm thương hiệu";
        ob_start();
        require PROJECT_ROOT . "/views/admin/brand/create.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }

    public function store(): void
    {
        $name = trim($_POST["name"] ?? "");
        $slug = trim($_POST["slug"] ?? "");
        if ($name === "") {
            $this->create("Vui lòng nhập tên thương hiệu.");
            return;
        }
        try {
            (new BrandDAO())->insert($name, $slug ?: null, trim($_POST["description"] ?? ""));
            header("Location: index.php?page=brand");
            exit;
        } catch (PDOException $e) {
            $this->create("Không thể thêm. Có thể slug đã tồn tại.");
        }
    }
        public function edit(string $error = ""): void
    {
        $row = (new BrandDAO())->find((int)($_POST["id"] ?? $_GET["id"] ?? 0));
        if (!$row) { echo "Không tìm thấy."; return; }
        $title = "Sửa thương hiệu";
        ob_start();
        require PROJECT_ROOT . "/views/admin/brand/edit.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }
    public function update(): void
    {
        $name = trim($_POST["name"] ?? "");
        if ($name === "") { $this->edit("Tên không được trống."); return; }
        try {
            (new BrandDAO())->update((int)($_POST["id"] ?? 0), $name,
                trim($_POST["slug"] ?? "") ?: null, (int)($_POST["status"] ?? 1));
            header("Location: index.php?page=brand"); exit;
        } catch (PDOException $e) { $this->edit("Không thể cập nhật."); }
    }
}
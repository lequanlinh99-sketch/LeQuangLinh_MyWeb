<?php
require_once PROJECT_ROOT . "/dao/ProductDAO.php";

class ProductController
{
    public function index(): void
    {
        $title = "Quản lý sản phẩm";
        $rows = (new ProductDAO())->getAll();
        ob_start();
        require PROJECT_ROOT . "/views/admin/product/index.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }
        public function create(string $error = ""): void
    {
        $title = "Thêm sản phẩm";
        $dao = new ProductDAO();
        $categories = $dao->getOptions("categories");
        $brands = $dao->getOptions("brands");
        ob_start();
        require PROJECT_ROOT . "/views/admin/product/create.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }

    public function store(): void
    {
        $data = [
            "category_id" => (int)($_POST["category_id"] ?? 0),
            "brand_id"    => (int)($_POST["brand_id"] ?? 0) ?: null,
            "name"        => trim($_POST["name"] ?? ""),
            "price"       => (float)($_POST["price"] ?? 0),
            "quantity"    => (int)($_POST["quantity"] ?? 0),
            "description" => trim($_POST["description"] ?? ""),
        ];
        if ($data["name"] === "" || $data["category_id"] <= 0 || $data["price"] < 0 || $data["quantity"] < 0) {
            $this->create("Vui lòng nhập đúng tên, danh mục, giá và số lượng.");
            return;
        }
        try {
            (new ProductDAO())->insert($data);
            header("Location: index.php?page=product");
            exit;
        } catch (PDOException $e) {
            $this->create("Không thể thêm sản phẩm.");
        }
    }
        public function edit(string $error = ""): void
    {
        $dao = new ProductDAO();
        $row = $dao->find((int)($_POST["id"] ?? $_GET["id"] ?? 0));
        if (!$row) { echo "Không tìm thấy."; return; }
        $categories = $dao->getOptions("categories");
        $title = "Sửa sản phẩm";
        ob_start();
        require PROJECT_ROOT . "/views/admin/product/edit.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }
    public function update(): void
    {
        $data = ["id" => (int)($_POST["id"] ?? 0), "category_id" => (int)($_POST["category_id"] ?? 0),
            "name" => trim($_POST["name"] ?? ""), "price" => (float)($_POST["price"] ?? 0),
            "quantity" => (int)($_POST["quantity"] ?? 0)];
        if ($data["name"] === "" || $data["price"] < 0 || $data["quantity"] < 0) {
            $this->edit("Dữ liệu chưa hợp lệ."); return;
        }
        try {
            (new ProductDAO())->update($data);
            header("Location: index.php?page=product"); exit;
        } catch (PDOException $e) { $this->edit("Không thể cập nhật."); }
    }
}
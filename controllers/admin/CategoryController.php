<?php
require_once PROJECT_ROOT . "/dao/CategoryDAO.php";
class CategoryController
{
    public function index(): void
    {
        $title = "Quản lý danh mục";
        $categories = [];
        $error = "";
        try {
            $categoryDAO = new CategoryDAO();
            $categories = $categoryDAO->getAll();
        } catch (PDOException $e) {
            $error = "Không thể tải dữ liệu danh mục.";
        }
        ob_start();
        require PROJECT_ROOT . "/views/admin/category/index.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }
    public function create()
{
    $title = "Thêm danh mục";
    // Bắt đầu lưu nội dung vào bộ đệm
    ob_start();
    // Nhúng View chứa Form thêm danh mục
    require PROJECT_ROOT . "/views/admin/category/create.php";
    // Lấy nội dung và kết thúc bộ đệm
    $content = ob_get_clean();
    // Nhúng Layout chung của Admin
    require PROJECT_ROOT . "/views/admin/layouts/main.php";
}
public function store(): void
{
    // Kiểm tra phương thức HTTP
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        http_response_code(405);
        echo "Phương thức không được hỗ trợ.";
        return;
    }
    $title = "Thêm danh mục";
    $error = "";
    // Tiếp nhận dữ liệu từ Form
    $name = trim($_POST["name"] ?? "");
    $slug = trim($_POST["slug"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $status = (int)($_POST["status"] ?? 1);
    // Kiểm tra dữ liệu đầu vào
    if ($name === "") {
        $error = "Tên danh mục không được để trống.";
    } elseif (mb_strlen($name) > 100 || mb_strlen($slug) > 150) {
        $error = "Tên danh mục hoặc Slug vượt quá độ dài cho phép.";
    } elseif (!in_array($status, [0, 1], true)) {
        $error = "Trạng thái không hợp lệ.";
    } else {
        try {
             // Khởi tạo đối tượng Category
             $category = new Category($name);
             $category->slug = $slug !== "" ? $slug : null;
             $category->description = $description;
             $category->status = $status;
             // Thêm dữ liệu vào cơ sở dữ liệu
             $categoryDAO = new CategoryDAO();
             if ($categoryDAO->insert($category)) {
                 // Chuyển hướng về trang danh sách
                 header("Location: index.php?page=category");
                 exit;
             }
             $error = "Thêm danh mục không thành công.";
         } catch (PDOException $e) {
             $error = "Không thể thêm danh mục.";
         }
    }
    // Hiển thị lại Form nếu có lỗi
    ob_start();
    require PROJECT_ROOT . "/views/admin/category/create.php";
    $content = ob_get_clean();
    require PROJECT_ROOT . "/views/admin/layouts/main.php";
}
public function delete(): void
{
    // Kiểm tra phương thức HTTP
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
          http_response_code(405);
          return;
     }
     // Đọc ID danh mục
     $id = (int)($_POST["id"] ?? 0);
     try {
         $categoryDAO = new CategoryDAO();
          if ($categoryDAO->delete($id)) {
              $mess = "deleted";
          } else {
              $mess = "delete_failed";
          }
     } catch (PDOException $e) {
         $mess = "delete_failed";
     }
    // Chuyển hướng về trang danh sách
    header("Location: " . BASE_URL .
"/admin/index.php?page=category&mess=" . $mess);
    exit;
}
    public function edit(string $error = ""): void
    {
        $id = (int)($_POST["id"] ?? $_GET["id"] ?? 0);
        $category = (new CategoryDAO())->getById($id);
        if (!$category) {
            http_response_code(404);
            echo "Không tìm thấy danh mục.";
            return;
        }
        $title = "Cập nhật danh mục";
        ob_start();
        require PROJECT_ROOT . "/views/admin/category/edit.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }

    public function update(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            return;
        }
        $name = trim($_POST["name"] ?? "");
        $slug = trim($_POST["slug"] ?? "");
        if ($name === "") {
            $this->edit("Tên danh mục không được để trống.");
            return;
        }
        $category = new Category($name);
        $category->id = (int)($_POST["id"] ?? 0);
        $category->slug = $slug !== "" ? $slug : null;
        $category->description = trim($_POST["description"] ?? "");
        $category->status = ($_POST["status"] ?? "1") === "0" ? 0 : 1;
        try {
            (new CategoryDAO())->update($category);
            header("Location: index.php?page=category");
            exit;
        } catch (PDOException $e) {
            $this->edit("Không thể cập nhật. Có thể slug đã tồn tại.");
        }
    }
}
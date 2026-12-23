<?php
require_once __DIR__ . "/../config/app.php";

$page = $_GET["page"] ?? "dashboard";
$action = $_GET["action"] ?? "index";

$controllers = [
    "dashboard" => "DashboardController",
    "category"  => "CategoryController",
    "brand"     => "BrandController",
    "product"   => "ProductController",
    "user"      => "UserController",
];
$actions = ["index", "create", "store", "edit", "update", "delete"];

if (!isset($controllers[$page]) || !in_array($action, $actions, true)) {
    http_response_code(404);
    exit("BẢN MỚI: không có trang " . htmlspecialchars((string)$page));
}

$class = $controllers[$page];
require_once PROJECT_ROOT . "/controllers/admin/$class.php";
$controller = new $class();

if (!method_exists($controller, $action)) {
    exit("Chức năng này chưa được viết.");
}
$controller->$action();
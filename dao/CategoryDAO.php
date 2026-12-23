<?php
require_once __DIR__ . "/../config/DatabasePDO.php";
require_once __DIR__ . "/../models/Category.php";
class CategoryDAO
{
    private PDO $conn;
    public function __construct()
    {
        $this->conn = DatabasePDO::getConnection();
    }
    public function getAll(): array
    {
        $sql = "SELECT * FROM categories ORDER BY id DESC";
        $stmt = $this->conn->query($sql);
        $categories = [];
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $category = new Category($row["name"]);
                $category->id = (int)$row["id"];
                $category->slug = $row["slug"];
                $category->description = $row["description"];
                $category->image = $row["image"];
                $category->status = (int)$row["status"];
                $category->createdAt = $row["created_at"];
                $category->updatedAt = $row["updated_at"];
                $categories[] = $category;
            }
            return $categories;
        }
public function insert(Category $category): bool
{
    $sql = "INSERT INTO categories (name, slug, description, status)
            VALUES (:name, :slug, :description, :status)";
    $stmt = $this->conn->prepare($sql);
    return $stmt->execute([
        "name" => $category->name,
        "slug" => $category->slug,
        "description" => $category->description,
        "status" => $category->status
    ]);
}
    public function getById(int $id): ?Category
    {
        $stmt = $this->conn->prepare("SELECT * FROM categories WHERE id = :id");
        $stmt->execute(["id" => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            return null;
        }
        $category = new Category($row["name"]);
        $category->id = (int)$row["id"];
        $category->slug = $row["slug"];
        $category->description = $row["description"];
        $category->status = (int)$row["status"];
        return $category;
    }

    public function update(Category $category): bool
    {
        $stmt = $this->conn->prepare("UPDATE categories
            SET name = :name, slug = :slug, description = :description, status = :status
            WHERE id = :id");
        return $stmt->execute([
            "name" => $category->name,
            "slug" => $category->slug,
            "description" => $category->description,
            "status" => $category->status,
            "id" => $category->id
        ]);
    }
}
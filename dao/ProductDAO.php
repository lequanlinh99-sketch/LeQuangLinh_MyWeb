<?php
require_once __DIR__ . "/../config/DatabasePDO.php";

class ProductDAO
{
    public function getAll(): array
    {
        $sql = "SELECT id, name, price, quantity FROM products ORDER BY id DESC";
        return DatabasePDO::getConnection()->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
        public function getOptions(string $table): array
    {
        $table = $table === "brands" ? "brands" : "categories";
        return DatabasePDO::getConnection()
            ->query("SELECT id, name FROM $table ORDER BY name")
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function insert(array $data): bool
    {
        $sql = "INSERT INTO products (category_id, brand_id, name, price, quantity, description)
                VALUES (:category_id, :brand_id, :name, :price, :quantity, :description)";
        return DatabasePDO::getConnection()->prepare($sql)->execute($data);
    }
        public function find(int $id): ?array
    {
        $s = DatabasePDO::getConnection()->prepare("SELECT * FROM products WHERE id = ?");
        $s->execute([$id]);
        return $s->fetch(PDO::FETCH_ASSOC) ?: null;
    }
    public function update(array $data): bool
    {
        $s = DatabasePDO::getConnection()->prepare("UPDATE products SET category_id=:category_id,
            name=:name, price=:price, quantity=:quantity WHERE id=:id");
        return $s->execute($data);
    }
}
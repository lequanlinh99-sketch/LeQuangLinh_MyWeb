<?php
require_once __DIR__ . "/../config/DatabasePDO.php";

class BrandDAO
{
    public function getAll(): array
    {
        $sql = "SELECT id, name, slug, status FROM brands ORDER BY id DESC";
        return DatabasePDO::getConnection()->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
        public function insert(string $name, ?string $slug, string $description): bool
    {
        $stmt = DatabasePDO::getConnection()->prepare(
            "INSERT INTO brands (name, slug, description) VALUES (?, ?, ?)");
        return $stmt->execute([$name, $slug, $description]);
    }
        public function find(int $id): ?array
    {
        $s = DatabasePDO::getConnection()->prepare("SELECT * FROM brands WHERE id = ?");
        $s->execute([$id]);
        return $s->fetch(PDO::FETCH_ASSOC) ?: null;
    }
    public function update(int $id, string $name, ?string $slug, int $status): bool
    {
        $s = DatabasePDO::getConnection()->prepare("UPDATE brands SET name=?, slug=?, status=? WHERE id=?");
        return $s->execute([$name, $slug, $status, $id]);
    }
}
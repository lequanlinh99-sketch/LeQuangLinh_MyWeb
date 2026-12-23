<?php
require_once __DIR__ . "/../config/DatabasePDO.php";

class UserDAO
{
    public function getAll(): array
    {
        $sql = "SELECT id, fullname, email, role FROM users ORDER BY id DESC";
        return DatabasePDO::getConnection()->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
           public function insert(array $data): bool
    {
        $sql = "INSERT INTO users (fullname, username, email, password_hash, phone, address, role, status)
                VALUES (:fullname, :username, :email, :password_hash, :phone, :address, :role, :status)";
        return DatabasePDO::getConnection()->prepare($sql)->execute($data);
    }
        public function find(int $id): ?array
    {
        $s = DatabasePDO::getConnection()->prepare("SELECT id, fullname, email, role FROM users WHERE id = ?");
        $s->execute([$id]);
        return $s->fetch(PDO::FETCH_ASSOC) ?: null;
    }
    public function update(int $id, string $fullname, string $email, string $role, string $password): bool
    {
        $conn = DatabasePDO::getConnection();
        $ok = $conn->prepare("UPDATE users SET fullname=?, email=?, role=? WHERE id=?")
                   ->execute([$fullname, $email, $role, $id]);
        if ($password !== "") {
            $ok = $conn->prepare("UPDATE users SET password_hash=? WHERE id=?")
                       ->execute([password_hash($password, PASSWORD_DEFAULT), $id]);
        }
        return $ok;
    }
    
}
<?php
/**
 * Lapakin.com - User Model
 */

require_once __DIR__ . '/../config/database.php';

class User {
    public static function findById(int $id): ?array {
        $stmt = Database::query("SELECT * FROM users WHERE id = ? LIMIT 1", [$id]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public static function findByEmail(string $email): ?array {
        $stmt = Database::query("SELECT * FROM users WHERE email = ? LIMIT 1", [trim($email)]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public static function create(array $data): int {
        $sql = "INSERT INTO users (name, email, password_hash, phone, role) VALUES (?, ?, ?, ?, ?)";
        $params = [
            trim($data['name']),
            trim(strtolower($data['email'])),
            $data['password_hash'],
            trim($data['phone']),
            $data['role'] ?? 'owner'
        ];
        Database::query($sql, $params);
        return (int)Database::getConnection()->lastInsertId();
    }

    public static function getAll(int $limit = 50, int $offset = 0): array {
        $stmt = Database::query("SELECT id, name, email, phone, role, created_at FROM users ORDER BY id DESC LIMIT ? OFFSET ?", [$limit, $offset]);
        return $stmt->fetchAll();
    }

    public static function countAll(): int {
        $stmt = Database::query("SELECT COUNT(*) as total FROM users");
        return (int)$stmt->fetch()['total'];
    }
}

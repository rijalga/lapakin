<?php
/**
 * Lapakin.com - Category Model
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/security.php';

class Category {
    public static function getAll(): array {
        $stmt = Database::query("SELECT * FROM categories ORDER BY name ASC");
        return $stmt->fetchAll();
    }

    public static function getPopular(int $limit = 8): array {
        $stmt = Database::query("SELECT * FROM categories WHERE is_popular = 1 ORDER BY name ASC LIMIT ?", [$limit]);
        return $stmt->fetchAll();
    }

    public static function getById(int $id): ?array {
        $stmt = Database::query("SELECT * FROM categories WHERE id = ? LIMIT 1", [$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function getBySlug(string $slug): ?array {
        $stmt = Database::query("SELECT * FROM categories WHERE slug = ? LIMIT 1", [trim($slug)]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(array $data): int {
        $slug = !empty($data['slug']) ? slugify($data['slug']) : slugify($data['name']);
        
        // Ensure slug uniqueness
        $existing = self::getBySlug($slug);
        if ($existing) {
            $slug .= '-' . rand(100, 999);
        }

        $sql = "INSERT INTO categories (name, slug, icon, description, is_popular) VALUES (?, ?, ?, ?, ?)";
        Database::query($sql, [
            trim($data['name']),
            $slug,
            $data['icon'] ?? 'store',
            $data['description'] ?? null,
            !empty($data['is_popular']) ? 1 : 0
        ]);
        return (int)Database::getConnection()->lastInsertId();
    }

    public static function update(int $id, array $data): bool {
        $slug = !empty($data['slug']) ? slugify($data['slug']) : slugify($data['name']);
        
        $sql = "UPDATE categories SET name = ?, slug = ?, icon = ?, description = ?, is_popular = ? WHERE id = ?";
        Database::query($sql, [
            trim($data['name']),
            $slug,
            $data['icon'] ?? 'store',
            $data['description'] ?? null,
            !empty($data['is_popular']) ? 1 : 0,
            $id
        ]);
        return true;
    }

    public static function delete(int $id): bool {
        Database::query("DELETE FROM categories WHERE id = ?", [$id]);
        return true;
    }
}

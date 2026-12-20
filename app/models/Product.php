<?php
/**
 * Lapakin.com - Product Model
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/security.php';

class Product {
    public static function findById(int $id): ?array {
        $sql = "SELECT p.*, pc.name AS category_name, s.name AS store_name, s.slug AS store_slug, s.phone AS store_phone
                FROM products p
                LEFT JOIN product_categories pc ON p.category_id = pc.id
                JOIN stores s ON p.store_id = s.id
                WHERE p.id = ? LIMIT 1";
        $stmt = Database::query($sql, [$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function findByStoreAndSlug(int $storeId, string $slug): ?array {
        $sql = "SELECT p.*, pc.name AS category_name, s.name AS store_name, s.slug AS store_slug, s.phone AS store_phone
                FROM products p
                LEFT JOIN product_categories pc ON p.category_id = pc.id
                JOIN stores s ON p.store_id = s.id
                WHERE p.store_id = ? AND p.slug = ? LIMIT 1";
        $stmt = Database::query($sql, [$storeId, trim($slug)]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function generateUniqueProductSlug(int $storeId, string $name, ?int $excludeId = null): string {
        $baseSlug = slugify($name);
        $slug = $baseSlug;
        $counter = 1;

        while (true) {
            $sql = "SELECT id FROM products WHERE store_id = ? AND slug = ?";
            $params = [$storeId, $slug];
            if ($excludeId !== null) {
                $sql .= " AND id != ?";
                $params[] = $excludeId;
            }
            $stmt = Database::query($sql, $params);
            if (!$stmt->fetch()) {
                return $slug;
            }
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }
    }

    public static function getByStoreId(int $storeId, array $filters = []): array {
        $params = [$storeId];
        $where = ["p.store_id = ?"];

        if (isset($filters['is_active'])) {
            $where[] = "p.is_active = ?";
            $params[] = (int)$filters['is_active'];
        }

        if (!empty($filters['category_id'])) {
            $where[] = "p.category_id = ?";
            $params[] = (int)$filters['category_id'];
        }

        if (!empty($filters['keyword'])) {
            $where[] = "(p.name LIKE ? OR p.description LIKE ?)";
            $kw = '%' . trim($filters['keyword']) . '%';
            $params[] = $kw;
            $params[] = $kw;
        }

        if (!empty($filters['availability_status'])) {
            $where[] = "p.availability_status = ?";
            $params[] = $filters['availability_status'];
        }

        $whereClause = implode(" AND ", $where);
        $sql = "SELECT p.*, pc.name AS category_name 
                FROM products p 
                LEFT JOIN product_categories pc ON p.category_id = pc.id 
                WHERE {$whereClause} 
                ORDER BY p.id DESC";

        $stmt = Database::query($sql, $params);
        return $stmt->fetchAll();
    }

    public static function create(array $data): int {
        $slug = self::generateUniqueProductSlug($data['store_id'], $data['name']);

        $sql = "INSERT INTO products (
                    store_id, category_id, name, slug, description,
                    price, unit, stock_mode, stock_quantity,
                    availability_status, image_path, is_active
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stockQuantity = ($data['stock_mode'] === 'managed') ? (int)($data['stock_quantity'] ?? 0) : null;
        $availability = $data['availability_status'] ?? 'available';
        if ($data['stock_mode'] === 'managed' && $stockQuantity <= 0) {
            $availability = 'out_of_stock';
        }

        Database::query($sql, [
            $data['store_id'],
            !empty($data['category_id']) ? (int)$data['category_id'] : null,
            trim($data['name']),
            $slug,
            $data['description'] ?? null,
            (float)$data['price'],
            trim($data['unit'] ?? 'pcs'),
            $data['stock_mode'] ?? 'unmanaged',
            $stockQuantity,
            $availability,
            $data['image_path'] ?? null,
            isset($data['is_active']) ? (int)$data['is_active'] : 1
        ]);

        return (int)Database::getConnection()->lastInsertId();
    }

    public static function update(int $id, int $storeId, array $data): bool {
        $slug = self::generateUniqueProductSlug($storeId, $data['name'], $id);

        $stockQuantity = ($data['stock_mode'] === 'managed') ? (int)($data['stock_quantity'] ?? 0) : null;
        $availability = $data['availability_status'] ?? 'available';
        if ($data['stock_mode'] === 'managed' && $stockQuantity <= 0) {
            $availability = 'out_of_stock';
        }

        $sql = "UPDATE products SET 
                    category_id = ?, name = ?, slug = ?, description = ?,
                    price = ?, unit = ?, stock_mode = ?, stock_quantity = ?,
                    availability_status = ?, is_active = ?";
        $params = [
            !empty($data['category_id']) ? (int)$data['category_id'] : null,
            trim($data['name']),
            $slug,
            $data['description'] ?? null,
            (float)$data['price'],
            trim($data['unit'] ?? 'pcs'),
            $data['stock_mode'] ?? 'unmanaged',
            $stockQuantity,
            $availability,
            isset($data['is_active']) ? (int)$data['is_active'] : 1
        ];

        if (isset($data['image_path'])) {
            $sql .= ", image_path = ?";
            $params[] = $data['image_path'];
        }

        $sql .= " WHERE id = ? AND store_id = ?";
        $params[] = $id;
        $params[] = $storeId;

        $stmt = Database::query($sql, $params);
        return $stmt->rowCount() > 0;
    }

    public static function delete(int $id, int $storeId): bool {
        $stmt = Database::query("DELETE FROM products WHERE id = ? AND store_id = ?", [$id, $storeId]);
        return $stmt->rowCount() > 0;
    }

    // Product Categories (Store-specific)
    public static function getProductCategories(int $storeId): array {
        $stmt = Database::query("SELECT * FROM product_categories WHERE store_id = ? ORDER BY name ASC", [$storeId]);
        return $stmt->fetchAll();
    }

    public static function createProductCategory(int $storeId, string $name): int {
        $slug = slugify($name);
        $stmt = Database::query(
            "INSERT INTO product_categories (store_id, name, slug) VALUES (?, ?, ?)",
            [$storeId, trim($name), $slug]
        );
        return (int)Database::getConnection()->lastInsertId();
    }

    public static function deleteProductCategory(int $id, int $storeId): bool {
        // Disassociate products first
        Database::query("UPDATE products SET category_id = NULL WHERE category_id = ? AND store_id = ?", [$id, $storeId]);
        $stmt = Database::query("DELETE FROM product_categories WHERE id = ? AND store_id = ?", [$id, $storeId]);
        return $stmt->rowCount() > 0;
    }

    public static function countAll(): int {
        $stmt = Database::query("SELECT COUNT(*) as total FROM products WHERE is_active = 1");
        return (int)$stmt->fetch()['total'];
    }
}

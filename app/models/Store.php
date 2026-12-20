<?php
/**
 * Lapakin.com - Store Model
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/security.php';

class Store {
    public static function findById(int $id): ?array {
        $sql = "SELECT s.*, 
                       p.name AS province_name, 
                       r.name AS regency_name, r.type AS regency_type, 
                       d.name AS district_name, 
                       v.name AS village_name,
                       u.name AS owner_name, u.email AS owner_email,
                       (SELECT sv.status FROM store_verifications sv WHERE sv.store_id = s.id ORDER BY sv.id DESC LIMIT 1) AS verification_status
                FROM stores s
                LEFT JOIN provinces p ON s.province_id = p.id
                LEFT JOIN regencies r ON s.regency_id = r.id
                LEFT JOIN districts d ON s.district_id = d.id
                LEFT JOIN villages v ON s.village_id = v.id
                LEFT JOIN users u ON s.user_id = u.id
                WHERE s.id = ? LIMIT 1";
        $stmt = Database::query($sql, [$id]);
        $store = $stmt->fetch();
        return $store ?: null;
    }

    public static function findBySlug(string $slug): ?array {
        $sql = "SELECT s.*, 
                       p.name AS province_name, 
                       r.name AS regency_name, r.type AS regency_type, 
                       d.name AS district_name, 
                       v.name AS village_name,
                       u.name AS owner_name, u.email AS owner_email,
                       (SELECT sv.status FROM store_verifications sv WHERE sv.store_id = s.id ORDER BY sv.id DESC LIMIT 1) AS verification_status
                FROM stores s
                LEFT JOIN provinces p ON s.province_id = p.id
                LEFT JOIN regencies r ON s.regency_id = r.id
                LEFT JOIN districts d ON s.district_id = d.id
                LEFT JOIN villages v ON s.village_id = v.id
                LEFT JOIN users u ON s.user_id = u.id
                WHERE s.slug = ? LIMIT 1";
        $stmt = Database::query($sql, [trim($slug)]);
        $store = $stmt->fetch();
        return $store ?: null;
    }

    public static function findByUserId(int $userId): ?array {
        $sql = "SELECT s.*, 
                       p.name AS province_name, 
                       r.name AS regency_name, r.type AS regency_type, 
                       d.name AS district_name, 
                       v.name AS village_name,
                       (SELECT sv.status FROM store_verifications sv WHERE sv.store_id = s.id ORDER BY sv.id DESC LIMIT 1) AS verification_status
                FROM stores s
                LEFT JOIN provinces p ON s.province_id = p.id
                LEFT JOIN regencies r ON s.regency_id = r.id
                LEFT JOIN districts d ON s.district_id = d.id
                LEFT JOIN villages v ON s.village_id = v.id
                WHERE s.user_id = ? ORDER BY s.id DESC LIMIT 1";
        $stmt = Database::query($sql, [$userId]);
        $store = $stmt->fetch();
        return $store ?: null;
    }

    public static function generateUniqueSlug(string $name, ?int $excludeStoreId = null): string {
        $baseSlug = slugify($name);
        $slug = $baseSlug;
        $counter = 1;

        while (true) {
            $sql = "SELECT id FROM stores WHERE slug = ?";
            $params = [$slug];
            if ($excludeStoreId !== null) {
                $sql .= " AND id != ?";
                $params[] = $excludeStoreId;
            }
            $stmt = Database::query($sql, $params);
            if (!$stmt->fetch()) {
                return $slug;
            }
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }
    }

    public static function create(array $data): int {
        $pdo = Database::getConnection();
        $pdo->beginTransaction();

        try {
            $slug = self::generateUniqueSlug($data['name']);
            $sql = "INSERT INTO stores (
                        user_id, name, slug, description, phone,
                        province_id, regency_id, district_id, village_id,
                        postal_code, address_detail, latitude, longitude,
                        opening_hours, logo, cover_image, status
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $data['user_id'],
                trim($data['name']),
                $slug,
                $data['description'] ?? null,
                clean_phone_wa($data['phone']),
                $data['province_id'],
                $data['regency_id'],
                $data['district_id'],
                !empty($data['village_id']) ? $data['village_id'] : null,
                $data['postal_code'] ?? null,
                trim($data['address_detail']),
                !empty($data['latitude']) ? (float)$data['latitude'] : null,
                !empty($data['longitude']) ? (float)$data['longitude'] : null,
                $data['opening_hours'] ?? null,
                $data['logo'] ?? null,
                $data['cover_image'] ?? null,
                $data['status'] ?? 'active'
            ]);

            $storeId = (int)$pdo->lastInsertId();

            // Store Categories
            if (!empty($data['category_ids']) && is_array($data['category_ids'])) {
                $catStmt = $pdo->prepare("INSERT INTO store_categories (store_id, category_id) VALUES (?, ?)");
                foreach ($data['category_ids'] as $catId) {
                    $catStmt->execute([$storeId, (int)$catId]);
                }
            }

            // Initial verification entry
            $verStmt = $pdo->prepare("INSERT INTO store_verifications (store_id, status, notes) VALUES (?, 'unverified', 'Pendaftaran toko baru')");
            $verStmt->execute([$storeId]);

            $pdo->commit();
            return $storeId;
        } catch (Exception $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public static function updateProfile(int $storeId, array $data): bool {
        $pdo = Database::getConnection();
        $pdo->beginTransaction();

        try {
            $slug = self::generateUniqueSlug($data['name'], $storeId);

            $sql = "UPDATE stores SET 
                        name = ?, slug = ?, description = ?, phone = ?,
                        province_id = ?, regency_id = ?, district_id = ?, village_id = ?,
                        postal_code = ?, address_detail = ?, latitude = ?, longitude = ?,
                        opening_hours = ?";
            $params = [
                trim($data['name']),
                $slug,
                $data['description'] ?? null,
                clean_phone_wa($data['phone']),
                $data['province_id'],
                $data['regency_id'],
                $data['district_id'],
                !empty($data['village_id']) ? $data['village_id'] : null,
                $data['postal_code'] ?? null,
                trim($data['address_detail']),
                !empty($data['latitude']) ? (float)$data['latitude'] : null,
                !empty($data['longitude']) ? (float)$data['longitude'] : null,
                $data['opening_hours'] ?? null
            ];

            if (isset($data['logo'])) {
                $sql .= ", logo = ?";
                $params[] = $data['logo'];
            }
            if (isset($data['cover_image'])) {
                $sql .= ", cover_image = ?";
                $params[] = $data['cover_image'];
            }
            if (isset($data['status'])) {
                $sql .= ", status = ?";
                $params[] = $data['status'];
            }

            // ── Zona Pengiriman ──
            $sql .= ", shipping_free_enabled = ?, shipping_zone_a_enabled = ?, shipping_zone_a_price = ?, shipping_zone_b_enabled = ?, shipping_zone_b_price = ?, shipping_pickup_enabled = ?";
            $params[] = !empty($data['shipping_free_enabled'])   ? 1 : 0;
            $params[] = !empty($data['shipping_zone_a_enabled']) ? 1 : 0;
            $params[] = (int)($data['shipping_zone_a_price'] ?? 0);
            $params[] = !empty($data['shipping_zone_b_enabled']) ? 1 : 0;
            $params[] = (int)($data['shipping_zone_b_price'] ?? 0);
            $params[] = !empty($data['shipping_pickup_enabled']) ? 1 : 0;

            $sql .= " WHERE id = ?";
            $params[] = $storeId;

            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);

            // Update Categories if provided
            if (isset($data['category_ids']) && is_array($data['category_ids'])) {
                $del = $pdo->prepare("DELETE FROM store_categories WHERE store_id = ?");
                $del->execute([$storeId]);

                $catStmt = $pdo->prepare("INSERT INTO store_categories (store_id, category_id) VALUES (?, ?)");
                foreach ($data['category_ids'] as $catId) {
                    $catStmt->execute([$storeId, (int)$catId]);
                }
            }

            $pdo->commit();
            return true;
        } catch (Exception $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public static function getStoreCategories(int $storeId): array {
        $sql = "SELECT c.* FROM categories c 
                JOIN store_categories sc ON c.id = sc.category_id 
                WHERE sc.store_id = ? ORDER BY c.name ASC";
        $stmt = Database::query($sql, [$storeId]);
        return $stmt->fetchAll();
    }

    public static function getPhotos(int $storeId): array {
        $stmt = Database::query("SELECT * FROM store_photos WHERE store_id = ? ORDER BY id DESC", [$storeId]);
        return $stmt->fetchAll();
    }

    public static function addPhoto(int $storeId, string $imagePath, ?string $caption = null): int {
        $stmt = Database::query(
            "INSERT INTO store_photos (store_id, image_path, caption) VALUES (?, ?, ?)",
            [$storeId, $imagePath, $caption]
        );
        return (int)Database::getConnection()->lastInsertId();
    }

    public static function deletePhoto(int $photoId, int $storeId): bool {
        $stmt = Database::query("DELETE FROM store_photos WHERE id = ? AND store_id = ?", [$photoId, $storeId]);
        return $stmt->rowCount() > 0;
    }

    public static function getVerificationHistory(int $storeId): array {
        $sql = "SELECT sv.*, u.name AS reviewer_name 
                FROM store_verifications sv 
                LEFT JOIN users u ON sv.reviewed_by = u.id 
                WHERE sv.store_id = ? 
                ORDER BY sv.id DESC";
        $stmt = Database::query($sql, [$storeId]);
        return $stmt->fetchAll();
    }

    public static function setVerificationStatus(int $storeId, string $status, ?string $notes = null, ?int $reviewerId = null): bool {
        $stmt = Database::query(
            "INSERT INTO store_verifications (store_id, status, notes, reviewed_by) VALUES (?, ?, ?, ?)",
            [$storeId, $status, $notes, $reviewerId]
        );
        return true;
    }

    /**
     * Search and Filter Stores with Pagination and Optional Distance Sorting
     */
    public static function searchStores(
        array $filters = [],
        int $page = 1,
        int $perPage = 12,
        ?float $userLat = null,
        ?float $userLng = null
    ): array {
        $offset = ($page - 1) * $perPage;
        $params = [];
        $where = ["s.status = 'active'"];

        // 1. Location filters
        if (!empty($filters['province_id'])) {
            $where[] = "s.province_id = ?";
            $params[] = $filters['province_id'];
        }
        if (!empty($filters['regency_id'])) {
            $where[] = "s.regency_id = ?";
            $params[] = $filters['regency_id'];
        }
        if (!empty($filters['district_id'])) {
            $where[] = "s.district_id = ?";
            $params[] = $filters['district_id'];
        }
        if (!empty($filters['village_id'])) {
            $where[] = "s.village_id = ?";
            $params[] = $filters['village_id'];
        }

        // 2. Business Category filter
        $joinCategory = "";
        if (!empty($filters['category_id'])) {
            $joinCategory = " JOIN store_categories sc_f ON s.id = sc_f.store_id AND sc_f.category_id = ? ";
            $params[] = (int)$filters['category_id'];
        }

        // 3. Verification filter (for directory or admin)
        if (!empty($filters['verification_status'])) {
            $where[] = "(SELECT sv.status FROM store_verifications sv WHERE sv.store_id = s.id ORDER BY sv.id DESC LIMIT 1) = ?";
            $params[] = $filters['verification_status'];
        }

        // 4. Keyword search (matches store name, description, address, OR product names)
        if (!empty($filters['keyword'])) {
            $kw = '%' . trim($filters['keyword']) . '%';
            $where[] = "(s.name LIKE ? OR s.description LIKE ? OR s.address_detail LIKE ? 
                        OR EXISTS (SELECT 1 FROM products pr WHERE pr.store_id = s.id AND pr.name LIKE ? AND pr.is_active = 1))";
            $params[] = $kw;
            $params[] = $kw;
            $params[] = $kw;
            $params[] = $kw;
        }

        $distanceSelect = "NULL AS distance_km";
        $orderBy = "s.id DESC";

        // If GPS coordinates provided and valid, calculate Haversine distance in KM
        if ($userLat !== null && $userLng !== null && is_numeric($userLat) && is_numeric($userLng)) {
            $distanceSelect = "(6371 * acos(
                cos(radians(?)) * cos(radians(s.latitude)) * cos(radians(s.longitude) - radians(?)) + 
                sin(radians(?)) * sin(radians(s.latitude))
            )) AS distance_km";
            array_unshift($params, (float)$userLat, (float)$userLng, (float)$userLat);
            $orderBy = "CASE WHEN s.latitude IS NOT NULL AND s.longitude IS NOT NULL THEN 0 ELSE 1 END, distance_km ASC, s.id DESC";
        }

        $whereClause = implode(" AND ", $where);

        $sql = "SELECT s.*, 
                       p.name AS province_name, 
                       r.name AS regency_name, r.type AS regency_type, 
                       d.name AS district_name, 
                       v.name AS village_name,
                       {$distanceSelect},
                       (SELECT sv.status FROM store_verifications sv WHERE sv.store_id = s.id ORDER BY sv.id DESC LIMIT 1) AS verification_status,
                       (SELECT COUNT(*) FROM products p_cnt WHERE p_cnt.store_id = s.id AND p_cnt.is_active = 1) AS product_count
                FROM stores s
                {$joinCategory}
                LEFT JOIN provinces p ON s.province_id = p.id
                LEFT JOIN regencies r ON s.regency_id = r.id
                LEFT JOIN districts d ON s.district_id = d.id
                LEFT JOIN villages v ON s.village_id = v.id
                WHERE {$whereClause}
                ORDER BY {$orderBy}
                LIMIT ? OFFSET ?";

        $params[] = $perPage;
        $params[] = $offset;

        $stmt = Database::query($sql, $params);
        return $stmt->fetchAll();
    }

    public static function countStores(array $filters = []): int {
        $params = [];
        $where = ["s.status = 'active'"];

        if (!empty($filters['province_id'])) {
            $where[] = "s.province_id = ?";
            $params[] = $filters['province_id'];
        }
        if (!empty($filters['regency_id'])) {
            $where[] = "s.regency_id = ?";
            $params[] = $filters['regency_id'];
        }
        if (!empty($filters['district_id'])) {
            $where[] = "s.district_id = ?";
            $params[] = $filters['district_id'];
        }
        if (!empty($filters['village_id'])) {
            $where[] = "s.village_id = ?";
            $params[] = $filters['village_id'];
        }

        $joinCategory = "";
        if (!empty($filters['category_id'])) {
            $joinCategory = " JOIN store_categories sc_f ON s.id = sc_f.store_id AND sc_f.category_id = ? ";
            $params[] = (int)$filters['category_id'];
        }

        if (!empty($filters['verification_status'])) {
            $where[] = "(SELECT sv.status FROM store_verifications sv WHERE sv.store_id = s.id ORDER BY sv.id DESC LIMIT 1) = ?";
            $params[] = $filters['verification_status'];
        }

        if (!empty($filters['keyword'])) {
            $kw = '%' . trim($filters['keyword']) . '%';
            $where[] = "(s.name LIKE ? OR s.description LIKE ? OR s.address_detail LIKE ? 
                        OR EXISTS (SELECT 1 FROM products pr WHERE pr.store_id = s.id AND pr.name LIKE ? AND pr.is_active = 1))";
            $params[] = $kw;
            $params[] = $kw;
            $params[] = $kw;
            $params[] = $kw;
        }

        $whereClause = implode(" AND ", $where);
        $sql = "SELECT COUNT(DISTINCT s.id) as total FROM stores s {$joinCategory} WHERE {$whereClause}";
        $stmt = Database::query($sql, $params);
        return (int)$stmt->fetch()['total'];
    }

    public static function getAllForAdmin(array $filters = [], int $page = 1, int $perPage = 20): array {
        $offset = ($page - 1) * $perPage;
        $params = [];
        $where = ["1=1"];

        if (!empty($filters['province_id'])) {
            $where[] = "s.province_id = ?";
            $params[] = $filters['province_id'];
        }
        if (!empty($filters['regency_id'])) {
            $where[] = "s.regency_id = ?";
            $params[] = $filters['regency_id'];
        }
        if (!empty($filters['district_id'])) {
            $where[] = "s.district_id = ?";
            $params[] = $filters['district_id'];
        }
        if (!empty($filters['status'])) {
            $where[] = "s.status = ?";
            $params[] = $filters['status'];
        }
        if (!empty($filters['verification_status'])) {
            $where[] = "(SELECT sv.status FROM store_verifications sv WHERE sv.store_id = s.id ORDER BY sv.id DESC LIMIT 1) = ?";
            $params[] = $filters['verification_status'];
        }
        if (!empty($filters['keyword'])) {
            $kw = '%' . trim($filters['keyword']) . '%';
            $where[] = "(s.name LIKE ? OR u.name LIKE ? OR u.email LIKE ?)";
            $params[] = $kw;
            $params[] = $kw;
            $params[] = $kw;
        }

        $whereClause = implode(" AND ", $where);
        $sql = "SELECT s.*, 
                       p.name AS province_name, 
                       r.name AS regency_name, r.type AS regency_type, 
                       d.name AS district_name, 
                       u.name AS owner_name, u.email AS owner_email,
                       (SELECT sv.status FROM store_verifications sv WHERE sv.store_id = s.id ORDER BY sv.id DESC LIMIT 1) AS verification_status,
                       (SELECT COUNT(*) FROM products pr WHERE pr.store_id = s.id) AS total_products,
                       (SELECT COUNT(*) FROM orders o WHERE o.store_id = s.id) AS total_orders
                FROM stores s
                LEFT JOIN provinces p ON s.province_id = p.id
                LEFT JOIN regencies r ON s.regency_id = r.id
                LEFT JOIN districts d ON s.district_id = d.id
                LEFT JOIN users u ON s.user_id = u.id
                WHERE {$whereClause}
                ORDER BY s.id DESC
                LIMIT ? OFFSET ?";

        $params[] = $perPage;
        $params[] = $offset;

        $stmt = Database::query($sql, $params);
        return $stmt->fetchAll();
    }
}

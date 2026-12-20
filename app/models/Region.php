<?php
/**
 * Lapakin.com - Indonesian Region Model
 */

require_once __DIR__ . '/../config/database.php';

class Region {
    public static function getProvinces(): array {
        $stmt = Database::query("SELECT id, name FROM provinces ORDER BY name ASC");
        return $stmt->fetchAll();
    }

    public static function getRegenciesByProvince(string $provinceId): array {
        $stmt = Database::query(
            "SELECT id, province_id, name, type FROM regencies WHERE province_id = ? ORDER BY name ASC",
            [$provinceId]
        );
        return $stmt->fetchAll();
    }

    public static function getDistrictsByRegency(string $regencyId): array {
        $stmt = Database::query(
            "SELECT id, regency_id, name FROM districts WHERE regency_id = ? ORDER BY name ASC",
            [$regencyId]
        );
        return $stmt->fetchAll();
    }

    public static function getVillagesByDistrict(string $districtId): array {
        $stmt = Database::query(
            "SELECT id, district_id, name, postal_code FROM villages WHERE district_id = ? ORDER BY name ASC",
            [$districtId]
        );
        return $stmt->fetchAll();
    }

    /**
     * Strict Server-Side Hierarchy Validation
     * Ensures selected Regency belongs to selected Province,
     * District belongs to Regency, and Village belongs to District.
     */
    public static function validateHierarchy(
        string $provinceId,
        string $regencyId,
        string $districtId,
        ?string $villageId = null
    ): array {
        // 1. Check province exists
        $stmt = Database::query("SELECT id FROM provinces WHERE id = ?", [$provinceId]);
        if (!$stmt->fetch()) {
            return ['valid' => false, 'error' => 'Provinsi yang dipilih tidak valid.'];
        }

        // 2. Check regency belongs to province
        $stmt = Database::query("SELECT id FROM regencies WHERE id = ? AND province_id = ?", [$regencyId, $provinceId]);
        if (!$stmt->fetch()) {
            return ['valid' => false, 'error' => 'Kabupaten/Kota yang dipilih tidak berada dalam provinsi tersebut.'];
        }

        // 3. Check district belongs to regency
        $stmt = Database::query("SELECT id FROM districts WHERE id = ? AND regency_id = ?", [$districtId, $regencyId]);
        if (!$stmt->fetch()) {
            return ['valid' => false, 'error' => 'Kecamatan yang dipilih tidak berada dalam Kabupaten/Kota tersebut.'];
        }

        // 4. Check village if provided
        if (!empty($villageId)) {
            $stmt = Database::query("SELECT id, postal_code FROM villages WHERE id = ? AND district_id = ?", [$villageId, $districtId]);
            $village = $stmt->fetch();
            if (!$village) {
                return ['valid' => false, 'error' => 'Kelurahan/Desa yang dipilih tidak berada dalam Kecamatan tersebut.'];
            }
        }

        return ['valid' => true, 'error' => null];
    }

    /**
     * Get human-readable names for region IDs
     */
    public static function getRegionNames(
        string $provinceId,
        string $regencyId,
        string $districtId,
        ?string $villageId = null
    ): array {
        $p = Database::query("SELECT name FROM provinces WHERE id = ?", [$provinceId])->fetch();
        $r = Database::query("SELECT name, type FROM regencies WHERE id = ?", [$regencyId])->fetch();
        $d = Database::query("SELECT name FROM districts WHERE id = ?", [$districtId])->fetch();
        $v = !empty($villageId) ? Database::query("SELECT name, postal_code FROM villages WHERE id = ?", [$villageId])->fetch() : null;

        return [
            'province' => $p['name'] ?? '',
            'regency'  => $r['name'] ?? '',
            'district' => $d['name'] ?? '',
            'village'  => $v['name'] ?? '',
            'postal_code' => $v['postal_code'] ?? ''
        ];
    }
}

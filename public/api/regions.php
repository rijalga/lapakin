<?php
/**
 * Lapakin.com - Region Dependent Dropdown API
 * Sumber data: Database lokal (MySQL) dengan fallback ke emsifa API (data Kemendagri)
 * URL: /api/regions.php?action=provinces|regencies|districts|villages
 */

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: public, max-age=86400'); // cache 24 jam

require_once __DIR__ . '/../../app/config/config.php';
require_once __DIR__ . '/../../app/config/database.php';
require_once __DIR__ . '/../../app/models/Region.php';

$action = $_GET['action'] ?? '';

// =========================================================
// Helper: Fetch dari emsifa API (fallback eksternal)
// =========================================================
function fetchEmsifa(string $url): ?array {
    $ctx = stream_context_create([
        'http' => [
            'timeout'        => 8,
            'method'         => 'GET',
            'header'         => "User-Agent: Lapakin.com/1.0\r\n",
            'ignore_errors'  => true,
        ],
        'ssl' => ['verify_peer' => false, 'verify_peer_name' => false],
    ]);
    $raw = @file_get_contents($url, false, $ctx);
    if ($raw === false) return null;
    $arr = json_decode($raw, true);
    return is_array($arr) ? $arr : null;
}

// =========================================================
// Helper: Simpan data emsifa ke database lokal (cache permanen)
// =========================================================
function cacheProvincesToDB(array $rows): void {
    if (empty($rows)) return;
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare("INSERT IGNORE INTO provinces (id, name) VALUES (?, ?)");
    foreach ($rows as $r) {
        if (!empty($r['id']) && !empty($r['name'])) {
            $stmt->execute([$r['id'], $r['name']]);
        }
    }
}

function cacheRegeniciesToDB(string $provinceId, array $rows): void {
    if (empty($rows)) return;
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare("INSERT IGNORE INTO regencies (id, province_id, name, type) VALUES (?, ?, ?, ?)");
    foreach ($rows as $r) {
        if (!empty($r['id']) && !empty($r['name'])) {
            // Tentukan type dari nama (Kota / Kabupaten)
            $type = (stripos($r['name'], 'Kota') === 0 || stripos($r['name'], 'Kota') !== false) ? 'Kota' : 'Kabupaten';
            $stmt->execute([$r['id'], $provinceId, $r['name'], $type]);
        }
    }
}

function cacheDistrictsToDB(string $regencyId, array $rows): void {
    if (empty($rows)) return;
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare("INSERT IGNORE INTO districts (id, regency_id, name) VALUES (?, ?, ?)");
    foreach ($rows as $r) {
        if (!empty($r['id']) && !empty($r['name'])) {
            $stmt->execute([$r['id'], $regencyId, $r['name']]);
        }
    }
}

function cacheVillagesToDB(string $districtId, array $rows): void {
    if (empty($rows)) return;
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare("INSERT IGNORE INTO villages (id, district_id, name, postal_code) VALUES (?, ?, ?, NULL)");
    foreach ($rows as $r) {
        if (!empty($r['id']) && !empty($r['name'])) {
            $stmt->execute([$r['id'], $districtId, $r['name']]);
        }
    }
}

// =========================================================
// ENDPOINT HANDLER
// =========================================================
try {
    switch ($action) {

        // ----- PROVINSI -----
        case 'provinces':
            $data = Region::getProvinces();

            // Jika database kosong atau hanya sebagian, ambil dari emsifa
            if (count($data) < 34) {
                $ext = fetchEmsifa('https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json');
                if ($ext && count($ext) >= 34) {
                    cacheProvincesToDB($ext);
                    // Konversi format emsifa → format lokal (sama: id, name)
                    $data = array_map(fn($r) => ['id' => $r['id'], 'name' => $r['name']], $ext);
                    // Urutkan A-Z
                    usort($data, fn($a, $b) => strcmp($a['name'], $b['name']));
                }
            }
            echo json_encode(['success' => true, 'data' => $data, 'source' => count($data) >= 34 ? 'db' : 'partial']);
            break;

        // ----- KABUPATEN/KOTA -----
        case 'regencies':
            $provinceId = trim($_GET['province_id'] ?? '');
            if (empty($provinceId)) {
                echo json_encode(['success' => false, 'error' => 'province_id diperlukan']); exit;
            }
            $data = Region::getRegenciesByProvince($provinceId);

            // Fallback: jika kosong, ambil dari emsifa
            if (empty($data)) {
                $ext = fetchEmsifa("https://www.emsifa.com/api-wilayah-indonesia/api/regencies/{$provinceId}.json");
                if ($ext) {
                    cacheRegeniciesToDB($provinceId, $ext);
                    $data = array_map(fn($r) => ['id' => $r['id'], 'name' => $r['name'], 'type' => ''], $ext);
                }
            }
            echo json_encode(['success' => true, 'data' => $data]);
            break;

        // ----- KECAMATAN -----
        case 'districts':
            $regencyId = trim($_GET['regency_id'] ?? '');
            if (empty($regencyId)) {
                echo json_encode(['success' => false, 'error' => 'regency_id diperlukan']); exit;
            }
            $data = Region::getDistrictsByRegency($regencyId);

            // Fallback: jika kosong, ambil dari emsifa
            if (empty($data)) {
                $ext = fetchEmsifa("https://www.emsifa.com/api-wilayah-indonesia/api/districts/{$regencyId}.json");
                if ($ext) {
                    cacheDistrictsToDB($regencyId, $ext);
                    $data = array_map(fn($r) => ['id' => $r['id'], 'name' => $r['name']], $ext);
                }
            }
            echo json_encode(['success' => true, 'data' => $data]);
            break;

        // ----- KELURAHAN/DESA -----
        case 'villages':
            $districtId = trim($_GET['district_id'] ?? '');
            if (empty($districtId)) {
                echo json_encode(['success' => false, 'error' => 'district_id diperlukan']); exit;
            }
            $data = Region::getVillagesByDistrict($districtId);

            // Fallback: jika kosong, ambil dari emsifa
            if (empty($data)) {
                $ext = fetchEmsifa("https://www.emsifa.com/api-wilayah-indonesia/api/villages/{$districtId}.json");
                if ($ext) {
                    cacheVillagesToDB($districtId, $ext);
                    $data = array_map(fn($r) => ['id' => $r['id'], 'name' => $r['name'], 'postal_code' => null], $ext);
                }
            }
            echo json_encode(['success' => true, 'data' => $data]);
            break;

        default:
            echo json_encode(['success' => false, 'error' => 'Aksi tidak valid']);
            break;
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Terjadi kesalahan server: ' . $e->getMessage()]);
}

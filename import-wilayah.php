<?php
/**
 * Lapakin.com - Import Data Wilayah Lengkap dari emsifa/API Kemendagri
 * =======================================================================
 * Jalankan SEKALI via browser: http://localhost/lapakin/import-wilayah.php
 * Atau via CLI: php import-wilayah.php
 *
 * Sumber data: emsifa (https://github.com/emsifa/api-wilayah-indonesia)
 *              Berdasarkan data resmi Kemendagri / pelita.kemendagri.go.id
 * =======================================================================
 * PERINGATAN: Proses ini akan memakan waktu 3-10 menit tergantung koneksi.
 * Jangan tutup browser/terminal selama proses berjalan.
 */

// Izinkan akses hanya dari localhost
if (!in_array($_SERVER['REMOTE_ADDR'] ?? '127.0.0.1', ['127.0.0.1', '::1', 'localhost'])) {
    die('Akses hanya diizinkan dari localhost.');
}

// Naikkan batas waktu eksekusi
set_time_limit(600);
ini_set('memory_limit', '256M');

require_once __DIR__ . '/app/config/config.php';
require_once __DIR__ . '/app/config/database.php';

// ── Output buffer untuk progress live ──
ob_start();
function out(string $msg, string $type = 'info'): void {
    $colors = ['info' => '#334155', 'ok' => '#059669', 'warn' => '#d97706', 'err' => '#dc2626'];
    $color  = $colors[$type] ?? '#334155';
    echo "<p style=\"margin:2px 0; color:{$color}; font-family:monospace;\">{$msg}</p>\n";
    ob_flush(); flush();
}

// ── Fetch helper ──
function fetchJson(string $url): ?array {
    $ctx = stream_context_create([
        'http' => [
            'timeout'       => 15,
            'header'        => "User-Agent: Lapakin.com-Importer/1.0\r\n",
            'ignore_errors' => true,
        ],
        'ssl' => ['verify_peer' => false, 'verify_peer_name' => false],
    ]);
    $raw = @file_get_contents($url, false, $ctx);
    if ($raw === false) return null;
    $arr = json_decode($raw, true);
    return is_array($arr) ? $arr : null;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Import Wilayah Indonesia — Lapakin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body { font-family: sans-serif; background: #f8fafc; padding: 2rem; max-width: 860px; margin: auto; }
    h1   { color: #059669; font-size: 1.6rem; }
    .log { background: #1e293b; color: #94a3b8; padding: 1.25rem; border-radius: 10px; overflow-y: auto; max-height: 60vh; font-size: 0.82rem; line-height: 1.6; }
    .log p { margin: 0; }
    .log p.ok  { color: #34d399; }
    .log p.err { color: #f87171; }
    .log p.warn{ color: #fbbf24; }
    .done-box { background: #ecfdf5; border: 1px solid #6ee7b7; border-radius: 10px; padding: 1rem 1.5rem; margin-top: 1.5rem; }
  </style>
</head>
<body>
<h1>🌏 Import Data Wilayah Indonesia</h1>
<p style="color:#64748b;">Mengambil data lengkap dari <strong>emsifa API</strong> (sumber: data resmi Kemendagri).
   Proses ini memerlukan koneksi internet. Harap tunggu hingga selesai.</p>
<div class="log" id="logBox">
<?php
ob_flush(); flush();

$pdo = Database::getConnection();
$pdo->exec("SET foreign_key_checks = 0");
$pdo->exec("SET NAMES utf8mb4");
$baseUrl = 'https://www.emsifa.com/api-wilayah-indonesia/api';

// ── STEP 1: PROVINSI ──
out('► Mengambil daftar Provinsi...');
$provinces = fetchJson("{$baseUrl}/provinces.json");
if (!$provinces) {
    out('✗ Gagal mengambil data provinsi. Periksa koneksi internet.', 'err');
    exit;
}

$stmtP = $pdo->prepare("INSERT INTO provinces (id, name) VALUES (?,?) ON DUPLICATE KEY UPDATE name=VALUES(name)");
$totalP = 0;
foreach ($provinces as $p) {
    if (!empty($p['id']) && !empty($p['name'])) {
        $stmtP->execute([$p['id'], $p['name']]);
        $totalP++;
    }
}
out("  ✓ {$totalP} provinsi berhasil disimpan.", 'ok');

// ── STEP 2: KABUPATEN/KOTA ──
out('► Mengambil data Kabupaten/Kota untuk setiap provinsi...');
$stmtR = $pdo->prepare("INSERT INTO regencies (id, province_id, name, type) VALUES (?,?,?,?) ON DUPLICATE KEY UPDATE name=VALUES(name), type=VALUES(type)");
$totalR = 0;
foreach ($provinces as $p) {
    $regencies = fetchJson("{$baseUrl}/regencies/{$p['id']}.json");
    if (!$regencies) {
        out("  ⚠ Gagal mengambil regencies untuk {$p['name']}", 'warn');
        continue;
    }
    foreach ($regencies as $r) {
        if (!empty($r['id']) && !empty($r['name'])) {
            $type = (stripos($r['name'], 'KOTA') !== false) ? 'Kota' : 'Kabupaten';
            // Bersihkan prefix KABUPATEN / KOTA dari nama
            $name = ucwords(strtolower(preg_replace('/^(KABUPATEN|KOTA)\s+/i', '', $r['name'])));
            $name = trim($r['name']); // Tetap gunakan nama asli dari API
            $stmtR->execute([$r['id'], $p['id'], $name, $type]);
            $totalR++;
        }
    }
    out("  ✓ {$p['name']}: " . count($regencies) . " kab/kota", 'ok');
    usleep(80000); // Jeda 80ms agar tidak flood
}
out("  Total: {$totalR} kab/kota disimpan.", 'ok');

// ── STEP 3: KECAMATAN ──
out('► Mengambil data Kecamatan (ini akan memakan beberapa menit)...');
$allRegencies = $pdo->query("SELECT id, name FROM regencies ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);
$stmtD = $pdo->prepare("INSERT INTO districts (id, regency_id, name) VALUES (?,?,?) ON DUPLICATE KEY UPDATE name=VALUES(name)");
$totalD = 0;
foreach ($allRegencies as $r) {
    $districts = fetchJson("{$baseUrl}/districts/{$r['id']}.json");
    if (!$districts) {
        out("  ⚠ Gagal: {$r['name']} ({$r['id']})", 'warn');
        continue;
    }
    foreach ($districts as $d) {
        if (!empty($d['id']) && !empty($d['name'])) {
            $stmtD->execute([$d['id'], $r['id'], $d['name']]);
            $totalD++;
        }
    }
    usleep(50000); // Jeda 50ms
}
out("  Total: {$totalD} kecamatan disimpan.", 'ok');

// ── STEP 4: KELURAHAN/DESA ──
out('► Mengambil data Kelurahan/Desa (ini adalah bagian terlama ≈ 5-8 menit)...');
$allDistricts = $pdo->query("SELECT id, name FROM districts ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);
$stmtV = $pdo->prepare("INSERT INTO villages (id, district_id, name, postal_code) VALUES (?,?,?,NULL) ON DUPLICATE KEY UPDATE name=VALUES(name)");
$totalV = 0;
$batchCount = 0;
foreach ($allDistricts as $d) {
    $villages = fetchJson("{$baseUrl}/villages/{$d['id']}.json");
    if (!$villages) {
        continue; // Lanjutkan saja jika satu gagal
    }
    foreach ($villages as $v) {
        if (!empty($v['id']) && !empty($v['name'])) {
            $stmtV->execute([$v['id'], $d['id'], $v['name']]);
            $totalV++;
        }
    }
    $batchCount++;
    if ($batchCount % 100 === 0) {
        out("  ...{$totalV} desa/kelurahan tersimpan (kecamatan ke-{$batchCount})...", 'info');
        ob_flush(); flush();
    }
    usleep(30000); // Jeda 30ms
}
out("  Total: {$totalV} kelurahan/desa disimpan.", 'ok');

$pdo->exec("SET foreign_key_checks = 1");

// ── Ringkasan ──
out('');
out('════════════════════════════════════════', 'ok');
out("✅ SELESAI! Ringkasan:", 'ok');
out("   • Provinsi       : {$totalP}", 'ok');
out("   • Kabupaten/Kota : {$totalR}", 'ok');
out("   • Kecamatan      : {$totalD}", 'ok');
out("   • Kelurahan/Desa : {$totalV}", 'ok');
out('════════════════════════════════════════', 'ok');
?>
</div>
<div class="done-box">
  <strong>✅ Import selesai!</strong><br>
  Data wilayah Indonesia lengkap sudah tersimpan di database lokal.<br>
  Dropdown alamat toko Anda sekarang akan menampilkan seluruh wilayah Indonesia.<br><br>
  <strong>⚠️ Hapus file ini setelah selesai:</strong>
  <code>C:\xamppp2\htdocs\lapakin\import-wilayah.php</code>
</div>
<p><a href="<?= defined('BASE_URL') ? BASE_URL : '/' ?>" style="color:#059669; font-weight:700;">← Kembali ke Lapakin</a></p>
</body>
</html>

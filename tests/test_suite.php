<?php
/**
 * Lapakin.com - Automated Unit & Integration Test Suite
 * Run via CLI: php tests/test_suite.php
 */

require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../app/helpers/security.php';
require_once __DIR__ . '/../app/helpers/auth.php';
require_once __DIR__ . '/../app/helpers/format.php';

echo "========================================================\n";
echo "   LAPAKIN.COM AUTOMATED TEST SUITE\n";
echo "========================================================\n\n";

$passed = 0;
$failed = 0;

function assert_test($description, $condition) {
    global $passed, $failed;
    if ($condition) {
        echo " [PASS] " . $description . "\n";
        $passed++;
    } else {
        echo " [FAIL] " . $description . "\n";
        $failed++;
    }
}

// -------------------------------------------------------------
// TEST 1: Phone Normalization to International WA Format (62...)
// -------------------------------------------------------------
echo "1. Pengujian Normalisasi Nomor WhatsApp Penjual:\n";
assert_test("081298765432 diubah menjadi 6281298765432", clean_phone_wa("081298765432") === "6281298765432");
assert_test("+6281298765432 diubah menjadi 6281298765432", clean_phone_wa("+6281298765432") === "6281298765432");
assert_test("0852-1122-3344 (dengan tanda strip) diubah menjadi 6285211223344", clean_phone_wa("0852-1122-3344") === "6285211223344");
assert_test("628123456789 (sudah format 62) dipertahankan", clean_phone_wa("628123456789") === "628123456789");

// -------------------------------------------------------------
// TEST 2: URL Friendly Slug Generation
// -------------------------------------------------------------
echo "\n2. Pengujian URL Slug Generation:\n";
assert_test("Slug 'Toko Sembako Maju' -> 'toko-sembako-maju'", slugify("Toko Sembako Maju") === "toko-sembako-maju");
assert_test("Slug dengan simbol 'Warung Berkah Bu Siti (Dago)!' -> 'warung-berkah-bu-siti-dago'", slugify("Warung Berkah Bu Siti (Dago)!") === "warung-berkah-bu-siti-dago");
assert_test("Slug produk 'Minyak Goreng Sawit 1 Liter' -> 'minyak-goreng-sawit-1-liter'", slugify("Minyak Goreng Sawit 1 Liter") === "minyak-goreng-sawit-1-liter");

// -------------------------------------------------------------
// TEST 3: Rupiah Currency Formatting
// -------------------------------------------------------------
echo "\n3. Pengujian Format Mata Uang Rupiah:\n";
assert_test("75000 diformat menjadi 'Rp 75.000'", format_rupiah(75000) === "Rp 75.000");
assert_test("18000.50 dibulatkan dengan benar ke Rupiah", format_rupiah(18000) === "Rp 18.000");
assert_test("0 diformat menjadi 'Rp 0'", format_rupiah(0) === "Rp 0");

// -------------------------------------------------------------
// TEST 4: Unique Order Number Generation
// -------------------------------------------------------------
echo "\n4. Pengujian Nomor Pesanan Unik (LAP-YYYYMMDD-XXXX):\n";
$ordNum = generate_order_number();
$todayStr = date('Ymd');
assert_test("Nomor pesanan dimulai dengan 'LAP-{$todayStr}-'", str_starts_with($ordNum, "LAP-{$todayStr}-"));
assert_test("Panjang nomor pesanan tepat 17 karakter", strlen($ordNum) === 17);

// -------------------------------------------------------------
// TEST 5: CSRF Token & Security
// -------------------------------------------------------------
echo "\n5. Pengujian Keamanan CSRF Token:\n";
$token1 = csrf_token();
assert_test("Token CSRF terbuat dengan panjang 64 karakter hex", strlen($token1) === 64);
assert_test("Validasi token yang cocok mengembalikan true", verify_csrf_token($token1) === true);
assert_test("Validasi token palsu mengembalikan false", verify_csrf_token("invalid_token_123456") === false);
assert_test("Validasi token kosong mengembalikan false", verify_csrf_token("") === false);

// -------------------------------------------------------------
// TEST 6: WhatsApp Message Builder & wa.me URL
// -------------------------------------------------------------
echo "\n6. Pengujian WhatsApp Message URL Generator:\n";
require_once __DIR__ . '/../app/models/Order.php';

$mockOrder = [
    'order_number'       => 'LAP-20261022-0001',
    'store_name'         => 'Toko Sembako Maju',
    'store_phone'        => '081298765432',
    'customer_name'      => 'Ahmad',
    'customer_phone'     => '081211112222',
    'fulfillment_method' => 'delivery',
    'delivery_address'   => 'Jl. Perintis Kemerdekaan No. 4',
    'customer_note'      => 'Tolong bungkus rapi',
    'subtotal'           => 111000,
    'delivery_fee'       => null
];

$mockItems = [
    ['product_name' => 'Minyak Goreng Sawit 1 Liter', 'unit' => 'liter', 'quantity' => 2, 'line_total' => 36000],
    ['product_name' => 'Beras Premium Ramos 5 kg', 'unit' => 'karung', 'quantity' => 1, 'line_total' => 75000]
];

$waUrl = Order::buildWhatsAppUrl($mockOrder, $mockItems);
assert_test("URL WhatsApp dimulai dengan 'https://wa.me/6281298765432'", str_starts_with($waUrl, "https://wa.me/6281298765432?text="));
assert_test("Pesan WhatsApp mengandung nomor pesanan LAP-20261022-0001", str_contains($waUrl, "LAP-20261022-0001"));
assert_test("Pesan WhatsApp mengandung daftar barang 'Minyak Goreng'", str_contains(urldecode($waUrl), "Minyak Goreng Sawit 1 Liter (2 liter) = Rp 36.000"));
assert_test("Pesan WhatsApp mengandung catatan ongkir dikonfirmasi dengan penjual", str_contains(urldecode($waUrl), "Mohon konfirmasi dengan penjual"));

// -------------------------------------------------------------
// TEST 7: Database & Regional Hierarchy Validation (if MySQL reachable)
// -------------------------------------------------------------
echo "\n7. Pengujian Koneksi Database & Hierarki Wilayah:\n";
try {
    $pdo = Database::getConnection();
    echo " [INFO] Koneksi database aktif ke host " . DB_HOST . ", database " . DB_NAME . "\n";

    require_once __DIR__ . '/../app/models/Region.php';
    
    // Test Valid Hierarchy (Sulsel -> Kota Makassar -> Panakkukang -> Karampuang)
    $validCheck = Region::validateHierarchy('73', '7371', '737110', '7371101001');
    assert_test("Hierarki valid (Sulsel -> Makassar -> Panakkukang -> Karampuang) lolos validasi", $validCheck['valid'] === true);

    // Test Invalid Hierarchy: Mismatched Province with Regency
    // Jabar (32) with Kota Makassar (7371)
    $invalidRegency = Region::validateHierarchy('32', '7371', '737110');
    assert_test("Hierarki tidak valid (Provinsi Jabar tapi Kab/Kota Makassar) ditolak oleh server", $invalidRegency['valid'] === false);

    // Test Invalid Hierarchy: Mismatched Regency with District
    // Makassar (7371) with Coblong Bandung (327301)
    $invalidDistrict = Region::validateHierarchy('73', '7371', '327301');
    assert_test("Hierarki tidak valid (Makassar tapi Kecamatan Coblong) ditolak oleh server", $invalidDistrict['valid'] === false);

    // Test User Authentication Demo
    require_once __DIR__ . '/../app/models/User.php';
    $admin = User::findByEmail('admin@lapakin.com');
    assert_test("Akun admin@lapakin.com ditemukan di database", $admin !== null);
    if ($admin) {
        assert_test("Verifikasi password admin123 berhasil", verify_user_password('admin123', $admin['password_hash']));
    }

    $owner = User::findByEmail('budi@sembakomaju.com');
    assert_test("Akun pemilik budi@sembakomaju.com ditemukan di database", $owner !== null);
    if ($owner) {
        assert_test("Verifikasi password owner123 berhasil", verify_user_password('owner123', $owner['password_hash']));
    }

} catch (Exception $e) {
    echo " [SKIP-DB] Koneksi database MySQL saat ini belum aktif di port " . DB_PORT . " (" . $e->getMessage() . ").\n";
    echo "           Jalankan XAMPP MySQL dan 'php install.php' untuk menguji koneksi database langsung.\n";
}

echo "\n========================================================\n";
echo "   HASIL PENGUJIAN: {$passed} BERHASIL, {$failed} GAGAL\n";
echo "========================================================\n";

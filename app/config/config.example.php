<?php
/**
 * Lapakin.com - Example Production Configuration Template
 *
 * Salin pengaturan ini ke app/config/config.php saat melakukan deployment
 * ke shared hosting (cPanel / DirectAdmin) atau VPS produksi.
 */

date_default_timezone_set('Asia/Jakarta');

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_only_cookies', 1);
    session_start();
}

define('ROOT_PATH', realpath(__DIR__ . '/../../'));
define('APP_PATH', ROOT_PATH . DIRECTORY_SEPARATOR . 'app');
define('PUBLIC_PATH', ROOT_PATH . DIRECTORY_SEPARATOR . 'public');
define('UPLOADS_PATH', PUBLIC_PATH . DIRECTORY_SEPARATOR . 'uploads');

// Sesuaikan kredensial database produksi Anda
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_PORT', getenv('DB_PORT') ?: '3306');
define('DB_NAME', getenv('DB_NAME') ?: 'nama_database_anda');
define('DB_USER', getenv('DB_USER') ?: 'nama_user_database');
define('DB_PASS', getenv('DB_PASS') !== false ? getenv('DB_PASS') : 'password_database_anda');

define('APP_NAME', 'Lapakin.com');
define('APP_TAGLINE', 'Temukan Tokonya, Pilih Barangnya, Pesan via WhatsApp.');
define('APP_ENV', getenv('APP_ENV') ?: 'production'); // Ubah ke 'development' hanya saat debugging

if (APP_ENV === 'development') {
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', 0);
    ini_set('display_startup_errors', 0);
    error_reporting(0);
}

// Opsional: tetapkan domain produksi secara eksplisit jika diperlukan
// define('CUSTOM_BASE_URL', 'https://domain-umkm-anda.com');

function get_base_url() {
    if (defined('CUSTOM_BASE_URL') && CUSTOM_BASE_URL) {
        return rtrim(CUSTOM_BASE_URL, '/');
    }

    $isHttps = (
        (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ||
        (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') ||
        (!empty($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443)
    );
    $protocol = $isHttps ? 'https://' : 'http://';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';

    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
    $requestUri = $_SERVER['REQUEST_URI'] ?? '';

    if (str_ends_with($scriptDir, '/public') && !str_contains($requestUri, '/public')) {
        $baseDir = substr($scriptDir, 0, -7);
    } else {
        $baseDir = $scriptDir;
    }

    $baseDir = rtrim($baseDir, '/');
    return $protocol . $host . $baseDir;
}

define('BASE_URL', get_base_url());

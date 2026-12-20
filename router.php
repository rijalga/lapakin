<?php
/**
 * Lapakin.com - Built-in PHP CLI Web Server Router
 * Usage: php -S localhost:8000 router.php
 */

$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

// Serve existing static files in public directory directly
$publicFile = __DIR__ . '/public' . $uri;
if ($uri !== '/' && file_exists($publicFile) && !is_dir($publicFile)) {
    return false; // let built-in server serve static file (css, js, images, svg, uploads)
}

// Pass path as route parameter to public/index.php
$_GET['route'] = ltrim($uri, '/');
require_once __DIR__ . '/public/index.php';

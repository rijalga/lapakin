<?php
/**
 * Lapakin.com - Security Helpers
 */

/**
 * Escape HTML output to prevent Cross-Site Scripting (XSS)
 */
function e(?string $string): string {
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Generate URL-friendly slug from string
 */
function slugify(string $text): string {
    // Replace non letter or digits by -
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    // Transliterate
    if (function_exists('iconv')) {
        $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    }
    // Remove unwanted characters
    $text = preg_replace('~[^-\w]+~', '', $text);
    // Trim
    $text = trim($text, '-');
    // Remove duplicate -
    $text = preg_replace('~-+~', '-', $text);
    // Lowercase
    $text = strtolower($text);

    return empty($text) ? 'n-a' : $text;
}

/**
 * Generate unique order number in format LAP-YYYYMMDD-XXXX
 */
function generate_order_number(): string {
    $datePart = date('Ymd');
    $randPart = strtoupper(substr(bin2hex(random_bytes(3)), 0, 4));
    return 'LAP-' . $datePart . '-' . $randPart;
}

/**
 * Normalize Indonesian phone numbers to International format 62...
 * e.g. 081298765432 -> 6281298765432
 */
function clean_phone_wa(string $phone): string {
    // Remove all non-numeric characters
    $clean = preg_replace('/[^0-9]/', '', $phone);

    // If starts with '08', replace '0' with '62'
    if (str_starts_with($clean, '0')) {
        $clean = '62' . substr($clean, 1);
    } elseif (str_starts_with($clean, '8')) {
        $clean = '62' . $clean;
    }

    return $clean;
}

/**
 * Validate and handle uploaded image file
 * Checks MIME type, file size, generates secure random file name
 *
 * @param array $file $_FILES['input_name']
 * @param string $destinationDir Absolute directory path
 * @param int $maxSizeBytes Max file size (default 3MB)
 * @return array ['success' => bool, 'filename' => string|null, 'error' => string|null]
 */
function validate_and_upload_image(array $file, string $destinationDir, int $maxSizeBytes = 3145728): array {
    if (!isset($file['error']) || is_array($file['error'])) {
        return ['success' => false, 'filename' => null, 'error' => 'Parameter upload tidak valid.'];
    }

    switch ($file['error']) {
        case UPLOAD_ERR_OK:
            break;
        case UPLOAD_ERR_NO_FILE:
            return ['success' => false, 'filename' => null, 'error' => 'Tidak ada file yang diunggah.'];
        case UPLOAD_ERR_INI_SIZE:
        case UPLOAD_ERR_FORM_SIZE:
            return ['success' => false, 'filename' => null, 'error' => 'Ukuran file melebihi batas yang diizinkan.'];
        default:
            return ['success' => false, 'filename' => null, 'error' => 'Terjadi kesalahan saat mengunggah file.'];
    }

    if ($file['size'] > $maxSizeBytes) {
        $maxMB = round($maxSizeBytes / (1024 * 1024));
        return ['success' => false, 'filename' => null, 'error' => "Ukuran file maksimal {$maxMB}MB."];
    }

    // Verify MIME type using finfo or getimagesize
    $allowedMimes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp'
    ];

    $mime = null;
    if (function_exists('finfo_open')) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
    } elseif (function_exists('mime_content_type')) {
        $mime = mime_content_type($file['tmp_name']);
    } else {
        $imgInfo = @getimagesize($file['tmp_name']);
        $mime = $imgInfo['mime'] ?? null;
    }

    if (!isset($allowedMimes[$mime])) {
        return ['success' => false, 'filename' => null, 'error' => 'Format file tidak didukung. Harap unggah gambar JPG, PNG, atau WebP.'];
    }

    $extension = $allowedMimes[$mime];
    $randomName = bin2hex(random_bytes(16)) . '.' . $extension;

    // Ensure destination directory exists
    if (!is_dir($destinationDir)) {
        mkdir($destinationDir, 0755, true);
    }

    $targetFilePath = rtrim($destinationDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $randomName;

    if (!move_uploaded_file($file['tmp_name'], $targetFilePath)) {
        return ['success' => false, 'filename' => null, 'error' => 'Gagal menyimpan file ke server.'];
    }

    return ['success' => true, 'filename' => $randomName, 'error' => null];
}

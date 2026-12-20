<?php
/**
 * Lapakin.com - View & Flash Notification Helpers
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/security.php';

/**
 * Set flash message
 */
function set_flash(string $type, string $message): void {
    if (!isset($_SESSION['flashes'])) {
        $_SESSION['flashes'] = [];
    }
    $_SESSION['flashes'][] = [
        'type'    => $type, // 'success', 'danger', 'warning', 'info'
        'message' => $message
    ];
}

/**
 * Get and clear all flash messages
 */
function get_flashes(): array {
    $flashes = $_SESSION['flashes'] ?? [];
    unset($_SESSION['flashes']);
    return $flashes;
}

/**
 * Render flash messages HTML alert box
 */
function render_flashes(): string {
    $flashes = get_flashes();
    if (empty($flashes)) {
        return '';
    }

    $html = '<div class="flash-messages-container">';
    foreach ($flashes as $flash) {
        $type = e($flash['type']);
        $msg = e($flash['message']);
        $html .= "<div class=\"alert alert-{$type} alert-dismissible\">";
        $html .= "<span>{$msg}</span>";
        $html .= "<button type=\"button\" class=\"alert-close\" onclick=\"this.parentElement.remove();\">&times;</button>";
        $html .= "</div>";
    }
    $html .= '</div>';

    return $html;
}

/**
 * Helper to generate an absolute URL
 */
function url(string $path = ''): string {
    $cleanPath = ltrim($path, '/');
    return BASE_URL . ($cleanPath ? '/' . $cleanPath : '');
}

/**
 * Helper to generate asset URL
 */
function asset(string $path): string {
    return url('assets/' . ltrim($path, '/'));
}

/**
 * Helper to generate uploads URL
 */
function upload_url(?string $filename, string $default = 'default-placeholder.svg'): string {
    if (!empty($filename) && file_exists(UPLOADS_PATH . DIRECTORY_SEPARATOR . $filename)) {
        return url('uploads/' . $filename);
    }
    return asset('images/' . $default);
}

/**
 * Redirect to a path
 */
function redirect(string $path): void {
    header('Location: ' . url($path));
    exit;
}

/**
 * Render a view file inside a layout
 *
 * @param string $viewPath Relative to app/views/ (e.g. 'home/index')
 * @param array $data Variables to extract into the view
 * @param string|null $layout Layout name in app/views/layouts/ (e.g. 'main', 'owner', 'admin', or null)
 */
function view(string $viewPath, array $data = [], ?string $layout = 'main'): void {
    extract($data);

    $viewFile = APP_PATH . '/views/' . $viewPath . '.php';
    if (!file_exists($viewFile)) {
        die("View file not found: " . htmlspecialchars($viewFile));
    }

    if ($layout === null) {
        require $viewFile;
        return;
    }

    $headerFile = APP_PATH . '/views/layouts/' . $layout . '_header.php';
    $footerFile = APP_PATH . '/views/layouts/' . $layout . '_footer.php';

    if (file_exists($headerFile)) {
        require $headerFile;
    }

    require $viewFile;

    if (file_exists($footerFile)) {
        require $footerFile;
    }
}

<?php

/**
 * Application Configuration
 *
 * This file defines global constants for database credentials and app settings.
 * It must NOT be placed inside public/ — it should never be directly accessible via the browser.
 */

// Development mode - show errors on screen
define('DEV_MODE', true);
if (DEV_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
    ini_set('log_errors', '1');
    $logDir = __DIR__ . '/../storage/logs';
    if (!is_dir($logDir)) {
        @mkdir($logDir, 0755, true);
    }
    ini_set('error_log', $logDir . '/php-error.log');
}

// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'endterm_pos');
define('DB_USER', 'root');
define('DB_PASS', '');

// Application configuration
// APP_URL backward-compat alias — derived from BASE_URL set in public/index.php.
// Guard prevents "constant already defined" errors when tests define BASE_URL directly.
if (!defined('APP_URL')) {
    define('APP_URL', defined('BASE_URL') ? BASE_URL : '');
}
define('APP_NAME', 'Camille Motor Parts Trading');

// ============================================================================
// Helper Functions for Asset & URL Generation
// ============================================================================

/**
 * Generate a full asset URL (css, js, images, etc.)
 * Usage: asset('css/app.css') → http://localhost/ENDTERM-PROJECT-SAD/public/css/app.css
 */
function asset(string $path): string
{
    if (!defined('BASE_URL')) {
        return '/' . ltrim($path, '/');
    }
    return BASE_URL . '/' . ltrim($path, '/');
}

/**
 * Generate a full application URL (routes)
 * Usage: url('/login') → http://localhost/ENDTERM-PROJECT-SAD/public/login
 *        url('login') → http://localhost/ENDTERM-PROJECT-SAD/public/login
 */
function url(string $path): string
{
    if (!defined('BASE_URL')) {
        return '/' . ltrim($path, '/');
    }
    // Ensure path starts with / for proper concatenation
    $path = '/' . ltrim($path, '/');
    return BASE_URL . $path;
}

/**
 * Load a partial view file
 * Usage: partial('header', ['title' => 'My Title'])
 *        partial('page-header', ['title' => 'Page', 'description' => 'Desc'])
 * 
 * Note: icons.php is automatically loaded if not already loaded (needed by header and other partials)
 */
function partial(string $name, array $data = []): void
{
    // Extract data into local scope
    extract($data);
    
    // Load icons helper if not already loaded
    if (!function_exists('icon')) {
        $iconPath = __DIR__ . '/../app/Views/partials/icons.php';
        require $iconPath;
    }
    
    // Construct path to partial (always in app/Views/partials/)
    $partial_path = __DIR__ . '/../app/Views/partials/' . $name . '.php';
    
    if (!file_exists($partial_path)) {
        throw new RuntimeException("Partial not found: $name at $partial_path");
    }
    
    require $partial_path;
}

/**
 * Include a partial view file and return as string
 * Usage: $html = partial_include('component', ['data' => $value])
 * 
 * Note: icons.php is automatically loaded if not already loaded
 */
function partial_include(string $name, array $data = []): string
{
    extract($data);
    
    // Load icons helper if not already loaded
    if (!function_exists('icon')) {
        $iconPath = __DIR__ . '/../app/Views/partials/icons.php';
        require $iconPath;
    }
    
    $partial_path = __DIR__ . '/../app/Views/partials/' . $name . '.php';
    
    if (!file_exists($partial_path)) {
        throw new RuntimeException("Partial not found: $name at $partial_path");
    }
    
    ob_start();
    require $partial_path;
    return ob_get_clean();
}
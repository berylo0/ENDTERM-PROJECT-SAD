<?php

/**
 * Application Configuration
 *
 * This file defines global constants for database credentials and app settings.
 * It must NOT be placed inside public/ — it should never be directly accessible via the browser.
 */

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
define('APP_NAME', 'POS System');

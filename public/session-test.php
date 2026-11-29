<?php
/**
 * Test session and redirect behavior
 */

session_start();

echo "=== SESSION TEST ===\n\n";
echo "BASE_URL definition check:\n";

// Mimic public/index.php BASE_URL calculation
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host   = $_SERVER['HTTP_HOST'] ?? 'localhost';
$dir    = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? '/'), '/\\');
$base_url_calculated = $scheme . '://' . $host . $dir;

echo "  SCRIPT_NAME: " . ($_SERVER['SCRIPT_NAME'] ?? 'NOT SET') . "\n";
echo "  dirname(SCRIPT_NAME): " . dirname($_SERVER['SCRIPT_NAME'] ?? '/') . "\n";
echo "  rtrim(dirname...): " . $dir . "\n";
echo "  Calculated BASE_URL: $base_url_calculated\n";
echo "  Expected: http://localhost/ENDTERM-PROJECT-SAD/public\n\n";

echo "Session state:\n";
echo "  SESSION['user_id']: " . ($_SESSION['user_id'] ?? 'NOT SET') . "\n";
echo "  empty(\$_SESSION['user_id']): " . (empty($_SESSION['user_id']) ? 'TRUE' : 'FALSE') . "\n\n";

echo "Redirect logic test:\n";
$test_path = '/dashboard';
$test_redirect = $base_url_calculated . $test_path;
echo "  redirect('$test_path') would create Location header:\n";
echo "  Location: $test_redirect\n\n";

if (empty($_SESSION['user_id'])) {
    echo "→ User is NOT logged in\n";
    echo "→ requireRole() would redirect to /login\n";
    echo "→ Location would be: " . $base_url_calculated . "/login\n";
} else {
    echo "→ User IS logged in\n";
    echo "→ Dashboard would load\n";
}

echo "\nTest: Trigger a mock redirect to /dashboard\n";
echo "  Current URL: " . ($_SERVER['REQUEST_SCHEME'] ?? 'http') . "://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'] . "\n";
echo "  Would redirect to: " . $base_url_calculated . "/dashboard\n";

?>

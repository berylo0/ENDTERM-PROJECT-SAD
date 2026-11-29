<?php
// This file will be rewritten to by .htaccess as index.php
// So this gives us direct insight into what Apache is sending

echo "=== Apache Request Debug ===\n";
echo "REQUEST_URI: " . ($_SERVER['REQUEST_URI'] ?? 'NOT SET') . "\n";
echo "SCRIPT_NAME: " . ($_SERVER['SCRIPT_NAME'] ?? 'NOT SET') . "\n";
echo "PHP_SELF: " . ($_SERVER['PHP_SELF'] ?? 'NOT SET') . "\n";
echo "SERVER_NAME: " . ($_SERVER['SERVER_NAME'] ?? 'NOT SET') . "\n";
echo "REQUEST_FILENAME: " . ($_SERVER['REQUEST_FILENAME'] ?? 'NOT SET') . "\n";
echo "\nPath analysis:\n";
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
echo "Parsed path: $path\n";
$path = trim($path, '/');
echo "Trimmed path: $path\n";

$scriptDir = dirname($_SERVER['SCRIPT_NAME'] ?? '');
echo "dirname(SCRIPT_NAME): $scriptDir\n";
?>

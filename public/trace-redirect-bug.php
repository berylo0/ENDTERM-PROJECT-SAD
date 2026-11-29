<?php
/**
 * Trace the redirect bug - shows what redirect() would do
 */

session_start();

// Simulate the redirect guard logic
$_SERVER['REQUEST_URI'] = '/ENDTERM-PROJECT-SAD/public/dashboard';
$_SERVER['SCRIPT_NAME'] = '/ENDTERM-PROJECT-SAD/public/index.php';

$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$scriptDir = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/\\');

echo "Debug Info:\n";
echo "REQUEST_URI: " . $_SERVER['REQUEST_URI'] . "\n";
echo "SCRIPT_NAME: " . $_SERVER['SCRIPT_NAME'] . "\n";
echo "dirname(SCRIPT_NAME): " . dirname($_SERVER['SCRIPT_NAME']) . "\n";
echo "scriptDir (rtrim): $scriptDir\n";
echo "currentPath (parse_url): $currentPath\n";

// Strip script directory prefix for comparison
if ($scriptDir !== '' && str_starts_with($currentPath, $scriptDir)) {
    echo "Stripping scriptDir from currentPath\n";
    $currentPath = ltrim(substr($currentPath, strlen($scriptDir)), '/');
}
echo "currentPath (after strip): $currentPath\n";

$currentPath = '/' . trim($currentPath, '/');
$redirectPath = '/' . trim('/dashboard', '/');

echo "currentPath (normalized): $currentPath\n";
echo "redirectPath (normalized): $redirectPath\n";
echo "Match? " . ($currentPath === $redirectPath ? 'YES' : 'NO') . "\n";

?>

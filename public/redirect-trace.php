<?php
/**
 * Redirect chain diagnostic - tracks Location headers without following them.
 * Run manually: curl -I "http://localhost/ENDTERM-PROJECT-SAD/public/redirect-trace.php?url=/dashboard"
 */

// Don't start session yet - we want to see what routes do
$_GET['test_url'] = $_GET['url'] ?? '/dashboard';

// Simulate the redirect behavior without actually redirecting
error_reporting(E_ALL);
ini_set('display_errors', '0');

// Log redirects to output
define('TRACE_MODE', true);
$redirects = [];

// Capture what the router/controller would do
function trace_redirect($path, $reason = '') {
    global $redirects;
    $redirects[] = [
        'to' => $path,
        'reason' => $reason,
        'session_user_id' => $_SESSION['user_id'] ?? null,
        'session_role' => $_SESSION['role'] ?? null,
    ];
}

// Test various paths
header('Content-Type: application/json');

$test_paths = [
    '/' => 'Landing (index)',
    '/login' => 'Login page',
    '/dashboard' => 'Dashboard',
    '/logout' => 'Logout',
];

$results = [];

foreach ($test_paths as $path => $desc) {
    // Simulate session state for each test
    if ($path === '/dashboard') {
        $_SESSION = []; // No session for dashboard
    } elseif ($path === '/login') {
        $_SESSION = []; // No session for login
    } else {
        $_SESSION = [];
    }
    
    $result = "Testing: $path ($desc)\n";
    $result .= "Session user_id: " . (isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 'NOT SET') . "\n";
    
    // Simulate router dispatch
    if ($path === '/' || $path === '/dashboard') {
        // These should trigger requireRole check
        $result .= "requireRole() will check: empty(\$_SESSION['user_id']) = " . (empty($_SESSION['user_id']) ? 'TRUE (redirect to /login)' : 'FALSE') . "\n";
    } elseif ($path === '/login') {
        $result .= "AuthController::login() GET will check: empty(\$_SESSION['user_id']) = " . (empty($_SESSION['user_id']) ? 'TRUE (show form)' : 'FALSE (redirect to /dashboard)') . "\n";
    }
    
    $results[$path] = $result;
}

echo json_encode($results, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
?>

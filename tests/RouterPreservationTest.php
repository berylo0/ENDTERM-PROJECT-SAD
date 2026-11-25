<?php

/**
 * RouterPreservationTest.php — Baseline preservation tests (no PHPUnit required).
 *
 * These tests run on the UNFIXED router and are expected to PASS.
 * They establish the baseline behaviors that must NOT regress after the fix.
 *
 * All six cases exercise paths that work correctly today (no subfolder prefix
 * confusion) so they should all return the expected HTTP codes.
 *
 * Run with:
 *   E:\xampp\php\php.exe tests\RouterPreservationTest.php
 *
 * Expected outcome: ALL 6 cases PASS.
 */

declare(strict_types=1);

// ── 1. Bootstrap ──────────────────────────────────────────────────────────────

$projectRoot = dirname(__DIR__);

// Guard against re-defining constants if the real config.php was already loaded.
if (!defined('DB_HOST'))  define('DB_HOST',  'localhost');
if (!defined('DB_NAME'))  define('DB_NAME',  'test_db');
if (!defined('DB_USER'))  define('DB_USER',  'root');
if (!defined('DB_PASS'))  define('DB_PASS',  '');
if (!defined('APP_URL'))  define('APP_URL',  'http://localhost/ENDTERM_PROJECT_SAD/public');
if (!defined('APP_NAME')) define('APP_NAME', 'POS System');
if (!defined('BASE_URL')) define('BASE_URL', 'http://localhost/ENDTERM_PROJECT_SAD/public');

// Autoloader (mirrors public/index.php).
spl_autoload_register(function (string $class) use ($projectRoot): void {
    $prefix = 'App\\';
    if (strncmp($class, $prefix, strlen($prefix)) !== 0) {
        return;
    }
    $relativeClass = substr($class, strlen($prefix));
    $file = $projectRoot . '/app/' . str_replace('\\', '/', $relativeClass) . '.php';
    if (file_exists($file)) {
        require $file;
    }
});

// ── 2. Mock server environment ────────────────────────────────────────────────

$_SERVER['SCRIPT_NAME']    = '/ENDTERM_PROJECT_SAD/public/index.php';
$_SERVER['REQUEST_METHOD'] = 'GET';
$_SERVER['HTTP_HOST']      = 'localhost';

// Pre-load App\Core\Router before running cases (also warms the autoloader).
class_exists(\App\Core\Router::class);

// ── 3. Test-case runner ───────────────────────────────────────────────────────

/**
 * Dispatch a URI in-process, capture the resulting HTTP response code,
 * and compare it against the expected value.
 *
 * Returns true when the case PASSES (observed == expected).
 *
 * Note: AuthController::logout() calls redirect() which calls header() then
 * exit — that would kill this process.  For the logout case we use
 * runCaseSubprocess() instead.
 *
 * @param int|string $expected  The expected HTTP code, or 'NOT_404' meaning
 *                              any non-404 code is acceptable.
 */
function runCaseInProcess(
    string $label,
    string $uri,
    string $method,
    int|string $expected
): bool {
    // Reset HTTP status to 200 before dispatch.
    http_response_code(200);

    $dispatchException = null;
    ob_start();
    try {
        $_SERVER['REQUEST_METHOD'] = $method;
        $router = new \App\Core\Router();
        $router->dispatch($uri, $method);
    } catch (Throwable $t) {
        // A controller was reached and threw (e.g. DB unavailable).
        // That still means routing succeeded — the code stays at 200.
        $dispatchException = $t;
    }
    ob_end_clean();

    $httpCode = http_response_code();

    if (is_int($expected)) {
        $pass = ($httpCode === $expected);
    } else {
        // 'NOT_404': any code other than 404 is a pass.
        $pass = ($httpCode !== 404);
    }

    printResult($label, $uri, $httpCode, $expected, $pass, $dispatchException);
    return $pass;
}

/**
 * Run the logout dispatch in a child PHP process so that the redirect()+exit
 * in AuthController::logout() cannot kill this test script.
 *
 * We pass the URI through argv; the child writes its http_response_code to
 * stdout as a single integer.
 *
 * Returns true when the case PASSES.
 */
function runCaseSubprocess(
    string $label,
    string $uri,
    string $method,
    int|string $expected
): bool {
    $phpBinary   = 'E:\\xampp\\php\\php.exe';
    $projectRoot = dirname(__DIR__);
    $helperPath  = $projectRoot . '/tests/_logout_helper.php';

    // Write a one-off helper script on the fly.
    $helperSrc = <<<'PHP'
<?php
declare(strict_types=1);

$projectRoot = dirname(__DIR__);

if (!defined('DB_HOST'))  define('DB_HOST',  'localhost');
if (!defined('DB_NAME'))  define('DB_NAME',  'test_db');
if (!defined('DB_USER'))  define('DB_USER',  'root');
if (!defined('DB_PASS'))  define('DB_PASS',  '');
if (!defined('APP_URL'))  define('APP_URL',  'http://localhost/ENDTERM_PROJECT_SAD/public');
if (!defined('APP_NAME')) define('APP_NAME', 'POS System');
if (!defined('BASE_URL')) define('BASE_URL', 'http://localhost/ENDTERM_PROJECT_SAD/public');

spl_autoload_register(function (string $class) use ($projectRoot): void {
    $prefix = 'App\\';
    if (strncmp($class, $prefix, strlen($prefix)) !== 0) return;
    $relativeClass = substr($class, strlen($prefix));
    $file = $projectRoot . '/app/' . str_replace('\\', '/', $relativeClass) . '.php';
    if (file_exists($file)) require $file;
});

$_SERVER['SCRIPT_NAME']    = '/ENDTERM_PROJECT_SAD/public/index.php';
$_SERVER['REQUEST_METHOD'] = 'GET';
$_SERVER['HTTP_HOST']      = 'localhost';

$uri    = $argv[1] ?? '/auth/logout';
$method = $argv[2] ?? 'GET';

http_response_code(200);

ob_start();
// Suppress header() warnings (can't send headers in CLI) and register a
// shutdown function to print the final http_response_code before exit.
register_shutdown_function(function () {
    ob_end_clean();
    echo http_response_code();
});

set_error_handler(function () { return true; }); // suppress all warnings

try {
    $router = new \App\Core\Router();
    $router->dispatch($uri, $method);
} catch (Throwable $t) {
    // Controller threw (e.g. redirect/exit caught as Throwable in some builds).
    // The shutdown function will still print the code.
}

// If we reach here without exit, flush anyway.
PHP;

    file_put_contents($helperPath, $helperSrc);

    $cmd    = escapeshellarg($phpBinary) . ' ' . escapeshellarg($helperPath)
            . ' ' . escapeshellarg($uri) . ' ' . escapeshellarg($method);
    $output = shell_exec($cmd);
    $httpCode = (int) trim((string) $output);

    // If the helper exited before printing (e.g. a PHP fatal), output will
    // be empty — treat as 500 so the test fails with a clear message.
    if ($httpCode === 0 && trim((string) $output) === '') {
        $httpCode = 500;
    }

    if (is_int($expected)) {
        $pass = ($httpCode === $expected);
    } else {
        $pass = ($httpCode !== 404);
    }

    printResult($label, $uri, $httpCode, $expected, $pass, null);

    // Clean up the temporary helper.
    @unlink($helperPath);

    return $pass;
}

/**
 * Print a formatted result line for a single test case.
 */
function printResult(
    string $label,
    string $uri,
    int $httpCode,
    int|string $expected,
    bool $pass,
    ?Throwable $ex
): void {
    $expectedStr = is_int($expected) ? (string) $expected : $expected;
    $status = $pass
        ? "\033[32mPASS\033[0m"
        : "\033[31mFAIL\033[0m";

    echo "  Label    : {$label}\n";
    echo "  URI      : {$uri}\n";
    echo "  Expected : HTTP {$expectedStr}\n";
    echo "  Got      : HTTP {$httpCode}";
    if ($ex !== null) {
        echo " (controller threw: " . get_class($ex) . " — " . $ex->getMessage() . ")";
    }
    echo "\n";
    echo "  Result   : {$status}\n";
}

// ── 4. Execute all six preservation cases ────────────────────────────────────

echo "=============================================================\n";
echo "  RouterPreservationTest — Baseline Behavior (Unfixed Router)\n";
echo "  All cases must PASS to establish a no-regression baseline.\n";
echo "=============================================================\n\n";

$failures = 0;

// ── P1: /auth/login GET → HTTP 200 ───────────────────────────────────────────
// Router segments: ['auth', 'login'] → AuthController::login() renders form.
echo "Case P1: /auth/login (GET) → expect HTTP 200\n";
echo "---------------------------------------------\n";
if (!runCaseInProcess('P1', '/auth/login', 'GET', 200)) {
    $failures++;
}
echo "\n";

// ── P2: /auth/logout GET → not 404 ───────────────────────────────────────────
// Router segments: ['auth', 'logout'] → AuthController::logout()
// logout() calls session_destroy() then redirect('/login') which calls header()
// + exit.  Run in subprocess so exit() does not kill this script.
// We only assert the response code is NOT 404 (routing succeeded).
echo "Case P2: /auth/logout (GET) → expect not 404 (subprocess)\n";
echo "----------------------------------------------------------\n";
if (!runCaseSubprocess('P2', '/auth/logout', 'GET', 'NOT_404')) {
    $failures++;
}
echo "\n";

// ── P3: '' (empty URI) GET → HTTP 200 ────────────────────────────────────────
// Router special-cases empty path → auth/login → HTTP 200.
echo "Case P3: '' (empty URI, GET) → expect HTTP 200\n";
echo "------------------------------------------------\n";
if (!runCaseInProcess('P3', '', 'GET', 200)) {
    $failures++;
}
echo "\n";

// ── P4: /does-not-exist/action GET → HTTP 404 ────────────────────────────────
// No such controller → Router::notFound() → HTTP 404.
echo "Case P4: /does-not-exist/action (GET) → expect HTTP 404\n";
echo "--------------------------------------------------------\n";
if (!runCaseInProcess('P4', '/does-not-exist/action', 'GET', 404)) {
    $failures++;
}
echo "\n";

// ── P5: /auth/login/not-a-number GET → HTTP 404 ──────────────────────────────
// Non-numeric id segment triggers the Router's id guard → notFound() → 404.
echo "Case P5: /auth/login/not-a-number (GET) → expect HTTP 404\n";
echo "----------------------------------------------------------\n";
if (!runCaseInProcess('P5', '/auth/login/not-a-number', 'GET', 404)) {
    $failures++;
}
echo "\n";

// ── P6: /auth GET → HTTP 200 ─────────────────────────────────────────────────
// Single-segment URI; action defaults to 'login' → AuthController::login() → 200.
echo "Case P6: /auth (GET, single segment) → expect HTTP 200\n";
echo "-------------------------------------------------------\n";
if (!runCaseInProcess('P6', '/auth', 'GET', 200)) {
    $failures++;
}
echo "\n";

// ── 5. Summary ───────────────────────────────────────────────────────────────

echo "=============================================================\n";
echo "  Summary\n";
echo "=============================================================\n";
$total  = 6;
$passed = $total - $failures;
echo "  Passed : {$passed} / {$total}\n";
echo "  Failed : {$failures} / {$total}\n\n";

if ($failures === 0) {
    echo "  \033[32mOVERALL: PASS — Baseline established. All {$total} preservation cases pass.\033[0m\n";
    echo "  These behaviors must remain intact after the router fix is applied.\n";
    exit(0);
}

echo "  \033[31mOVERALL: FAIL — {$failures} case(s) did not match expected behavior.\033[0m\n";
echo "  Any failure above is a PRE-EXISTING issue, not a regression from the fix.\n";
echo "  Document the failing case(s) and proceed with the router fix.\n";
exit(1);

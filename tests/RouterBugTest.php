<?php

/**
 * RouterBugTest.php — Bug condition exploration test (no PHPUnit required).
 *
 * This script confirms two routing bugs in App\Core\Router::dispatch().
 *
 *   BUG A — Router does NOT strip the XAMPP subfolder prefix from REQUEST_URI.
 *            Visiting /ENDTERM_PROJECT_SAD/public/login causes segment[0] to be
 *            "ENDTERM_PROJECT_SAD" → Router looks for
 *            App\Controllers\EndtermProjectSadController (non-existent) → 404.
 *
 *   BUG B — Even with the prefix stripped, the path "/login" maps segment[0]
 *            to "login" → Router looks for App\Controllers\LoginController
 *            (non-existent) → 404.  It should map to AuthController::login.
 *
 * Expected outcome (unfixed code): BOTH cases return HTTP 404.
 * The script prints "FAIL (bug confirmed)" for each case and exits with code 1.
 *
 * NOTE: notFound() is private in Router so it cannot be overridden in a
 * subclass.  We detect the 404 by:
 *   1. Calling http_response_code(200) before dispatch.
 *   2. Running dispatch() under ob_start() / ob_end_clean() to suppress output.
 *   3. Reading http_response_code() after dispatch() returns.
 * The router always calls http_response_code(404) inside notFound(), so this
 * is a reliable signal regardless of visibility.
 *
 * We also replicate Router's URI-parsing logic in a helper so the test can
 * show WHAT controller name was resolved (the counterexample).
 *
 * DO NOT fix the router; this file proves the bugs exist.
 */

declare(strict_types=1);

// ── 1. Bootstrap ─────────────────────────────────────────────────────────────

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

// ── 2. URI-parsing helper (mirrors Router::dispatch() segment logic) ──────────
//
// Router::studly() and Router::camel() are private; we replicate them here so
// the test can show the exact controller class name the router would resolve
// for a given URI — this is the "counterexample" evidence.

/**
 * Singular overrides taken directly from Router::SINGULARS.
 */
const SINGULARS_MIRROR = [
    'sales'    => 'sale',
    'products' => 'product',
    'receipts' => 'receipt',
    'stocks'   => 'stock',
];

function studlyMirror(string $segment): string
{
    $word = strtolower($segment);
    if (isset(SINGULARS_MIRROR[$word])) {
        $word = SINGULARS_MIRROR[$word];
    } elseif (strlen($word) > 4 && substr($word, -1) === 's' && substr($word, -2) !== 'ss') {
        $word = substr($word, 0, -1);
    }
    return str_replace(' ', '', ucwords(str_replace(['-', '_'], ' ', $word)));
}

function camelMirror(string $segment): string
{
    return lcfirst(studlyMirror($segment));
}

/**
 * Replicate the same URI → {class, action} resolution that Router::dispatch()
 * performs, returning the intermediate values as an array.
 */
function resolveUri(string $uri): array
{
    $path = parse_url($uri, PHP_URL_PATH) ?: $uri;
    $path = trim($path, '/');

    $segments = $path === '' ? [] : explode('/', $path);

    $controllerSeg = $segments[0] ?? '';
    $actionSeg     = $segments[1] ?? '';

    if ($controllerSeg === '' || $controllerSeg === 'index.php' || $controllerSeg === 'index') {
        $controllerSeg = 'auth';
        $actionSeg     = 'login';
    }

    if ($actionSeg === '') {
        $actionSeg = 'login';
    }

    $class  = 'App\\Controllers\\' . studlyMirror($controllerSeg) . 'Controller';
    $action = camelMirror($actionSeg);

    return [
        'rawPath'       => $path,
        'segments'      => $segments,
        'controllerSeg' => $controllerSeg,
        'actionSeg'     => $actionSeg,
        'class'         => $class,
        'action'        => $action,
        'classExists'   => class_exists($class),
    ];
}

// ── 3. Test-case runner ───────────────────────────────────────────────────────

/**
 * Run one routing dispatch and return true when a bug (404) is confirmed.
 *
 * We suppress all output with ob_start() / ob_end_clean() so the Router's
 * HTML (login form or 404 page) does not pollute the test output.
 * http_response_code() persists beyond ob_* calls, giving us a clean signal.
 */
function runCase(string $label, string $uri, string $method): bool
{
    // Reset HTTP status code to 200 before each case.
    http_response_code(200);

    // Show what the router resolves for this URI (the counterexample).
    $resolved = resolveUri($uri);

    echo "  URI             : {$uri}\n";
    echo "  Raw path        : /{$resolved['rawPath']}\n";
    echo "  Segments        : [" . implode(', ', array_map(
        fn($s) => "'{$s}'", $resolved['segments']
    )) . "]\n";
    echo "  Controller seg  : '{$resolved['controllerSeg']}'\n";
    echo "  Resolved class  : {$resolved['class']}\n";
    echo "  Class exists?   : " . ($resolved['classExists'] ? 'YES' : 'NO') . "\n";
    echo "  Resolved action : {$resolved['action']}\n";

    // Dispatch under output buffer so we capture (and discard) any HTML.
    $dispatchException = null;
    ob_start();
    try {
        $router = new \App\Core\Router();
        $router->dispatch($uri, $method);
    } catch (Throwable $t) {
        // If the router ever reaches a real controller it may throw (DB, etc.)
        // — that means routing SUCCEEDED (not a 404).
        $dispatchException = $t;
    }
    ob_end_clean();

    $httpCode = http_response_code();

    // A routing bug is confirmed when the HTTP code is 404.
    // If a controller was reached and threw for another reason (e.g. DB), code
    // stays at 200 — that would mean routing worked (unexpected pass).
    $bugConfirmed = ($httpCode === 404);

    echo "  HTTP code       : {$httpCode}";
    if ($dispatchException !== null && !$bugConfirmed) {
        echo " (controller reached; threw " . get_class($dispatchException) . ")";
    }
    echo "\n";

    if ($bugConfirmed) {
        echo "  Result          : \033[31mFAIL (bug confirmed)\033[0m"
           . " — dispatch() returned 404 for \"{$uri}\"\n";
        echo "  Counterexample  : Router used segment[0]='{$resolved['controllerSeg']}'"
           . " → tried to load '{$resolved['class']}'"
           . " (exists=" . ($resolved['classExists'] ? 'true' : 'false') . ")"
           . " → notFound()\n";
    } else {
        echo "  Result          : \033[32mPASS\033[0m"
           . " — routing reached the controller (bug not present / already fixed)\n";
    }

    return $bugConfirmed;
}

// ── 4. Simulate XAMPP subfolder server environment ────────────────────────────

$_SERVER['SCRIPT_NAME']    = '/ENDTERM_PROJECT_SAD/public/index.php';
$_SERVER['REQUEST_METHOD'] = 'GET';
$_SERVER['HTTP_HOST']      = 'localhost';

// Pre-load App\Core\Router before running cases (also warms the autoloader).
class_exists(\App\Core\Router::class);

// ── 5. Execute test cases ─────────────────────────────────────────────────────

echo "=============================================================\n";
echo "  RouterBugTest — Bug Condition Exploration\n";
echo "  Confirms bugs in App\\Core\\Router::dispatch()\n";
echo "=============================================================\n\n";

$failures = 0;

// ── Case A: Full XAMPP subfolder URI ──────────────────────────────────────────
echo "Case A: Full XAMPP subfolder URI (prefix NOT stripped)\n";
echo "-------------------------------------------------------\n";
$aFailed = runCase('Case A', '/ENDTERM_PROJECT_SAD/public/login', 'GET');
if ($aFailed) {
    $failures++;
}
echo "\n";

// ── Case B: Stripped path "/login" ───────────────────────────────────────────
echo "Case B: Stripped path '/login' (no AuthController mapping)\n";
echo "------------------------------------------------------------\n";
$bFailed = runCase('Case B', '/login', 'GET');
if ($bFailed) {
    $failures++;
}
echo "\n";

// ── 6. Summary ───────────────────────────────────────────────────────────────

echo "=============================================================\n";
echo "  Summary\n";
echo "=============================================================\n";
echo "  Bugs confirmed : {$failures} / 2\n\n";

if ($failures === 2) {
    echo "  BUG A CONFIRMED:\n";
    echo "    REQUEST_URI='/ENDTERM_PROJECT_SAD/public/login'\n";
    echo "    Router strips leading slash then splits on '/'.\n";
    echo "    segment[0] = 'ENDTERM_PROJECT_SAD' (subfolder prefix, not controller).\n";
    echo "    Looked for App\\Controllers\\EndtermProjectSadController → 404.\n\n";

    echo "  BUG B CONFIRMED:\n";
    echo "    REQUEST_URI='/login'\n";
    echo "    segment[0] = 'login' → looked for App\\Controllers\\LoginController.\n";
    echo "    LoginController does not exist; correct target is AuthController::login.\n";
    echo "    The router has no route table mapping 'login' → AuthController.\n\n";

    echo "  \033[31mOVERALL: FAIL (both bugs confirmed)\033[0m\n";
    exit(1);
}

if ($failures === 1) {
    echo "  \033[33mOVERALL: PARTIAL — one bug confirmed, one was not reproduced.\033[0m\n";
    exit(1);
}

// 0 failures — either both bugs are fixed or the test logic is wrong.
echo "  \033[32mOVERALL: PASS — no routing bugs detected.\033[0m\n";
echo "  (If the router has not been fixed yet, check the test logic.)\n";
exit(0);

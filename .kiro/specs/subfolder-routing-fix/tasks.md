# Implementation Plan

- [x] 1. Write bug condition exploration test
  - **Property 1: Bug Condition** - Subfolder Routes Dispatch Correctly
  - **CRITICAL**: This test MUST FAIL on unfixed code — failure confirms the bug exists
  - **DO NOT attempt to fix the test or the code when it fails**
  - **NOTE**: This test encodes the expected behavior — it will validate the fix when it passes after implementation
  - **GOAL**: Surface counterexamples that demonstrate subfolder prefix contamination and missing route aliases
  - **Scoped PBT Approach**: Scope the property to two concrete failing cases for reproducibility:
    - Case A — `REQUEST_URI = /ENDTERM_PROJECT_SAD/public/login`, `SCRIPT_NAME = /ENDTERM_PROJECT_SAD/public/index.php` → assert `AuthController::login` is dispatched (not 404)
    - Case B — cleaned path = `login` (prefix already stripped) → assert `AuthController::login` is dispatched (not 404)
  - Create a test file (PHPUnit preferred; plain PHP assertion script acceptable if PHPUnit is not set up)
  - Mock `$_SERVER['SCRIPT_NAME']` and `$_SERVER['REQUEST_URI']` to simulate XAMPP subfolder environment
  - Instantiate `App\Core\Router` and call `dispatch()` with the test URIs
  - Capture whether the router calls the expected controller action or falls through to `notFound()`
  - Run test on UNFIXED code
  - **EXPECTED OUTCOME**: Test FAILS (segments 0 = `ENDTERM_PROJECT_SAD`, then 404 — proves bug A exists; `login` → `LoginController` not found — proves bug B exists)
  - Document counterexamples found (e.g. "dispatch('/ENDTERM_PROJECT_SAD/public/login') resolved segment 0 as 'ENDTERM_PROJECT_SAD', called notFound()")
  - Mark task complete when test is written, run, and failure is documented
  - _Requirements: 1.1, 1.2, 1.3_

- [x] 2. Write preservation property tests (BEFORE implementing fix)
  - **Property 2: Preservation** - Existing Route Convention and Auth Flow Unchanged
  - **IMPORTANT**: Follow observation-first methodology
  - Observe: `dispatch('/auth/login', 'GET')` on UNFIXED code (using a path that has no prefix) dispatches to `AuthController::login`
  - Observe: `dispatch('/auth/logout', 'GET')` dispatches to `AuthController::logout`
  - Observe: `dispatch('/sales/pos', 'GET')` dispatches to `SaleController::pos` (or 404 for missing controller, not for routing logic)
  - Observe: `dispatch('', 'GET')` dispatches to `AuthController::login` (default landing)
  - Observe: `dispatch('/does-not-exist/action', 'GET')` triggers `notFound()` (404 preserved)
  - Observe: `dispatch('/auth/login/not-a-number', 'GET')` triggers `notFound()` (non-numeric id guard preserved)
  - Write property-based tests (or parameterized unit tests) asserting each observed dispatch result holds for all equivalent paths
  - Write a property: for any randomly generated valid `{controller}/{action}` slug pair, dispatch on UNFIXED and FIXED code produces the same controller+action target
  - Verify tests PASS on UNFIXED code (baseline established)
  - Mark task complete when tests are written, run, and passing on unfixed code
  - _Requirements: 3.1, 3.2, 3.3, 3.4, 3.5, 3.6, 3.7_

- [x] 3. Fix subfolder routing — base path, aliases, BASE_URL, .htaccess, views

  - [x] 3.1 Auto-derive BASE_URL in `public/index.php`
    - Add before `require_once __DIR__ . '/../config/config.php'`:
      ```php
      $scheme   = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
      $host     = $_SERVER['HTTP_HOST'] ?? 'localhost';
      $dir      = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? '/'), '/\\');
      define('BASE_URL', $scheme . '://' . $host . $dir);
      ```
    - _Bug_Condition: isBugCondition(request) sub-condition C — APP_URL hardcoded_
    - _Expected_Behavior: BASE_URL resolves correctly on any host/port/path_
    - _Preservation: config.php constants (DB_HOST, DB_NAME, DB_USER, DB_PASS, APP_NAME) are unchanged_
    - _Requirements: 2.4, 3.7_

  - [x] 3.2 Update `config/config.php` to remove / guard the hardcoded APP_URL
    - Remove `define('APP_URL', 'http://localhost/ENDTERM_PROJECT_SAD/public')` from `config/config.php`
    - Add a backward-compat alias after the removal (guarded so it does not redefine if already set):
      ```php
      if (!defined('APP_URL') && defined('BASE_URL')) {
          define('APP_URL', BASE_URL);
      }
      ```
    - _Requirements: 2.4, 1.4_

  - [x] 3.3 Add base-path stripping and route alias table to `app/Core/Router.php`
    - Add class constant near top of `Router`:
      ```php
      private const ALIASES = [
          'login'  => 'auth/login',
          'logout' => 'auth/logout',
      ];
      ```
    - In `dispatch()`, after `$path = trim($path, '/');`, strip the script-directory prefix:
      ```php
      $scriptDir = trim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/\\');
      if ($scriptDir !== '' && str_starts_with($path, $scriptDir)) {
          $path = ltrim(substr($path, strlen($scriptDir)), '/');
      }
      ```
    - Immediately after prefix stripping, apply alias resolution:
      ```php
      if (isset(self::ALIASES[$path])) {
          $path = self::ALIASES[$path];
      }
      ```
    - Ensure all subsequent segment parsing uses the stripped, alias-resolved `$path`
    - _Bug_Condition: isBugCondition(request) sub-conditions A and B_
    - _Expected_Behavior: dispatch reaches correct AuthController action for /login, /logout, and all subfolder-prefixed URIs_
    - _Preservation: Preservation Requirements — existing two-segment routes, singularization, 404 guard, and non-numeric id guard unchanged_
    - _Requirements: 2.1, 2.2, 2.3, 3.1, 3.2, 3.3, 3.4, 3.6_

  - [x] 3.4 Fix `.htaccess` — add RewriteBase for XAMPP subfolder
    - Replace the existing `.htaccess` content with:
      ```
      RewriteEngine On
      RewriteBase /ENDTERM_PROJECT_SAD/public
      RewriteCond %{REQUEST_FILENAME} !-f
      RewriteCond %{REQUEST_FILENAME} !-d
      RewriteRule ^ index.php [QSA,L]
      ```
    - _Bug_Condition: isBugCondition(request) sub-condition A — rewrite rule misresolves under subfolder_
    - _Requirements: 2.5_

  - [x] 3.5 Replace APP_URL with BASE_URL in all views, layouts, and controllers
    - Update `app/Views/layouts/main.php` — replace every `APP_URL` reference with `BASE_URL`
    - Update `app/Views/layouts/auth.php` — replace every `APP_URL` reference with `BASE_URL`
    - Update `app/Views/auth/login.php` — replace `APP_URL` in the form `action` attribute with `BASE_URL`
    - Update `app/Core/Controller.php` — replace `APP_URL` in `redirect()` and `notFound()` with `BASE_URL`
    - Search for any remaining `APP_URL` occurrences in other views or controllers and replace them
    - _Bug_Condition: isBugCondition(request) sub-condition C — hardcoded APP_URL breaks on other hosts_
    - _Expected_Behavior: all generated URLs are correct on any deployment host and path_
    - _Preservation: URL structure and all existing navigation links remain functionally correct_
    - _Requirements: 2.6, 1.6_

  - [x] 3.6 Verify bug condition exploration test now passes
    - **Property 1: Expected Behavior** - Subfolder Routes Dispatch Correctly
    - **IMPORTANT**: Re-run the SAME test from task 1 — do NOT write a new test
    - The test from task 1 encodes the expected behavior (AuthController::login dispatched for /ENDTERM_PROJECT_SAD/public/login and /login)
    - When this test passes, it confirms the expected behavior is satisfied
    - Run bug condition exploration test from step 1
    - **EXPECTED OUTCOME**: Test PASSES (confirms bugs A and B are fixed)
    - _Requirements: 2.1, 2.2, 2.3_

  - [x] 3.7 Verify preservation tests still pass
    - **Property 2: Preservation** - Existing Route Convention and Auth Flow Unchanged
    - **IMPORTANT**: Re-run the SAME tests from task 2 — do NOT write new tests
    - Run preservation property tests from step 2
    - **EXPECTED OUTCOME**: Tests PASS (confirms no regressions in existing routing convention, default landing, 404 behavior, non-numeric id guard, and auth flow)
    - Confirm all observed dispatch results from step 2 are still correct after the fix

- [x] 4. Checkpoint — Ensure all tests pass
  - Run the full test suite (exploration test + preservation tests)
  - Verify `GET http://localhost/ENDTERM_PROJECT_SAD/public/login` returns HTTP 200 with the login form
  - Verify `GET http://localhost/ENDTERM_PROJECT_SAD/public/logout` redirects correctly
  - Verify existing two-segment routes such as `/auth/login` still work
  - Verify asset URLs in the rendered HTML point to the correct host/path
  - Ensure all tests pass; ask the user if questions arise

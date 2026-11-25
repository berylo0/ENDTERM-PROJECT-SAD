# Subfolder Routing Fix — Bugfix Design

## Overview

The POS app is deployed under an XAMPP subfolder (`/ENDTERM_PROJECT_SAD/public`). Three layered
defects cause every URL to 404: the router does not strip the subfolder prefix before parsing
segments, single-segment aliases (`/login`, `/logout`) have no route registration, and `APP_URL`
is hardcoded rather than auto-derived. The fix targets `Router.php`, `index.php`,
`config/config.php`, `.htaccess`, and every view/layout that emits URLs.

## Glossary

- **Bug_Condition (C)**: Any HTTP request whose `REQUEST_URI` contains the application's
  subfolder prefix (`/ENDTERM_PROJECT_SAD/public`) or whose cleaned path resolves to a
  single-segment alias (`login`, `logout`) that has no matching controller class.
- **Property (P)**: The desired outcome — the router resolves the request to the correct
  controller action and the response is not a 404 caused by base-path contamination or a
  missing route alias.
- **Preservation**: The existing two-segment routing convention (`/{controller}/{action}`),
  the singularization logic, the 404 behavior for genuinely unknown routes, and all
  authentication and redirect flows must remain unchanged after the fix.
- **Router::dispatch()**: The method in `app/Core/Router.php` responsible for parsing
  `REQUEST_URI` into controller/action/id segments and instantiating the controller.
- **APP_URL**: The existing hardcoded constant in `config/config.php`; will be replaced
  by `BASE_URL` derived at boot time in `public/index.php`.
- **BASE_URL**: The auto-derived constant that includes scheme, host, and the subfolder
  path up to `/public`, computed from `$_SERVER` variables.
- **Route alias**: An explicit entry in a lookup table inside `Router::dispatch()` that
  maps a bare slug such as `login` or `logout` to `controller/action` pairs.

## Bug Details

### Bug Condition

Three independent sub-conditions together define when the bug is triggered:

**Sub-condition A — Base-path contamination:**
Apache sets `REQUEST_URI` to the full path including the XAMPP subfolder, e.g.
`/ENDTERM_PROJECT_SAD/public/login`. The router calls
`trim(parse_url($uri, PHP_URL_PATH), '/')` and gets `ENDTERM_PROJECT_SAD/public/login`.
Segment 0 is `ENDTERM_PROJECT_SAD`, which maps to no controller → 404.

**Sub-condition B — Missing route alias:**
Even after stripping the prefix, paths like `/login` and `/logout` produce segment 0 = `login`
or `logout`. The router looks for `LoginController`/`LogoutController`, which do not exist → 404.

**Sub-condition C — Hardcoded APP_URL:**
Every redirect, form action, and asset href is generated from the constant
`APP_URL = 'http://localhost/ENDTERM_PROJECT_SAD/public'`. On any other machine or port the
constant is wrong, breaking all generated links.

**Formal Specification:**
```
FUNCTION isBugCondition(request)
  INPUT: request of type HttpRequest
         (request.uri       = raw REQUEST_URI string,
          request.basePath  = '/ENDTERM_PROJECT_SAD/public',
          request.host      = server hostname:port)
  OUTPUT: boolean

  RETURN (request.uri STARTS_WITH request.basePath
          AND stripped_path(request.uri) routes_to_404_due_to_prefix)
      OR (stripped_path(request.uri) IN ['login', 'logout']
          AND no_alias_exists_for(stripped_path(request.uri)))
      OR (APP_URL is hardcoded
          AND request.host <> 'localhost'
          AND request.basePath <> '/ENDTERM_PROJECT_SAD/public')
END FUNCTION
```

### Examples

- `GET /ENDTERM_PROJECT_SAD/public/login` → segment 0 = `ENDTERM_PROJECT_SAD` → 404 (bug A)
- `GET /ENDTERM_PROJECT_SAD/public/auth/login` → segment 0 = `ENDTERM_PROJECT_SAD` → 404 (bug A)
- After A is fixed: `GET /login` → segment 0 = `login` → `LoginController` not found → 404 (bug B)
- After A is fixed: `GET /logout` → segment 0 = `logout` → `LogoutController` not found → 404 (bug B)
- On another machine: `APP_URL = 'http://localhost/…'` → asset href `http://localhost/…/css/app.css`
  resolves to wrong host → broken page (bug C)
- Correctly working (no bug): `GET /ENDTERM_PROJECT_SAD/public/auth/login` with A+B fixed → routes
  to `AuthController::login` ✓

## Expected Behavior

### Preservation Requirements

**Unchanged Behaviors:**
- Two-segment conventional routes (`/auth/login`, `/sales/pos`, `/products`) must continue to
  resolve through the existing `{controller}/{action}` segment convention.
- Singularization rules in `Router::studly()` (`sales` → `Sale`, `products` → `Product`) must
  not be altered.
- The default landing route (empty path or `/index.php`) must continue to redirect to
  `AuthController::login`.
- The router must continue to return 404 for genuinely unknown controller/action pairs.
- `AuthController::login` and `AuthController::logout` credential/session logic must be
  completely unchanged.
- The non-numeric third segment guard in `Router::dispatch()` must continue to return 404.

**Scope:**
All requests whose cleaned path (after correct base-path stripping) already forms a valid
`{controller}/{action}[/{id}]` tuple that matches an existing controller must be completely
unaffected by this fix.

## Hypothesized Root Cause

1. **No `SCRIPT_NAME`-based prefix stripping in `Router::dispatch()`**: The router reads the
   raw `REQUEST_URI` but never subtracts the subfolder prefix. Apache passes the full path,
   including everything before `index.php`'s location. `SCRIPT_NAME` (`/ENDTERM_PROJECT_SAD/public/index.php`)
   or `dirname(SCRIPT_NAME)` is the natural source for the prefix to strip.

2. **No explicit route alias table**: The existing router relies solely on
   `{segment0} → {Segment0}Controller`. There is no provision for short URL aliases. Adding
   a small `const ALIASES = ['login' => 'auth/login', 'logout' => 'auth/logout']` lookup
   before segment parsing resolves bug B without altering the convention for all other routes.

3. **`APP_URL` defined at config parse time from a literal string**: There is no code that
   reads `$_SERVER['HTTP_HOST']`, `$_SERVER['HTTPS']`, or `$_SERVER['SCRIPT_NAME']` to derive
   the base URL. Moving this derivation to `public/index.php` (before the autoloader) means it
   is available as `BASE_URL` for all subsequent code, including `config.php` constants.

4. **Missing `RewriteBase` in `.htaccess`**: Apache's `mod_rewrite` in subfolder deployments
   requires `RewriteBase /ENDTERM_PROJECT_SAD/public` so that the rewrite rule does not
   double-prepend the subfolder when making internal redirects.

## Correctness Properties

Property 1: Bug Condition — Subfolder Routes Dispatch Correctly

_For any_ HTTP request where the bug condition holds (the raw `REQUEST_URI` starts with the
application's subfolder prefix, or the cleaned path is a single-segment alias without a
matching controller), the fixed `Router::dispatch()` SHALL strip the base path, apply route
aliases as needed, and dispatch to the correct controller action — without returning 404.

**Validates: Requirements 2.1, 2.2, 2.3**

Property 2: Preservation — Existing Route Convention and Auth Flow Unchanged

_For any_ HTTP request where the bug condition does NOT hold (the cleaned path already forms a
valid `{controller}/{action}[/{id}]` tuple that maps to an existing controller, or is an empty
path triggering the default landing), the fixed router SHALL produce exactly the same dispatch
result as the original router, preserving all existing routing behavior.

**Validates: Requirements 3.1, 3.2, 3.3, 3.4, 3.5, 3.6, 3.7**

## Fix Implementation

### Changes Required

**File: `public/index.php`**

Derive `BASE_URL` before loading the config:
1. **Derive scheme**: `$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http'`
2. **Derive host**: `$host = $_SERVER['HTTP_HOST'] ?? 'localhost'`
3. **Derive script dir**: `$dir = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/\\')`
4. **Define constant**: `define('BASE_URL', $scheme . '://' . $host . $dir)`
5. Remove reliance on `APP_URL` from `config/config.php` (or keep it as an alias `define('APP_URL', BASE_URL)` for backward compatibility during migration).

**File: `config/config.php`**

Replace the hardcoded line:
```
define('APP_URL', 'http://localhost/ENDTERM_PROJECT_SAD/public');
```
with either (a) remove it entirely (define only in `index.php`) or (b) guard it:
```php
if (!defined('BASE_URL')) {
    define('BASE_URL', 'http://localhost/ENDTERM_PROJECT_SAD/public'); // fallback only
}
define('APP_URL', BASE_URL); // backward-compat alias
```

**File: `app/Core/Router.php` — `dispatch()` method**

1. **Add route alias table** (class constant):
   ```php
   private const ALIASES = [
       'login'  => 'auth/login',
       'logout' => 'auth/logout',
   ];
   ```

2. **Strip base path before segment parsing**:
   ```php
   $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/\\');
   if ($basePath !== '' && $basePath !== '/' && str_starts_with($path, ltrim($basePath, '/'))) {
       $path = ltrim(substr($path, strlen(ltrim($basePath, '/'))), '/');
   }
   ```
   Alternative: pass `BASE_URL` path component into the router via constructor injection for testability.

3. **Apply alias resolution** after path is cleaned:
   ```php
   if (isset(self::ALIASES[$path])) {
       $path = self::ALIASES[$path];
   }
   ```
   This runs before `explode('/', $path)` so segment parsing is unaffected for all other routes.

**File: `public/.htaccess`**

Add `RewriteBase` directive:
```
RewriteEngine On
RewriteBase /ENDTERM_PROJECT_SAD/public
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^ index.php [QSA,L]
```

**Files: all views and layouts using `APP_URL`**

Replace every occurrence of `APP_URL` with `BASE_URL` (or add the backward-compat alias so both resolve identically). Files affected:
- `app/Views/layouts/main.php`
- `app/Views/layouts/auth.php`
- `app/Views/auth/login.php`
- `app/Core/Controller.php` (`redirect()` method and `notFound()`)
- Any other view or controller that emits URLs.

## Testing Strategy

### Validation Approach

The testing strategy follows the four-phase exploratory bugfix workflow:
1. **Explore** — write tests that fail on unfixed code to confirm the bug and understand the root cause.
2. **Preserve** — write tests that pass on unfixed code to establish the preservation baseline.
3. **Implement** — apply the fix.
4. **Validate** — re-run both test suites; exploration tests must now pass, preservation tests must still pass.

### Exploratory Bug Condition Checking

**Goal**: Surface counterexamples that demonstrate the bug BEFORE implementing the fix.
Confirm or refute the root cause hypotheses. If a hypothesis is refuted, re-hypothesize.

**Test Plan**: Instantiate `Router` with controlled `$_SERVER` values representing an XAMPP
subfolder environment and assert the correct controller action is dispatched.

**Test Cases**:
1. **Subfolder prefix test**: Set `REQUEST_URI = /ENDTERM_PROJECT_SAD/public/login`,
   `SCRIPT_NAME = /ENDTERM_PROJECT_SAD/public/index.php`; assert `AuthController::login`
   is called — will FAIL on unfixed code (bug A).
2. **Login alias test**: Set cleaned path = `/login` (prefix already stripped); assert
   dispatch reaches `AuthController::login` — will FAIL on unfixed code (bug B).
3. **Logout alias test**: Set cleaned path = `/logout`; assert dispatch reaches
   `AuthController::logout` — will FAIL on unfixed code (bug B).
4. **Full subfolder + alias combined**: Set full XAMPP `REQUEST_URI` for `/logout`; assert
   `AuthController::logout` is called — will FAIL on unfixed code (bugs A + B together).

**Expected Counterexamples**:
- `dispatch('/ENDTERM_PROJECT_SAD/public/login', 'GET')` resolves to `EndtermProjectSadController`
  (does not exist) → 404.
- `dispatch('/login', 'GET')` after manual prefix strip resolves to `LoginController`
  (does not exist) → 404.

### Fix Checking

**Goal**: Verify that for all inputs where the bug condition holds, the fixed function
produces the expected behavior.

**Pseudocode:**
```
FOR ALL request WHERE isBugCondition(request) DO
  result := dispatch_fixed(request)
  ASSERT controller_called = expectedController(request)
  ASSERT http_response_code <> 404
END FOR
```

### Preservation Checking

**Goal**: Verify that for all inputs where the bug condition does NOT hold, the fixed router
produces the same dispatch result as the original router.

**Pseudocode:**
```
FOR ALL request WHERE NOT isBugCondition(request) DO
  ASSERT dispatch_original(request) = dispatch_fixed(request)
END FOR
```

**Testing Approach**: Property-based testing is recommended for preservation checking because:
- It generates many random valid `{controller}/{action}[/{id}]` paths automatically.
- It catches edge cases the singularization and camelCase logic could break.
- It provides strong guarantees that no existing route is accidentally broken.

**Test Plan**: Observe dispatch behavior on UNFIXED code for valid two-segment routes such as
`/auth/login`, `/sales/pos`, and `/inventory`. Capture the controller+action pairs. Write
property-based tests asserting those pairs hold after the fix.

**Test Cases**:
1. **Two-segment route preservation**: For any valid `{controller}/{action}` path that resolved
   before the fix (e.g. `/auth/login`, `/auth/logout`), assert it still resolves identically.
2. **Singularization preservation**: For paths like `/sales/pos`, `/products/index`, assert
   `Router::studly()` output is unchanged.
3. **Empty path / index default**: Assert that an empty path and `/index.php` still route to
   `AuthController::login`.
4. **404 preservation for unknown routes**: Assert that `/does-not-exist/action` still returns
   404 after the fix.
5. **Non-numeric id guard**: Assert that `/auth/login/not-a-number` still returns 404.

### Unit Tests

- Test `Router::dispatch()` with a mocked `$_SERVER['SCRIPT_NAME']` for the subfolder case.
- Test alias lookup: `login` → `AuthController::login`, `logout` → `AuthController::logout`.
- Test that `BASE_URL` is set correctly when `index.php` is loaded with mocked `$_SERVER` values.
- Test `.htaccess` `RewriteBase` is present and correctly formatted.

### Property-Based Tests

- Generate random valid controller/action slugs and verify dispatch behavior is identical
  between original and fixed router (preservation of routing convention).
- Generate random non-bug-condition `REQUEST_URI` paths (without the subfolder prefix) and
  verify no regression in dispatch output.
- Generate random host/port combinations and verify `BASE_URL` derivation always produces a
  syntactically valid URL with correct scheme, host, and path.

### Integration Tests

- Full browser-level (or curl-level) test: `GET /ENDTERM_PROJECT_SAD/public/login` returns
  HTTP 200 with the login form HTML after the fix.
- `POST /ENDTERM_PROJECT_SAD/public/login` with valid credentials performs a redirect to the
  role home and sets the session cookie.
- Asset URL `http://localhost/ENDTERM_PROJECT_SAD/public/css/app.css` resolves to the correct
  stylesheet (verifies `BASE_URL` replaces `APP_URL` in layouts).
- `GET /ENDTERM_PROJECT_SAD/public/logout` destroys the session and redirects to `/login`.

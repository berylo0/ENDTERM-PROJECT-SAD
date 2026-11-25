# Bugfix Requirements Document — Subfolder Routing Fix

## Introduction

The POS application is served from an XAMPP subfolder (`http://localhost/ENDTERM_PROJECT_SAD/public/`), but the routing layer was written as if the app lived at the document-root level. The consequence is that every URL with more than the base path 404s: visiting `http://localhost/ENDTERM_PROJECT_SAD/public/login` renders the app's own 404 page instead of the login form. Three layered defects exist: (1) `Router::dispatch()` parses the full `REQUEST_URI` including the XAMPP subfolder prefix, so the first routing segment is `ENDTERM_PROJECT_SAD` and the router 404s; (2) the routing convention is `/{controller}/{action}` (e.g. `/auth/login`), while the rest of the app (views, redirects, form actions) generates and targets single-segment URLs such as `/login` and `/logout`, so even after base-path stripping these paths resolve to nonexistent `LoginController`/`LogoutController` classes; and (3) `APP_URL` in `config/config.php` is hardcoded to `http://localhost/ENDTERM_PROJECT_SAD/public`, breaking the app on any other host, port, or deployment path.

## Bug Analysis

### Current Behavior (Defect)

Routing and URL generation:

1.1 WHEN the app is accessed via a subfolder URL such as `/ENDTERM_PROJECT_SAD/public/login` THEN the router treats `ENDTERM_PROJECT_SAD` as the controller segment, cannot resolve `App\Controllers\EndtermProjectSadController`, and returns 404.

1.2 WHEN the base-path prefix were correctly stripped and a single-segment path like `/login` is requested THEN the router interprets `login` as a controller name (looking for `LoginController`), not as an alias for `AuthController::login`, and returns 404.

1.3 WHEN a single-segment path like `/logout` is requested (after base-path stripping) THEN the router looks for `LogoutController`, which does not exist, and returns 404.

1.4 WHEN the app is deployed on any host, port, or path other than `http://localhost/ENDTERM_PROJECT_SAD/public` THEN `APP_URL` still resolves to the hardcoded localhost value, producing broken asset links, broken redirects, and broken form actions.

1.5 WHEN `mod_rewrite` internal rewriting or relative resolution applies in the subfolder THEN the `.htaccess` lacks a `RewriteBase`, so rewritten internal paths can misresolve under the subfolder.

1.6 WHEN views, redirects, and form actions generate URLs THEN they reference the hardcoded `APP_URL` constant, so all generated URLs break whenever the deployment location changes.

1.7 WHEN the routes `/dashboard`, `/products`, `/sales`, or `/stock` are requested with correct base-path stripping THEN the router can only resolve them if the corresponding controllers exist; the base-path contamination must not be the cause of a 404 for these routes.

### Expected Behavior (Correct)

2.1 WHEN any request arrives at the router THEN the router SHALL strip the application's base path (the portion of `REQUEST_URI` up to and including `/public`) before parsing routing segments, so subfolder deployment does not affect segment parsing.

2.2 WHEN the single-segment path `/login` is requested THEN the router SHALL dispatch it to `AuthController::login` (via an explicit route alias or equivalent mechanism), and the login form SHALL render.

2.3 WHEN the single-segment path `/logout` is requested THEN the router SHALL dispatch it to `AuthController::logout`, destroying the session and redirecting to `/login`.

2.4 WHEN the application boots THEN `BASE_URL` SHALL be derived automatically from `$_SERVER` values (scheme, host, and the script directory) rather than being hardcoded, and it SHALL replace `APP_URL` everywhere it is referenced.

2.5 WHEN `mod_rewrite` rewrites requests in the subfolder THEN the `.htaccess` SHALL declare the correct `RewriteBase` for the subfolder deployment.

2.6 WHEN views, redirects, form actions, and asset hrefs are generated THEN they SHALL all use the auto-derived `BASE_URL` constant so URLs are correct on any deployment.

2.7 WHEN the routes `/login`, `/dashboard` (placeholder), `/products`, `/sales`, `/stock` are requested with base-path stripping in place THEN the router SHALL resolve them without 404 caused by base-path contamination (a 404 due to a missing controller is out of scope for this bugfix).

### Unchanged Behavior (Regression Prevention)

3.1 WHEN the app is accessed at its base URL (`/ENDTERM_PROJECT_SAD/public/` or `/ENDTERM_PROJECT_SAD/public/index.php`) THEN the router SHALL CONTINUE TO route to the default landing page (`AuthController::login`).

3.2 WHEN the conventional two-segment route `/auth/login` is requested THEN the router SHALL CONTINUE TO dispatch it to `AuthController::login` via the existing `{controller}/{action}` convention.

3.3 WHEN an existing controller-route such as `/sales/pos`, `/products`, or `/inventory` is requested (with corresponding controllers present) THEN the router SHALL CONTINUE TO resolve it through the existing segment-to-controller mapping, including singularization rules (`sales` → `SaleController`, `products` → `ProductController`).

3.4 WHEN the router encounters a genuinely unknown controller or action (after correct base-path stripping) THEN the router SHALL CONTINUE TO render the 404 error page.

3.5 WHEN the login form is submitted with valid credentials THEN `AuthController::login` SHALL CONTINUE TO authenticate, establish the session, and redirect to the role home path.

3.6 WHEN the router receives a third URI segment that is non-numeric THEN the router SHALL CONTINUE TO return 404 (non-numeric ids are not routable).

3.7 WHEN `Controller::redirect()` is called with a path THEN it SHALL CONTINUE TO issue an HTTP redirect to that path relative to the (now auto-derived) base URL and terminate.

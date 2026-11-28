<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Minimal segment-based router.
 *
 * URI scheme: /{controller}/{action}[/{id}]
 *   - controller name is studly-cased and suffixed with "Controller"
 *     (e.g. "auth" -> App\Controllers\AuthController, "sales" -> SaleController)
 *   - action defaults to "login" when omitted
 *   - segment 2 (optional) is passed to the action as ?int $id
 *
 * dispatch() ignores $method for routing purposes; actions decide
 * GET vs POST internally via isPost().
 */
class Router
{
    /**
     * Irregular / plural segment -> singular controller word overrides.
     * Checked before the generic de-pluralization rule.
     */
    private const SINGULARS = [
        'sales'     => 'sale',
        'products'  => 'product',
        'receipts'  => 'receipt',
        'stocks'    => 'stock',
        'inventory' => 'inventory',
        'dashboard' => 'home',
    ];

    /**
     * Single-segment shorthand aliases → canonical two-segment path.
     * Lets /login and /logout work without a dedicated LoginController.
     */
    private const ALIASES = [
        'login'  => 'auth/login',
        'logout' => 'auth/logout',
    ];

    /**
     * Dispatch a URI to a controller action.
     */
    public function dispatch(string $uri, string $method): void
    {
        // Strip the query string and normalize slashes.
        $path = parse_url($uri, PHP_URL_PATH) ?: $uri;
        $path = trim($path, '/');

        // Strip the application's base path prefix (the script's directory portion
        // of SCRIPT_NAME, e.g. "ENDTERM_PROJECT_SAD/public") so that subfolder
        // deployments under XAMPP/Apache do not pollute the routing segments.
        $scriptDir = trim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/\\');
        if ($scriptDir !== '' && str_starts_with($path, $scriptDir)) {
            $path = ltrim(substr($path, strlen($scriptDir)), '/');
        }

        // Resolve single-segment shorthand aliases (e.g. "login" → "auth/login").
        if (isset(self::ALIASES[$path])) {
            $path = self::ALIASES[$path];
        }

        // Ignore the HTTP method for routing; controllers branch on isPost().
        unset($method);

        $segments = $path === '' ? [] : explode('/', $path);

        $controllerName = $segments[0] ?? '';
        $actionName     = $segments[1] ?? '';
        $idSegment      = $segments[2] ?? null;

        // Special case: bare "/" (or empty controller) -> default landing page.
        if ($controllerName === '' || $controllerName === 'index.php' || $controllerName === 'index') {
            $controllerName = 'home';
            $actionName     = 'index';
        }

        if ($actionName === '') {
            // Auth keeps 'login' as its default action; all other controllers
            // default to 'index' (standard convention for bare /controller URIs).
            $actionName = ($controllerName === 'auth') ? 'login' : 'index';
        }

        // Normalize the id: null when absent, int when numeric.
        $id = null;
        if ($idSegment !== null && $idSegment !== '' && ctype_digit($idSegment)) {
            $id = (int) $idSegment;
        } elseif ($idSegment !== null && $idSegment !== '') {
            // Non-numeric third segment is not a routable id.
            $this->notFound();
            return;
        }

        $class = 'App\\Controllers\\' . $this->studly($controllerName) . 'Controller';
        $action = $this->camel($actionName);

        if (!class_exists($class)) {
            $this->notFound();
            return;
        }

        $controller = new $class();

        if (!method_exists($controller, $action) || !is_callable([$controller, $action])) {
            $this->notFound();
            return;
        }

        // Pass $id when the action accepts an argument; actions are
        // signature-compatible with action(?int $id) / action($id = null).
        $ref = new \ReflectionMethod($controller, $action);
        if ($ref->getNumberOfParameters() > 0) {
            $controller->{$action}($id);
        } else {
            $controller->{$action}();
        }
    }

    /**
     * Convert a URI segment to StudlyCase controller word, applying
     * singularization: "auth" -> "Auth", "sales" -> "Sale".
     */
    private function studly(string $segment): string
    {
        $word = strtolower($segment);

        if (isset(self::SINGULARS[$word])) {
            $word = self::SINGULARS[$word];
        } elseif (strlen($word) > 4 && substr($word, -1) === 's' && substr($word, -2) !== 'ss') {
            // Generic plural (e.g. "products", "receipts"); keep short words
            // like "pos" and words like "class" intact.
            $word = substr($word, 0, -1);
        }

        return str_replace(' ', '', ucwords(str_replace(['-', '_'], ' ', $word)));
    }

    /**
     * Convert an action segment to camelCase: "show-login" -> "showLogin".
     */
    private function camel(string $segment): string
    {
        return lcfirst($this->studly($segment));
    }

    /**
     * Render the 404 view standalone (Router is not a Controller subclass).
     * Prefers the real view file; falls back to plain HTML when absent.
     */
    private function notFound(): void
    {
        http_response_code(404);

        $view = __DIR__ . '/../Views/errors/404.php';
        if (is_file($view)) {
            require $view;
            return;
        }

        // Minimal standalone fallback until the view file exists.
        echo '<!doctype html><html lang="en"><head><meta charset="utf-8">'
            . '<title>404 Not Found</title></head><body>'
            . '<h1>404 Not Found</h1>'
            . '<p>The page you requested could not be found.</p>'
            . '<p><a href="' . htmlspecialchars((defined('BASE_URL') ? BASE_URL : ''), ENT_QUOTES) . '/">Back to home</a></p>'
            . '</body></html>';
    }
}

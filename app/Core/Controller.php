<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Base controller: view rendering, redirects, auth/role guards, CSRF helpers.
 */
abstract class Controller
{
    /**
     * Render a view inside a layout (or standalone if $layout is null).
     * REQ-4.1, REQ-4.2
     */
    public function render(string $view, array $data = [], ?string $layout = 'main'): void
    {
        extract($data);
        $viewPath = __DIR__ . "/../Views/{$view}.php";
        ob_start();
        require $viewPath;
        $content = ob_get_clean();
        if ($layout) {
            $layoutPath = __DIR__ . "/../Views/layouts/{$layout}.php";
            require $layoutPath;
        } else {
            echo $content;
        }
    }

    /**
     * Redirect to a path relative to BASE_URL and terminate.
     */
    public function redirect(string $path): void
    {
        header('Location: ' . BASE_URL . $path);
        exit;
    }

    /**
     * Whether the current request method is POST.
     */
    public function isPost(): bool
    {
        return ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST';
    }

    /**
     * Ensure the logged-in user has one of the given roles.
     * Redirects to /login when not authenticated; renders 403 when
     * the authenticated user's role is not permitted.
     *
     * Roles: 'store_personnel', 'manager', 'owner'.
     */
    public function requireRole(string|array $roles): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        if (empty($_SESSION['user_id'])) {
            $this->redirect('/login');
        }

        $roles = is_array($roles) ? $roles : [$roles];
        $userRole = $_SESSION['role'] ?? '';

        if (!in_array($userRole, $roles, true)) {
            http_response_code(403);
            $this->render('errors/403', [], null);
            exit;
        }
    }

    /**
     * Get (or lazily create) the per-session CSRF token.
     * The token is generated once per session and NOT rotated per request.
     */
    public function csrf_token(): string
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    /**
     * Verify the submitted CSRF token against the session token.
     * On missing/mismatch: 403 + errors/403 view + exit.
     */
    public function csrf_verify(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        $submitted = $_POST['csrf_token'] ?? '';
        $sessionToken = $_SESSION['csrf_token'] ?? '';

        if ($submitted === '' || $sessionToken === '' || !hash_equals($sessionToken, $submitted)) {
            http_response_code(403);
            $this->render('errors/403', [], null);
            exit;
        }
    }
}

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
     * In dev mode, shows errors and empty content warnings instead of silently failing.
     * REQ-4.1, REQ-4.2
     */
    public function render(string $view, array $data = [], ?string $layout = 'main'): void
    {
        try {
            extract($data);
            $viewPath = __DIR__ . "/../Views/{$view}.php";
            
            if (!file_exists($viewPath)) {
                throw new \RuntimeException("View not found: {$viewPath}");
            }
            
            ob_start();
            require $viewPath;
            $content = ob_get_clean();
            
            // In dev mode, warn if view rendered nothing
            if (defined('DEV_MODE') && DEV_MODE && empty(trim((string)$content))) {
                $content = '<div style="color: #ff6b6b; background: rgba(255, 107, 107, 0.1); border: 1px solid #ff6b6b; padding: 20px; margin: 20px; border-radius: 8px; font-family: monospace; font-size: 13px;"><strong>DEV WARNING:</strong> View rendered nothing: ' . htmlspecialchars($view) . '</div>';
            }
            
            if ($layout) {
                $layoutPath = __DIR__ . "/../Views/layouts/{$layout}.php";
                if (!file_exists($layoutPath)) {
                    throw new \RuntimeException("Layout not found: {$layoutPath}");
                }
                require $layoutPath;
            } else {
                echo $content;
            }
        } catch (\Throwable $e) {
            // In dev mode, show the error
            if (defined('DEV_MODE') && DEV_MODE) {
                echo '<div style="color: #ff6b6b; background: rgba(255, 107, 107, 0.1); border: 1px solid #ff6b6b; padding: 20px; margin: 20px; border-radius: 8px; font-family: monospace; font-size: 13px;">';
                echo '<strong>ERROR in render():</strong><br>';
                echo htmlspecialchars($e->getMessage()) . '<br><br>';
                echo '<strong>File:</strong> ' . htmlspecialchars($e->getFile()) . ':' . $e->getLine();
                echo '</div>';
            }
            http_response_code(500);
            exit;
        }
    }

    /**
     * Redirect to a path relative to BASE_URL and terminate.
     * Safety guard: never redirects to the same path as the current request.
     * Logs call stack on self-redirect attempt.
     */
    public function redirect(string $path): void
    {
        // Normalize paths for comparison (strip query string, trailing slash)
        $currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
        $scriptDir = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/\\');
        
        // Strip script directory prefix for comparison
        if ($scriptDir !== '' && str_starts_with($currentPath, $scriptDir)) {
            $currentPath = ltrim(substr($currentPath, strlen($scriptDir)), '/');
        }
        $currentPath = '/' . trim($currentPath, '/');
        $redirectPath = '/' . trim($path, '/');
        
        // Safety guard: prevent redirect to same path (indicates a logic error)
        if ($currentPath === $redirectPath) {
            // Log the call stack for debugging
            $logDir = __DIR__ . '/../../storage/logs';
            if (!is_dir($logDir)) {
                mkdir($logDir, 0755, true);
            }
            
            $trace = debug_backtrace(DEBUG_BACKTRACE_PROVIDE_OBJECT, 10);
            $logEntry = "[" . date('Y-m-d H:i:s') . "] Self-redirect detected\n";
            $logEntry .= "Current path: $currentPath\n";
            $logEntry .= "Redirect to: $redirectPath\n";
            $logEntry .= "Call stack:\n";
            
            foreach ($trace as $i => $frame) {
                $file = $frame['file'] ?? 'unknown';
                $line = $frame['line'] ?? '?';
                $function = $frame['function'] ?? 'unknown';
                $class = $frame['class'] ?? '';
                $type = $frame['type'] ?? '';
                $method = $class . $type . $function;
                $logEntry .= "  #$i $file($line) $method()\n";
            }
            $logEntry .= "\n";
            
            file_put_contents($logDir . '/redirect-errors.log', $logEntry, FILE_APPEND);
            
            http_response_code(500);
            die('Internal Error: Attempted redirect to same path: ' . htmlspecialchars($path) . 
                ' (logged to storage/logs/redirect-errors.log)');
        }
        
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

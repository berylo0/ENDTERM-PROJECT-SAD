<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Models\UserModel;

/**
 * Handles authentication: login form display, credential verification,
 * and session teardown on logout.
 *
 * REQ-6.1 – REQ-6.8
 */
class AuthController extends Controller
{
    /**
     * Map a role to its home path after login.
     */
    private function roleHome(string $role): string
    {
        // All roles now go to unified dashboard
        return '/dashboard';
    }

    /**
     * GET /login  — show the login form (or redirect if already authenticated).
     * POST /login — validate credentials and start the session.
     *
     * REQ-6.1, REQ-6.2, REQ-6.3, REQ-6.4, REQ-6.5, REQ-6.7
     */
    public function login(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        // ── GET ──────────────────────────────────────────────────────────────
        if (!$this->isPost()) {
            // Already authenticated → validate session user exists and redirect
            // (REQ-6.1, but only if the session is valid)
            if (!empty($_SESSION['user_id'])) {
                // Validate that the user still exists in the database
                $pdo       = Database::getInstance();
                $userModel = new UserModel($pdo);
                $user      = $userModel->findById((int) $_SESSION['user_id']);
                
                if ($user !== null && (bool) $user['is_active']) {
                    // Session is valid → redirect to dashboard
                    $this->redirect($this->roleHome($user['role']));
                    return;
                } else {
                    // Session user is invalid or inactive → destroy session and show form
                    session_destroy();
                    $_SESSION = [];
                }
            }

            $this->csrf_token();
            $this->render('auth/login', [], 'auth');
            return;
        }

        // ── POST ─────────────────────────────────────────────────────────────

        // 1. Verify CSRF token before touching any input (REQ-6.2, US-1.3 AC1)
        $this->csrf_verify();

        $email    = trim($_POST['email']    ?? '');
        $password = trim($_POST['password'] ?? '');

        // 2. Basic presence validation (REQ-6.3)
        if ($email === '' || $password === '') {
            $error = 'Email and password are required.';
            $this->render('auth/login', compact('error'), 'auth');
            return;
        }

        // 3-5. Look up the user by email (REQ-6.5)
        $pdo       = Database::getInstance();
        $userModel = new UserModel($pdo);
        $user      = $userModel->findByEmail($email);

        // 6. Verify password and active flag (REQ-6.6)
        if (
            $user !== null
            && password_verify($password, $user['password'])
            && (bool) $user['is_active']
        ) {
            // Successful login — populate session
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['role']      = $user['role'];

            // Rotate session ID to prevent fixation (REQ-6.7, design §7)
            session_regenerate_id(true);

            // Regenerate CSRF token for the new session (US-1.3 AC2)
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

            $this->redirect($this->roleHome($user['role']));
            return;
        }

        // 7. Generic failure message — no hint which field was wrong (REQ-6.4)
        $error = 'Invalid email or password.';
        $this->render('auth/login', compact('error'), 'auth');
    }

    /**
     * GET /logout — destroy the session and return to the login page.
     * Clears the session and cookie to ensure clean logout.
     *
     * REQ-6.8, US-1.1 AC4
     */
    public function logout(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        // Clear all session data
        $_SESSION = [];

        // Delete the session cookie
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        // Destroy the session on the server
        session_destroy();

        // Redirect to login (safe because session is destroyed)
        $this->redirect('/login');
    }
}

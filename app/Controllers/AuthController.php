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
        return match ($role) {
            'store_personnel' => '/sales/pos',
            'manager'         => '/products',
            'owner'           => '/products',
            default           => '/login',
        };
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
            // Already authenticated → send to role home (REQ-6.1)
            if (!empty($_SESSION['user_id'])) {
                $this->redirect($this->roleHome($_SESSION['role'] ?? ''));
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
     *
     * REQ-6.8, US-1.1 AC4
     */
    public function logout(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        session_destroy();
        $this->redirect('/login');
    }
}

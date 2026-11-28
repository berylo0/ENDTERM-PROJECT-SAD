<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;

/**
 * HomeController - Handles homepage and dashboard
 */
class HomeController extends Controller
{
    /**
     * Landing page (public, no auth required)
     */
    public function index(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        // If already logged in, go to dashboard
        if (!empty($_SESSION['user_id'])) {
            $this->redirect('/dashboard');
            return;
        }

        // Show landing page
        $this->render('home/index', [], 'landing');
    }

    /**
     * Dashboard (after login)
     */
    public function dashboard(): void
    {
        $this->requireRole(['store_personnel', 'manager', 'owner']);

        $userName = $_SESSION['user_name'] ?? 'User';
        $userRole = $_SESSION['role'] ?? 'user';

        $this->render('home/dashboard', [
            'userName' => $userName,
            'userRole' => $userRole
        ], 'main');
    }
}

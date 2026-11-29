<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Models\UserModel;

/**
 * User Management - Owner only
 */
class UserController extends Controller
{
    /**
     * GET /users - List all users (Owner only)
     */
    public function index(): void
    {
        $this->requireRole('owner');
        
        $pdo = Database::getInstance();
        $model = new UserModel($pdo);
        $users = $model->findAll();
        
        $this->render('users/index', [
            'pageTitle' => 'Users',
            'users' => $users,
        ], 'main');
    }
}

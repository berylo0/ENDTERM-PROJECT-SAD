<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= defined('APP_NAME') ? htmlspecialchars(APP_NAME, ENT_QUOTES, 'UTF-8') : 'App' ?></title>

    <!-- Bootstrap 5 CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
          crossorigin="anonymous">

    <!-- App stylesheet -->
    <link rel="stylesheet" href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/css/app.css">
    
    <style>
        body {
            background-color: #000000;
            color: #ffffff;
        }
        
        main {
            background-color: #000000;
        }
    </style>
    
    <style>
        /* Critical Dashboard Styling */
        .dashboard-container { background: #000 !important; color: #fff !important; }
        .dashboard-header { background: linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 100%) !important; border: 2px solid #FFD700 !important; padding: 40px !important; border-radius: 12px !important; }
        .dashboard-title { color: #FFD700 !important; font-size: 36px !important; font-weight: 900 !important; }
        .dashboard-subtitle { color: #666666 !important; font-size: 14px !important; }
        .dashboard-stats { display: grid !important; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)) !important; gap: 24px !important; margin-bottom: 40px !important; }
        .stat-card { background: linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 100%) !important; border: 2px solid #333333 !important; padding: 30px !important; border-radius: 12px !important; display: flex !important; align-items: center !important; gap: 20px !important; }
        .stat-card:hover { border-color: #FFD700 !important; box-shadow: 0 0 25px rgba(255, 215, 0, 0.3) !important; }
        .stat-icon { font-size: 48px !important; }
        .stat-value { color: #FFD700 !important; font-size: 36px !important; font-weight: 900 !important; }
        .stat-label { color: #666666 !important; font-size: 13px !important; }
        .section-title { color: #FFD700 !important; font-size: 28px !important; font-weight: 700 !important; margin-bottom: 24px !important; }
        .action-grid { display: grid !important; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)) !important; gap: 24px !important; }
        .action-card { background: linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 100%) !important; border: 2px solid #333333 !important; padding: 30px !important; border-radius: 12px !important; text-decoration: none !important; display: block !important; transition: all 0.3s !important; color: #fff !important; }
        .action-card:hover { border-color: #FFD700 !important; box-shadow: 0 0 30px rgba(255, 215, 0, 0.4) !important; transform: translateY(-8px) !important; }
        .action-icon { font-size: 56px !important; margin-bottom: 20px !important; }
        .action-card h3 { color: #fff !important; font-size: 22px !important; }
        .action-card p { color: #666 !important; font-size: 14px !important; }
        .action-arrow { color: #FFD700 !important; }
        .recent-list { background: linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 100%) !important; border: 2px solid #333333 !important; padding: 30px !important; border-radius: 12px !important; }
        .recent-item { display: flex !important; gap: 20px !important; padding: 20px 0 !important; border-bottom: 1px solid #333 !important; }
        .recent-content h4 { color: #fff !important; }
        .recent-content p { color: #666 !important; }
        .recent-time { color: #FFD700 !important; }
    </style>
    
    <style>
        /* Black, White & Yellow Navbar Override */
        .navbar {
            background: linear-gradient(135deg, #000000 0%, #1a1a1a 100%) !important;
            border-bottom: 3px solid #FFD700;
            box-shadow: 0 4px 20px rgba(255, 215, 0, 0.3);
        }
        
        .navbar-brand {
            color: #FFD700 !important;
            font-weight: 900;
            font-size: 24px;
            text-transform: uppercase;
            letter-spacing: 2px;
            text-shadow: 0 0 20px rgba(255, 215, 0, 0.5);
            transition: all 0.3s;
        }
        
        .navbar-brand:hover {
            transform: scale(1.05);
            text-shadow: 0 0 30px rgba(255, 215, 0, 0.8);
        }
        
        .nav-link {
            color: #ffffff !important;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 13px;
            letter-spacing: 1px;
            padding: 10px 20px !important;
            margin: 0 4px;
            border-radius: 8px;
            transition: all 0.3s;
            border: 2px solid transparent;
        }
        
        .nav-link:hover {
            color: #FFD700 !important;
            background: rgba(255, 215, 0, 0.1);
            border-color: #FFD700;
            transform: translateY(-2px);
        }
        
        .text-white {
            color: #FFD700 !important;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 13px;
            letter-spacing: 1px;
        }
        
        .badge {
            background-color: #FFD700 !important;
            color: #000000 !important;
            font-weight: 700;
            padding: 6px 12px;
            border-radius: 20px;
            text-transform: uppercase;
            font-size: 10px;
            letter-spacing: 0.5px;
        }
        
        .badge.bg-danger {
            background-color: #FF4444 !important;
            color: #ffffff !important;
        }
        
        .badge.bg-warning {
            background-color: #FFA500 !important;
            color: #000000 !important;
        }
        
        .btn-outline-light {
            border: 2px solid #FFD700 !important;
            color: #FFD700 !important;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 1px;
            transition: all 0.3s;
        }
        
        .btn-outline-light:hover {
            background-color: #FFD700 !important;
            color: #000000 !important;
            border-color: #FFD700 !important;
            box-shadow: 0 0 20px rgba(255, 215, 0, 0.5);
            transform: translateY(-2px);
        }
        
        .container {
            background-color: transparent;
        }
    </style>
</head>
<body>

<!-- ===== Navbar ===== -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">

        <!-- Brand / App name -->
        <a class="navbar-brand fw-semibold" href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/">
            🏍️ <?= defined('APP_NAME') ? htmlspecialchars(APP_NAME, ENT_QUOTES, 'UTF-8') : 'POS System' ?>
        </a>

        <!-- Mobile toggler -->
        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#mainNavbar"
                aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">

            <!-- Left nav links — conditionally shown by role -->
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">

                <?php if (!empty($_SESSION['role'])): ?>

                    <!-- All authenticated roles: Sales (POS) -->
                    <li class="nav-item">
                        <a class="nav-link" href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/sales/pos">
                            💰 Sales (POS)
                        </a>
                    </li>

                    <?php if (in_array($_SESSION['role'], ['manager', 'owner'], true)): ?>
                        <!-- Manager + Owner: Inventory, Products -->
                        <li class="nav-item">
                            <a class="nav-link" href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/inventory">
                                📦 Inventory
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/products">
                                🛍️ Products
                            </a>
                        </li>
                    <?php endif; ?>

                    <?php if ($_SESSION['role'] === 'owner'): ?>
                        <!-- Owner only: Users -->
                        <li class="nav-item">
                            <a class="nav-link" href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/users">
                                👥 Users
                            </a>
                        </li>
                    <?php endif; ?>

                <?php endif; ?>

            </ul><!-- /.navbar-nav -->

            <!-- Right side: user info + logout -->
            <?php if (!empty($_SESSION['user_name'])): ?>
            <div class="d-flex align-items-center gap-2">
                <span class="text-white">
                    <?= htmlspecialchars($_SESSION['user_name'], ENT_QUOTES, 'UTF-8') ?>
                </span>
                <?php if (!empty($_SESSION['role'])): ?>
                    <?php
                        $roleBadgeClass = match($_SESSION['role']) {
                            'owner'           => 'bg-danger',
                            'manager'         => 'bg-warning text-dark',
                            'store_personnel' => 'bg-secondary',
                            default           => 'bg-secondary',
                        };
                    ?>
                    <span class="badge <?= $roleBadgeClass ?>">
                        <?= htmlspecialchars(str_replace('_', ' ', $_SESSION['role']), ENT_QUOTES, 'UTF-8') ?>
                    </span>
                <?php endif; ?>
                <a class="btn btn-outline-light btn-sm"
                   href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/logout">
                    Logout
                </a>
            </div>
            <?php endif; ?>

        </div><!-- /.collapse -->
    </div><!-- /.container-fluid -->
</nav>
<!-- ===== /Navbar ===== -->

<!-- ===== Main content ===== -->
<main class="container mt-4">
    <?= $content ?>
</main>
<!-- ===== /Main content ===== -->

<!-- Bootstrap 5 Bundle (Popper included) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc4s9bIOgUxi8T/jzmE5sksLBpA4R6/X2DXj4p9ny/44"
        crossorigin="anonymous"></script>
</body>
</html>

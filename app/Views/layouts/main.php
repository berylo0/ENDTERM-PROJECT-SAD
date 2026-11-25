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
</head>
<body>

<!-- ===== Navbar ===== -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">

        <!-- Brand / App name -->
        <a class="navbar-brand fw-semibold" href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/">
            <?= defined('APP_NAME') ? htmlspecialchars(APP_NAME, ENT_QUOTES, 'UTF-8') : 'App' ?>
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
                            Sales (POS)
                        </a>
                    </li>

                    <?php if (in_array($_SESSION['role'], ['manager', 'owner'], true)): ?>
                        <!-- Manager + Owner: Inventory, Products -->
                        <li class="nav-item">
                            <a class="nav-link" href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/inventory">
                                Inventory
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/products">
                                Products
                            </a>
                        </li>
                    <?php endif; ?>

                    <?php if ($_SESSION['role'] === 'owner'): ?>
                        <!-- Owner only: Users -->
                        <li class="nav-item">
                            <a class="nav-link" href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/users">
                                Users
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
                        <?= htmlspecialchars($_SESSION['role'], ENT_QUOTES, 'UTF-8') ?>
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

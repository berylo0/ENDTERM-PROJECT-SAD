<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php 
        if (isset($pageTitle)) {
            echo htmlspecialchars($pageTitle, ENT_QUOTES) . ' · ';
        }
        echo htmlspecialchars(APP_NAME, ENT_QUOTES);
    ?></title>
    
    <!-- Design Tokens & Shell -->
    <link rel="stylesheet" href="<?= htmlspecialchars(asset('css/base/tokens.css'), ENT_QUOTES) ?>">
    <link rel="stylesheet" href="<?= htmlspecialchars(asset('css/layout/shell.css'), ENT_QUOTES) ?>">
</head>
<body>
    <!-- Header -->
    <?php partial('header'); ?>
    
    <!-- Main content -->
    <main class="page-container">
        <?= $content ?>
    </main>
    
    <!-- Footer -->
    <footer class="app-footer">
        © <?= date('Y') ?> <?= htmlspecialchars(APP_NAME, ENT_QUOTES) ?> · Endterm Project
    </footer>
</body>
</html>


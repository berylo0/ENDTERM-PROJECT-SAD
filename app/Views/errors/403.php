<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Access denied · <?= htmlspecialchars(APP_NAME, ENT_QUOTES) ?></title>
    <link rel="stylesheet" href="<?= htmlspecialchars(asset('css/base/tokens.css'), ENT_QUOTES) ?>">
    <link rel="stylesheet" href="<?= htmlspecialchars(asset('css/pages/errors.css'), ENT_QUOTES) ?>">
</head>
<body class="error-page">
    <div class="error-container">
        <div class="error-code">403</div>
        <h1 class="error-title">Access denied</h1>
        <p class="error-description">You don't have permission to access this page.</p>
        <a href="<?= htmlspecialchars(url('/dashboard'), ENT_QUOTES) ?>" class="error-btn">Back to dashboard</a>
    </div>
</body>
</html>

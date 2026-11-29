<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Not Found · <?= htmlspecialchars(APP_NAME, ENT_QUOTES) ?></title>
    <link rel="stylesheet" href="<?= htmlspecialchars(asset('css/base/tokens.css'), ENT_QUOTES) ?>">
    <link rel="stylesheet" href="<?= htmlspecialchars(asset('css/pages/errors.css'), ENT_QUOTES) ?>">
</head>
<body class="error-page">
    <div class="error-container">
        <div class="error-code">404</div>
        <h1 class="error-title">Page not found</h1>
        <p class="error-description">The page you're looking for doesn't exist or has been moved.</p>
        <a href="<?= htmlspecialchars(url('/'), ENT_QUOTES) ?>" class="error-btn">Back to home</a>
    </div>
</body>
</html>

<?php
/**
 * Login form view — rendered inside layouts/auth.php.
 */
$error ??= null;
?>

<?php if ($error !== null && $error !== ''): ?>
    <div class="alert alert-error" role="alert">
        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
    </div>
<?php endif; ?>

<form method="POST" action="<?= htmlspecialchars(url('/login'), ENT_QUOTES, 'UTF-8') ?>" class="login-form" novalidate>
    <input
        type="hidden"
        name="csrf_token"
        value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
    >

    <div class="form-group">
        <label for="email" class="form-label">Email Address</label>
        <input
            type="email"
            class="form-control"
            id="email"
            name="email"
            required
            autocomplete="email"
            placeholder="name@example.com"
            value="<?= htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
        >
    </div>

    <div class="form-group">
        <label for="password" class="form-label">Password</label>
        <input
            type="password"
            class="form-control"
            id="password"
            name="password"
            required
            autocomplete="current-password"
            placeholder="••••••••"
        >
    </div>

    <button type="submit" class="login-btn">
        Sign In
    </button>
</form>

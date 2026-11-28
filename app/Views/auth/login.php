<?php
/**
 * Login form view — rendered inside layouts/auth.php.
 */
$error = $error ?? null;
?>

<?php if ($error !== null && $error !== ''): ?>
    <div class="alert" role="alert">
        🚫 <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
    </div>
<?php endif; ?>

<form method="POST" action="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/login" class="login-form" novalidate>
    <input
        type="hidden"
        name="csrf_token"
        value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
    >

    <div class="form-group">
        <label for="email" class="form-label">📧 Email Address</label>
        <input
            type="email"
            class="form-control"
            id="email"
            name="email"
            required
            autocomplete="email"
            placeholder="Enter your email"
            value="<?= htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
        >
    </div>

    <div class="form-group">
        <label for="password" class="form-label">🔒 Password</label>
        <input
            type="password"
            class="form-control"
            id="password"
            name="password"
            required
            autocomplete="current-password"
            placeholder="Enter your password"
        >
    </div>

    <button type="submit" class="login-btn">
        Login to Dashboard
    </button>
</form>

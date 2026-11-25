<?php
/**
 * Login form view — rendered inside layouts/auth.php.
 *
 * Variables injected by AuthController::login() via Controller::render():
 *   string|null $error   — validation / auth failure message (optional)
 *
 * Task 10 — US-1.1 AC1, US-1.3 AC1
 */

// $error may be absent when this view is rendered on a fresh GET request.
$error = $error ?? null;
?>

<h4 class="card-title text-center mb-4">
    <?= htmlspecialchars(APP_NAME, ENT_QUOTES, 'UTF-8') ?>
</h4>

<?php if ($error !== null && $error !== ''): ?>
    <div class="alert alert-danger" role="alert">
        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
    </div>
<?php endif; ?>

<form method="POST" action="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/login" novalidate>
    <input
        type="hidden"
        name="csrf_token"
        value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
    >

    <div class="mb-3">
        <label for="email" class="form-label">Email address</label>
        <input
            type="email"
            class="form-control"
            id="email"
            name="email"
            required
            autocomplete="email"
            value="<?= htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
        >
    </div>

    <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input
            type="password"
            class="form-control"
            id="password"
            name="password"
            required
            autocomplete="current-password"
        >
    </div>

    <button type="submit" class="btn btn-primary w-100">Login</button>
</form>

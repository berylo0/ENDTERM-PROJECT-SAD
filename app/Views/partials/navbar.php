<?php
/**
 * Shared Navbar Component
 * Used across all pages (landing, dashboard, etc.)
 */
?>
<nav class="landing-navbar">
    <div class="navbar-container">
        <a href="<?= htmlspecialchars(url('/'), ENT_QUOTES, 'UTF-8') ?>" class="navbar-brand">
            <div class="navbar-logo">M</div>
            <span>MotoParts POS</span>
        </a>
        <a href="<?= htmlspecialchars(url('/login'), ENT_QUOTES, 'UTF-8') ?>" class="navbar-signin">Sign in</a>
    </div>
</nav>

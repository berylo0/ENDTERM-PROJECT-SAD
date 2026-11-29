<?php
// Header partial - sticky top navigation
// Requires $userName and $userRole in context (set by middleware or layout)
$userName = $_SESSION['user_name'] ?? 'User';
$userRole = $_SESSION['role'] ?? '';
$userInitials = strtoupper(substr(explode(' ', $userName)[0], 0, 1) . (isset(explode(' ', $userName)[1]) ? substr(explode(' ', $userName)[1], 0, 1) : ''));

// Determine which nav items to show based on role
$navItems = [];
if (!empty($userRole)) {
    $navItems = [
        'dashboard' => ['label' => 'Dashboard', 'url' => '/dashboard'],
        'pos' => ['label' => 'POS', 'url' => '/pos'],
        'inventory' => ['label' => 'Inventory', 'url' => '/inventory'],
        'products' => ['label' => 'Products', 'url' => '/products'],
    ];
    
    if ($userRole === 'manager' || $userRole === 'owner') {
        $navItems['accounting'] = ['label' => 'Accounting', 'url' => '/accounting'];
    }
    
    if ($userRole === 'owner') {
        $navItems['users'] = ['label' => 'Users', 'url' => '/users'];
    }
}

// Get current path for active indicator using prefix matching on first segment
$currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$currentPath = str_replace(dirname($_SERVER['SCRIPT_NAME']), '', $currentPath);
$currentPath = ltrim($currentPath, '/');

// Extract first segment for prefix matching
$firstSegment = '';
if (!empty($currentPath)) {
    $segments = explode('/', $currentPath);
    $firstSegment = $segments[0];
}
?>
<header>
    <div class="header-inner">
        <!-- Brand (left column) -->
        <a href="<?= htmlspecialchars(url('/'), ENT_QUOTES) ?>" class="header-brand">
            <div class="header-mark">C</div>
            <span class="header-wordmark"><?= htmlspecialchars(APP_NAME, ENT_QUOTES) ?></span>
        </a>
        
        <!-- Nav (center column) - centered pill track -->
        <?php if (!empty($navItems)): ?>
        <div class="header-nav-track">
            <nav class="header-nav">
                <?php foreach ($navItems as $key => $item): ?>
                    <?php 
                    // Extract first segment from nav URL and compare with current first segment
                    $navUrl = ltrim($item['url'], '/');
                    $navSegment = explode('/', $navUrl)[0];
                    $isActive = $navSegment === $firstSegment;
                    ?>
                <li class="header-nav-item">
                    <a href="<?= htmlspecialchars(url($item['url']), ENT_QUOTES) ?>" 
                       class="header-nav-link <?= $isActive ? 'active' : '' ?>"
                       <?= $isActive ? 'aria-current="page"' : '' ?>>
                        <?= htmlspecialchars($item['label'], ENT_QUOTES) ?>
                    </a>
                </li>
                <?php endforeach; ?>
            </nav>
            <div class="header-nav-indicator"></div>
        </div>
        <?php endif; ?>
        
        <!-- Account (right column) -->
        <div class="header-account">
            <div class="header-account-info" role="button" tabindex="0" aria-expanded="false">
                <div>
                    <div class="header-account-name"><?= htmlspecialchars($userName, ENT_QUOTES) ?></div>
                    <div class="header-account-role"><?= htmlspecialchars(ucfirst($userRole), ENT_QUOTES) ?></div>
                </div>
                <div class="header-avatar"><?= htmlspecialchars($userInitials, ENT_QUOTES) ?></div>
            </div>
            
            <!-- Dropdown menu -->
            <div class="header-dropdown" id="accountDropdown">
                <a href="<?= htmlspecialchars(url('/logout'), ENT_QUOTES) ?>" class="header-dropdown-item">
                    Sign out
                </a>
            </div>
            
            <!-- Menu toggle (mobile) -->
            <button class="header-menu" id="menuToggle" aria-label="Toggle menu" aria-expanded="false">
                <?php echo icon('menu', 20); ?>
            </button>
        </div>
    </div>
    
    <!-- Mobile nav panel -->
    <?php if (!empty($navItems)): ?>
    <div class="header-mobile-panel">
        <?php foreach ($navItems as $key => $item): ?>
            <?php 
            // Extract first segment from nav URL and compare with current first segment
            $navUrl = ltrim($item['url'], '/');
            $navSegment = explode('/', $navUrl)[0];
            $isActive = $navSegment === $firstSegment;
            ?>
        <a href="<?= htmlspecialchars(url($item['url']), ENT_QUOTES) ?>" 
           class="<?= $isActive ? 'active' : '' ?>"
           <?= $isActive ? 'aria-current="page"' : '' ?>>
            <?= htmlspecialchars($item['label'], ENT_QUOTES) ?>
        </a>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</header>

<script src="<?= htmlspecialchars(asset('js/header.js'), ENT_QUOTES) ?>"></script>

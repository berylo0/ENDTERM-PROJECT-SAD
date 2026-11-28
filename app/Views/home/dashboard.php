<!-- Dashboard -->
<div class="dashboard-container">
    <div class="dashboard-header">
        <div class="header-content">
            <h1 class="dashboard-title">Welcome Back, <?= htmlspecialchars($userName ?? 'User', ENT_QUOTES, 'UTF-8') ?>! 👋</h1>
            <p class="dashboard-subtitle">Role: <?= htmlspecialchars(ucwords(str_replace('_', ' ', $userRole ?? 'user')), ENT_QUOTES, 'UTF-8') ?></p>
        </div>
    </div>

    <div class="dashboard-stats">
        <div class="stat-card">
            <div class="stat-icon">📦</div>
            <div class="stat-content">
                <h3 class="stat-value">25</h3>
                <p class="stat-label">Products in Inventory</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">⚠️</div>
            <div class="stat-content">
                <h3 class="stat-value">3</h3>
                <p class="stat-label">Low Stock Items</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">🛢️</div>
            <div class="stat-content">
                <h3 class="stat-value">9</h3>
                <p class="stat-label">Product Categories</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">✅</div>
            <div class="stat-content">
                <h3 class="stat-value">Active</h3>
                <p class="stat-label">System Status</p>
            </div>
        </div>
    </div>

    <div class="dashboard-actions">
        <h2 class="section-title">Quick Actions</h2>
        
        <div class="action-grid">
            <?php if (in_array($userRole ?? '', ['manager', 'owner'])): ?>
            <a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/inventory" class="action-card">
                <div class="action-icon">📦</div>
                <h3>Manage Inventory</h3>
                <p>View and update product stock levels</p>
                <span class="action-arrow">→</span>
            </a>
            <?php endif; ?>

            <a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/sales/pos" class="action-card">
                <div class="action-icon">💰</div>
                <h3>Point of Sale</h3>
                <p>Process customer transactions</p>
                <span class="action-arrow">→</span>
            </a>

            <?php if (in_array($userRole ?? '', ['manager', 'owner'])): ?>
            <a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/inventory?category=engine_oil" class="action-card">
                <div class="action-icon">🛢️</div>
                <h3>Engine Oils</h3>
                <p>Browse engine oil products</p>
                <span class="action-arrow">→</span>
            </a>

            <a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/inventory?category=tires" class="action-card">
                <div class="action-icon">🏍️</div>
                <h3>Tires</h3>
                <p>Browse tire products</p>
                <span class="action-arrow">→</span>
            </a>
            <?php endif; ?>

            <?php if (($userRole ?? '') === 'owner'): ?>
            <a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/users" class="action-card">
                <div class="action-icon">👥</div>
                <h3>User Management</h3>
                <p>Manage system users</p>
                <span class="action-arrow">→</span>
            </a>
            <?php endif; ?>
        </div>
    </div>

    <?php if (in_array($userRole ?? '', ['manager', 'owner'])): ?>
    <div class="dashboard-recent">
        <h2 class="section-title">Recent Updates</h2>
        
        <div class="recent-list">
            <div class="recent-item">
                <div class="recent-icon">✅</div>
                <div class="recent-content">
                    <h4>Inventory System Activated</h4>
                    <p>25 motorcycle parts loaded and ready</p>
                    <span class="recent-time">Just now</span>
                </div>
            </div>

            <div class="recent-item">
                <div class="recent-icon">📊</div>
                <div class="recent-content">
                    <h4>Categories Configured</h4>
                    <p>9 product categories available</p>
                    <span class="recent-time">Just now</span>
                </div>
            </div>

            <div class="recent-item">
                <div class="recent-icon">⚠️</div>
                <div class="recent-content">
                    <h4>Low Stock Alert</h4>
                    <p>Some items need restocking</p>
                    <span class="recent-time">Today</span>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

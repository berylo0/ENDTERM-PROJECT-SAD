<?php
// Determine greeting based on time
$hour = (int)date('H');
if ($hour < 12) {
    $greeting = 'Good morning';
} elseif ($hour < 18) {
    $greeting = 'Good afternoon';
} else {
    $greeting = 'Good evening';
}

// Get first name
$firstName = explode(' ', $userName ?? 'User')[0];

// Get today's date in readable format
$todayDate = date('l, F j, Y');
?>

<link rel="stylesheet" href="<?= htmlspecialchars(asset('css/pages/dashboard.css'), ENT_QUOTES) ?>">

<div class="page-header">
    <div class="page-header-left">
        <div class="dashboard-greeting">
            <h1 class="page-header-title" style="margin: 0;"><?= htmlspecialchars($greeting, ENT_QUOTES) ?>, <?= htmlspecialchars($firstName, ENT_QUOTES) ?></h1>
        </div>
        <p class="dashboard-date"><?= htmlspecialchars($todayDate, ENT_QUOTES) ?></p>
    </div>
    <div class="page-header-right">
        <?php if (in_array($userRole, ['manager', 'owner'])): ?>
        <a href="<?= htmlspecialchars(url('/products/create'), ENT_QUOTES) ?>" class="btn btn-primary">Add product</a>
        <a href="<?= htmlspecialchars(url('/inventory/adjust'), ENT_QUOTES) ?>" class="btn btn-secondary">Adjust stock</a>
        <?php endif; ?>
        <?php if ($userRole === 'owner'): ?>
        <a href="<?= htmlspecialchars(url('/users'), ENT_QUOTES) ?>" class="btn btn-secondary">Manage users</a>
        <?php endif; ?>
    </div>
</div>

<!-- Stat Cards -->
<div class="stat-grid">
    <?php
    $stats = $stats ?? [];
    $statDefinitions = [
        [
            'label' => 'Total products',
            'value' => $stats['total_products'] ?? 0,
            'icon' => 'package',
            'accent' => false,
        ],
        [
            'label' => 'Units in stock',
            'value' => $stats['total_units'] ?? 0,
            'icon' => 'inventory',
            'accent' => false,
        ],
        [
            'label' => 'Low stock items',
            'value' => $stats['low_stock_count'] ?? 0,
            'icon' => 'alert',
            'accent' => ($stats['low_stock_count'] ?? 0) > 0,
        ],
        [
            'label' => 'Inventory value',
            'value' => '₱' . number_format($stats['inventory_value'] ?? 0, 2),
            'icon' => 'accounting',
            'accent' => false,
        ],
    ];
    
    foreach ($statDefinitions as $stat):
    ?>
    <div class="stat-card">
        <div class="stat-card-icon">
            <?php echo icon($stat['icon'], 20); ?>
        </div>
        <div class="stat-label"><?= htmlspecialchars($stat['label'], ENT_QUOTES) ?></div>
        <div class="stat-value <?= $stat['accent'] ? 'accent' : '' ?>">
            <?= is_numeric($stat['value']) && strpos($stat['label'], 'Value') === false 
                ? htmlspecialchars((string)(int)$stat['value'], ENT_QUOTES) 
                : htmlspecialchars($stat['value'], ENT_QUOTES) 
            ?>
        </div>
        <?php if ($stat['label'] === 'Low stock items' && ($stats['low_stock_count'] ?? 0) > 0): ?>
        <div class="stat-subtext">Items need restocking</div>
        <?php elseif ($stat['label'] === 'Total products'): ?>
        <div class="stat-subtext">Active products</div>
        <?php endif; ?>
    </div>
    <?php endforeach; ?>
</div>

<!-- Two-column sections: Low Stock Alerts + Recent Activity -->
<div class="dashboard-sections">
    <!-- Low Stock Alerts -->
    <div class="dashboard-section">
        <div class="dashboard-section-title">
            <?php echo icon('alert', 18); ?>
            Low stock alerts
        </div>
        
        <?php if (isset($lowStockItems) && count($lowStockItems) > 0): ?>
        <div class="alert-list">
            <?php foreach (array_slice($lowStockItems, 0, 6) as $item): ?>
            <div class="alert-item">
                <div>
                    <div class="alert-item-name"><?= htmlspecialchars($item['name'], ENT_QUOTES) ?></div>
                    <div class="alert-item-levels">
                        Stock: <?= (int)$item['stock'] ?> / Reorder at: <?= (int)$item['reorder_level'] ?>
                    </div>
                    <div class="alert-progress">
                        <div class="alert-progress-bar <?= (int)$item['stock'] === 0 ? 'critical' : '' ?>"
                             style="width: <?= min(100, ((int)$item['stock'] / max(1, (int)$item['reorder_level'])) * 100) ?>%"></div>
                    </div>
                </div>
                <a href="<?= htmlspecialchars(url('/inventory/adjust/' . $item['id']), ENT_QUOTES) ?>" class="alert-action">
                    Restock
                </a>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="empty-activity">
            <div class="empty-activity-title">All stocked up</div>
            <div class="empty-activity-text">No low stock alerts at this time</div>
        </div>
        <?php endif; ?>
    </div>
    
    <!-- Recent Activity -->
    <div class="dashboard-section">
        <div class="dashboard-section-title">
            <?php echo icon('check', 18); ?>
            Recent activity
        </div>
        
        <?php if (isset($recentActivity) && count($recentActivity) > 0): ?>
        <div class="activity-list">
            <?php foreach (array_slice($recentActivity, 0, 5) as $activity): ?>
            <div class="activity-item">
                <div class="activity-icon">
                    <?php 
                    $icon = match($activity['type'] ?? 'stock') {
                        'adjustment' => 'inventory',
                        'sale' => 'pos',
                        default => 'check',
                    };
                    echo icon($icon, 16);
                    ?>
                </div>
                <div class="activity-content">
                    <div class="activity-title"><?= htmlspecialchars($activity['title'] ?? 'Stock updated', ENT_QUOTES) ?></div>
                    <div class="activity-description"><?= htmlspecialchars($activity['description'] ?? '', ENT_QUOTES) ?></div>
                    <div class="activity-time"><?= htmlspecialchars($activity['timestamp'] ?? 'Recently', ENT_QUOTES) ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="empty-activity">
            <div class="empty-activity-title">No activity yet</div>
            <div class="empty-activity-text">Recent updates will appear here</div>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Quick Actions -->
<div>
    <h2 class="page-header-title" style="margin-bottom: var(--space-lg); margin-top: 0;">Quick actions</h2>
    <div class="quick-actions-grid">
        <?php
        $quickActions = [];
        
        if (in_array($userRole, ['store_personnel', 'manager', 'owner'])) {
            $quickActions[] = [
                'label' => 'Point of Sale',
                'description' => 'Start a new transaction',
                'url' => '/pos',
                'icon' => 'pos',
            ];
        }
        
        if (in_array($userRole, ['manager', 'owner'])) {
            $quickActions[] = [
                'label' => 'Manage Inventory',
                'description' => 'View and adjust stock',
                'url' => '/inventory',
                'icon' => 'inventory',
            ];
            $quickActions[] = [
                'label' => 'Manage Products',
                'description' => 'Add or edit products',
                'url' => '/products',
                'icon' => 'products',
            ];
            $quickActions[] = [
                'label' => 'Accounting',
                'description' => 'View financial reports',
                'url' => '/accounting',
                'icon' => 'accounting',
            ];
        }
        
        if ($userRole === 'owner') {
            $quickActions[] = [
                'label' => 'Manage Users',
                'description' => 'Manage staff accounts',
                'url' => '/users',
                'icon' => 'users',
            ];
        }
        
        foreach ($quickActions as $action):
        ?>
        <a href="<?= htmlspecialchars(url($action['url']), ENT_QUOTES) ?>" class="quick-action-card">
            <div class="quick-action-icon">
                <?php echo icon($action['icon'], 22); ?>
            </div>
            <div class="quick-action-title"><?= htmlspecialchars($action['label'], ENT_QUOTES) ?></div>
            <div class="quick-action-description"><?= htmlspecialchars($action['description'], ENT_QUOTES) ?></div>
            <div class="quick-action-arrow">→</div>
        </a>
        <?php endforeach; ?>
    </div>
</div>

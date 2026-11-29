<div>
    <div class="page-header">
        <div class="page-header-left">
            <h1 class="page-header-title">Users</h1>
            <p class="page-header-description">Manage staff accounts and permissions.</p>
        </div>
        <div class="page-header-right">
            <button class="btn btn-primary">Add user</button>
        </div>
    </div>
    
    <?php if (empty($users)): ?>
    <div class="empty-state">
        <div class="empty-title">No users found</div>
        <p class="empty-description">There are no users in the system yet.</p>
    </div>
    <?php else: ?>
    <div style="overflow-x: auto;">
        <table class="table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th style="text-align: center; width: 100px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($user['username'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td>
                        <span class="badge-status">
                            <?= htmlspecialchars(ucfirst(str_replace('_', ' ', $user['role'])), ENT_QUOTES, 'UTF-8') ?>
                        </span>
                    </td>
                    <td>
                        <?php if ((int)$user['status'] === 1): ?>
                            <span class="badge badge-success">
                                <span class="badge-dot" style="background: #90ee90;"></span>
                                Active
                            </span>
                        <?php else: ?>
                            <span class="badge badge-warning">
                                <span class="badge-dot" style="background: #ffb347;"></span>
                                Inactive
                            </span>
                        <?php endif; ?>
                    </td>
                    <td class="table-actions">
                        <button class="btn btn-icon" title="Edit user" aria-label="Edit user">
                            <?php echo icon('edit', 16); ?>
                        </button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

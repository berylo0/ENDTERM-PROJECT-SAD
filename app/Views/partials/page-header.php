<?php
/**
 * Page header partial - shows title, description, and action buttons
 * Usage: partial('page-header', [
 *     'title' => 'Page Title',
 *     'description' => 'Short description',
 *     'actions' => [ ... buttons ... ]
 * ])
 */
?>
<div class="page-header">
    <div class="page-header-left">
        <?php if (isset($title)): ?>
        <h1 class="page-title"><?= htmlspecialchars($title, ENT_QUOTES) ?></h1>
        <?php endif; ?>
        <?php if (isset($description)): ?>
        <p class="page-description"><?= htmlspecialchars($description, ENT_QUOTES) ?></p>
        <?php endif; ?>
    </div>
    <?php if (isset($actions) && !empty($actions)): ?>
    <div class="page-header-right">
        <?= $actions ?>
    </div>
    <?php endif; ?>
</div>

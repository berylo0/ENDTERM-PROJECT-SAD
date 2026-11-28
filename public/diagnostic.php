<?php

declare(strict_types=1);

session_start();

// Auto-derived base URL
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host   = $_SERVER['HTTP_HOST'] ?? 'localhost';
$dir    = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? '/'), '/\\');
$baseUrl = $scheme . '://' . $host . $dir;

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Diagnostic</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/css/app.css">
    <style>
        body {
            background: #000 !important;
            color: #fff !important;
        }
        .card {
            background: #1a1a1a !important;
            border: 2px solid #FFD700 !important;
            color: #fff !important;
        }
        h1, h2, h3 { color: #FFD700 !important; }
        .success { color: #00ff00; }
        .error { color: #ff4444; }
        pre {
            background: #0a0a0a;
            border: 1px solid #333;
            padding: 15px;
            border-radius: 8px;
            overflow-x: auto;
        }
    </style>
</head>
<body>
<div class="container mt-5">
    <div class="row">
        <div class="col-lg-10 offset-lg-1">
            <h1>🔧 System Diagnostic Report</h1>
            <hr style="border-color: #FFD700;">
            
            <div class="card mb-4">
                <div class="card-body">
                    <h2>Base URL Configuration</h2>
                    <pre>BASE_URL = <?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?></pre>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <h2>CSS File Check</h2>
                    <?php
                        $cssPath = __DIR__ . '/css/app.css';
                        if (file_exists($cssPath)) {
                            $size = filesize($cssPath);
                            echo "<p class='success'>✅ CSS file exists: app.css</p>";
                            echo "<p>File size: " . number_format($size) . " bytes</p>";
                            echo "<p>CSS URL: <code>" . htmlspecialchars($baseUrl . '/css/app.css', ENT_QUOTES, 'UTF-8') . "</code></p>";
                        } else {
                            echo "<p class='error'>❌ CSS file NOT found at: " . htmlspecialchars($cssPath, ENT_QUOTES, 'UTF-8') . "</p>";
                        }
                    ?>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <h2>Layout Files Check</h2>
                    <?php
                        $layouts = ['main.php', 'landing.php', 'auth.php'];
                        $layoutDir = __DIR__ . '/../app/Views/layouts/';
                        foreach ($layouts as $layout) {
                            $path = $layoutDir . $layout;
                            if (file_exists($path)) {
                                echo "<p class='success'>✅ " . $layout . " exists</p>";
                            } else {
                                echo "<p class='error'>❌ " . $layout . " NOT found</p>";
                            }
                        }
                    ?>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <h2>Session & Auth Check</h2>
                    <?php
                        if (!empty($_SESSION['user_id'])) {
                            echo "<p class='success'>✅ User logged in as: " . htmlspecialchars($_SESSION['user_name'] ?? 'Unknown', ENT_QUOTES, 'UTF-8') . "</p>";
                            echo "<p>Role: " . htmlspecialchars($_SESSION['role'] ?? 'Unknown', ENT_QUOTES, 'UTF-8') . "</p>";
                        } else {
                            echo "<p>⚠️ Not logged in (this is normal for landing page)</p>";
                        }
                    ?>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <h2>Test Links</h2>
                    <ul>
                        <li><a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/">Home / Landing Page</a></li>
                        <li><a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/login">Login Page</a></li>
                        <li><a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/dashboard">Dashboard (requires login)</a></li>
                    </ul>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <h2>Theme Test</h2>
                    <p>If you see a <strong style="color: #FFD700;">YELLOW TEXT</strong> and <strong style="border: 2px solid #FFD700; padding: 5px;">YELLOW BORDER</strong>, the styling is working!</p>
                    <div style="background: #1a1a1a; border: 2px solid #FFD700; padding: 20px; border-radius: 8px; margin-top: 15px;">
                        <p style="color: #FFD700; font-weight: bold;">This should have a yellow border and yellow text</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>

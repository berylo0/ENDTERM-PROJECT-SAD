<?php

declare(strict_types=1);

session_start();

// Test to verify routing and BASE_URL are working correctly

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
    <title>Routing & Asset Test</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
        body {
            background: #000 !important;
            color: #fff !important;
            padding: 40px 20px;
        }
        .card {
            background: #1a1a1a !important;
            border: 2px solid #FFD700 !important;
            color: #fff !important;
            margin-bottom: 20px;
        }
        h1, h2 { color: #FFD700 !important; }
        code {
            background: #0a0a0a;
            color: #FFD700;
            padding: 2px 6px;
            border-radius: 4px;
        }
        .success { color: #00ff00; }
        .error { color: #ff4444; }
        .warning { color: #FFA500; }
        pre {
            background: #0a0a0a;
            color: #00ff00;
            padding: 15px;
            border-radius: 8px;
            overflow-x: auto;
        }
        .test-section {
            margin: 20px 0;
            padding: 15px;
            border: 1px solid #333;
            border-radius: 8px;
        }
        a {
            color: #FFD700;
            text-decoration: underline;
        }
        a:hover {
            color: #FFC700;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>🧪 Routing & Asset Configuration Test</h1>
    <hr style="border-color: #FFD700;">

    <!-- Server Environment -->
    <div class="card">
        <div class="card-header" style="background: #0a0a0a; border-color: #FFD700;">
            <h2 style="margin: 0; color: #FFD700;">Server Environment</h2>
        </div>
        <div class="card-body">
            <table class="table table-dark table-sm">
                <tr>
                    <td><code>HTTP_HOST</code></td>
                    <td><?= htmlspecialchars($_SERVER['HTTP_HOST'] ?? 'N/A', ENT_QUOTES, 'UTF-8') ?></td>
                </tr>
                <tr>
                    <td><code>REQUEST_URI</code></td>
                    <td><code><?= htmlspecialchars($_SERVER['REQUEST_URI'] ?? 'N/A', ENT_QUOTES, 'UTF-8') ?></code></td>
                </tr>
                <tr>
                    <td><code>SCRIPT_NAME</code></td>
                    <td><code><?= htmlspecialchars($_SERVER['SCRIPT_NAME'] ?? 'N/A', ENT_QUOTES, 'UTF-8') ?></code></td>
                </tr>
                <tr>
                    <td><code>SCRIPT_FILENAME</code></td>
                    <td><code><?= htmlspecialchars($_SERVER['SCRIPT_FILENAME'] ?? 'N/A', ENT_QUOTES, 'UTF-8') ?></code></td>
                </tr>
            </table>
        </div>
    </div>

    <!-- BASE_URL Calculation -->
    <div class="card">
        <div class="card-header" style="background: #0a0a0a; border-color: #FFD700;">
            <h2 style="margin: 0; color: #FFD700;">BASE_URL Calculation</h2>
        </div>
        <div class="card-body">
            <?php
                $scriptDir = trim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/\\');
                echo "<p><code>Scheme:</code> <strong>$scheme</strong></p>";
                echo "<p><code>Host:</code> <strong>$host</strong></p>";
                echo "<p><code>Script Dir:</code> <strong>$scriptDir</strong></p>";
                echo "<p><code>BASE_URL:</code> <strong style='color: #FFD700;'>$baseUrl</strong></p>";
            ?>
        </div>
    </div>

    <!-- CSS File Check -->
    <div class="card">
        <div class="card-header" style="background: #0a0a0a; border-color: #FFD700;">
            <h2 style="margin: 0; color: #FFD700;">CSS File Check</h2>
        </div>
        <div class="card-body">
            <?php
                $cssPath = __DIR__ . '/css/app.css';
                $cssUrl = $baseUrl . '/css/app.css';
                
                if (file_exists($cssPath)) {
                    $size = filesize($cssPath);
                    echo "<p class='success'>✅ CSS file exists at: <code>$cssPath</code></p>";
                    echo "<p>File size: <strong>" . number_format($size) . " bytes</strong></p>";
                    echo "<p>CSS URL: <code>$cssUrl</code></p>";
                } else {
                    echo "<p class='error'>❌ CSS file NOT found at: <code>$cssPath</code></p>";
                }
            ?>
        </div>
    </div>

    <!-- Router Test -->
    <div class="card">
        <div class="card-header" style="background: #0a0a0a; border-color: #FFD700;">
            <h2 style="margin: 0; color: #FFD700;">Router Routing Tests</h2>
        </div>
        <div class="card-body">
            <p>Test these routes in your browser:</p>
            <table class="table table-dark table-sm">
                <thead>
                    <tr style="color: #FFD700;">
                        <th>Route</th>
                        <th>Expected Controller</th>
                        <th>Link</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><code>/</code></td>
                        <td>HomeController::index() (landing page)</td>
                        <td><a href="<?= htmlspecialchars($baseUrl . '/', ENT_QUOTES, 'UTF-8') ?>" target="_blank">Test →</a></td>
                    </tr>
                    <tr>
                        <td><code>/login</code></td>
                        <td>AuthController::login()</td>
                        <td><a href="<?= htmlspecialchars($baseUrl . '/login', ENT_QUOTES, 'UTF-8') ?>" target="_blank">Test →</a></td>
                    </tr>
                    <tr>
                        <td><code>/dashboard</code></td>
                        <td>HomeController::dashboard()</td>
                        <td><a href="<?= htmlspecialchars($baseUrl . '/dashboard', ENT_QUOTES, 'UTF-8') ?>" target="_blank">Test →</a></td>
                    </tr>
                    <tr>
                        <td><code>/inventory</code></td>
                        <td>InventoryController::index()</td>
                        <td><a href="<?= htmlspecialchars($baseUrl . '/inventory', ENT_QUOTES, 'UTF-8') ?>" target="_blank">Test →</a></td>
                    </tr>
                    <tr>
                        <td><code>/products</code></td>
                        <td>ProductController::index()</td>
                        <td><a href="<?= htmlspecialchars($baseUrl . '/products', ENT_QUOTES, 'UTF-8') ?>" target="_blank">Test →</a></td>
                    </tr>
                    <tr>
                        <td><code>/sales/pos</code></td>
                        <td>SaleController::pos()</td>
                        <td><a href="<?= htmlspecialchars($baseUrl . '/sales/pos', ENT_QUOTES, 'UTF-8') ?>" target="_blank">Test →</a></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Direct Access Prevention -->
    <div class="card">
        <div class="card-header" style="background: #0a0a0a; border-color: #FFD700;">
            <h2 style="margin: 0; color: #FFD700;">Direct Access Prevention</h2>
        </div>
        <div class="card-body">
            <p>These should be blocked (403 Forbidden):</p>
            <ul>
                <li><code>/app/Controllers/HomeController.php</code> - Should show 403</li>
                <li><code>/config/config.php</code> - Should show 403</li>
                <li><code>/database/schema.sql</code> - Should show 403</li>
                <li><code>/tests/RouterBugTest.php</code> - Should show 403</li>
            </ul>
        </div>
    </div>

    <!-- Configuration Summary -->
    <div class="card">
        <div class="card-header" style="background: #0a0a0a; border-color: #FFD700;">
            <h2 style="margin: 0; color: #FFD700;">Configuration Summary</h2>
        </div>
        <div class="card-body">
            <?php
                $issues = [];
                $good = [];

                // Check BASE_URL format
                if (strpos($baseUrl, '/ENDTERM-PROJECT-SAD/public') !== false) {
                    $good[] = "✅ BASE_URL contains correct folder path (hyphens, not underscores)";
                } else {
                    $issues[] = "⚠️ BASE_URL doesn't match expected path";
                }

                // Check CSS file exists
                if (file_exists(__DIR__ . '/css/app.css')) {
                    $good[] = "✅ CSS file exists";
                } else {
                    $issues[] = "❌ CSS file not found";
                }

                // Check RewriteBase in .htaccess
                if (file_exists(__DIR__ . '/.htaccess')) {
                    $htaccess = file_get_contents(__DIR__ . '/.htaccess');
                    if (strpos($htaccess, '/ENDTERM-PROJECT-SAD/public') !== false) {
                        $good[] = "✅ .htaccess RewriteBase is correct";
                    } else {
                        $issues[] = "⚠️ .htaccess RewriteBase may need adjustment";
                    }
                } else {
                    $issues[] = "❌ .htaccess file not found";
                }

                // Display results
                foreach ($good as $item) {
                    echo "<p class='success'>$item</p>";
                }

                foreach ($issues as $item) {
                    echo "<p class='warning'>$item</p>";
                }

                if (empty($issues)) {
                    echo "<p style='color: #00ff00; font-weight: bold; margin-top: 10px;'>✅ All checks passed!</p>";
                }
            ?>
        </div>
    </div>

</div>

</body>
</html>

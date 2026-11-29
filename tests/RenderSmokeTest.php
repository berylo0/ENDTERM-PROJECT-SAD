<?php

/**
 * RenderSmokeTest.php
 * 
 * Basic smoke test to verify:
 * 1. All helpers are loaded
 * 2. All functions used in views are defined
 * 3. No fatal errors when rendering key pages
 */

declare(strict_types=1);

// Simulate request context
$_SERVER['REQUEST_URI'] = '/';
$_SERVER['REQUEST_METHOD'] = 'GET';
$_SERVER['SCRIPT_NAME'] = '/public/index.php';
$_SERVER['HTTP_HOST'] = 'localhost';
$_SERVER['HTTPS'] = 'off';

session_start();

// Load bootstrap
require __DIR__ . '/../public/index.php';

echo "✓ Bootstrap loaded successfully\n";

// Test 1: Verify helpers are loaded
echo "\n--- Testing Helpers ---\n";

$helpers = [
    'url',
    'asset',
    'e',
    'icon',
    'money',
    'partial',
    'page_header',
];

foreach ($helpers as $helper) {
    if (function_exists($helper)) {
        echo "✓ $helper() defined\n";
    } else {
        echo "✗ MISSING: $helper()\n";
    }
}

// Test 2: Verify icon function returns SVG for known icons
echo "\n--- Testing icon() function ---\n";

$testIcons = ['package', 'search', 'edit', 'trash', 'plus', 'menu', 'user'];
foreach ($testIcons as $iconName) {
    $svg = icon($iconName, 18);
    if (!empty($svg) && strpos($svg, '<svg') !== false) {
        echo "✓ icon('$iconName') returns valid SVG\n";
    } else {
        echo "✗ icon('$iconName') returned: " . substr($svg, 0, 50) . "\n";
    }
}

// Test 3: Verify unknown icons return empty string (not fatal)
echo "\n--- Testing Unknown Icons (should not crash) ---\n";

$unknownIcon = icon('unknown_icon_xyz', 18);
if ($unknownIcon === '') {
    echo "✓ icon('unknown_icon_xyz') returns empty string safely\n";
} else {
    echo "✗ icon('unknown_icon_xyz') returned unexpected: " . substr($unknownIcon, 0, 50) . "\n";
}

// Test 4: Verify money() function
echo "\n--- Testing money() function ---\n";

$formatted = money(1234.5);
if ($formatted === '₱1,234.50') {
    echo "✓ money(1234.5) formats correctly: $formatted\n";
} else {
    echo "✗ money(1234.5) returned: $formatted\n";
}

// Test 5: Verify url() and asset() functions
echo "\n--- Testing URL Helpers ---\n";

$testUrl = url('/products');
$testAsset = asset('css/app.css');

if (!empty($testUrl) && strpos($testUrl, '/products') !== false) {
    echo "✓ url('/products') works: $testUrl\n";
} else {
    echo "✗ url('/products') failed\n";
}

if (!empty($testAsset) && strpos($testAsset, 'css/app.css') !== false) {
    echo "✓ asset('css/app.css') works: $testAsset\n";
} else {
    echo "✗ asset('css/app.css') failed\n";
}

// Test 6: Verify e() function
echo "\n--- Testing Escaping ---\n";

$dangerousInput = '<script>alert("xss")</script>';
$escaped = e($dangerousInput);
if ($escaped !== $dangerousInput && strpos($escaped, '<script>') === false) {
    echo "✓ e() escapes HTML correctly\n";
} else {
    echo "✗ e() did not escape properly\n";
}

// Test 7: Verify partials can be loaded
echo "\n--- Testing Partial Loading ---\n";

$partials = ['header', 'footer'];
foreach ($partials as $partialName) {
    $partialPath = __DIR__ . '/../app/Views/partials/' . $partialName . '.php';
    if (file_exists($partialPath)) {
        echo "✓ Partial '$partialName' exists at $partialPath\n";
    } else {
        echo "✗ Partial '$partialName' NOT FOUND\n";
    }
}

echo "\n--- Smoke Test Complete ---\n";

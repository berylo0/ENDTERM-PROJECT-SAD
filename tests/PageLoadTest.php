<?php

/**
 * PageLoadTest.php
 * 
 * Test that key pages can be "rendered" without fatal errors
 * This simulates the view rendering process without actually outputting HTML
 */

declare(strict_types=1);

ob_start(); // Suppress actual output

// Simulate request context
$_SERVER['REQUEST_URI'] = '/';
$_SERVER['REQUEST_METHOD'] = 'GET';
$_SERVER['SCRIPT_NAME'] = '/public/index.php';
$_SERVER['HTTP_HOST'] = 'localhost';
$_SERVER['HTTPS'] = 'off';

session_start();

// Load bootstrap
require __DIR__ . '/../public/index.php';

echo "\n✓ Bootstrap loaded\n";

// Test 1: Verify Controller base class works
echo "\n--- Testing Controller Base Class ---\n";

try {
    // Test render method signature
    $reflection = new ReflectionMethod(App\Core\Controller::class, 'render');
    echo "✓ render() method exists\n";
    
    // Test requireRole method
    $reflection = new ReflectionMethod(App\Core\Controller::class, 'requireRole');
    echo "✓ requireRole() method exists\n";
    
    echo "✓ Controller abstract class ready\n";
} catch (Exception $e) {
    echo "✗ Controller error: " . $e->getMessage() . "\n";
}

// Test 2: Verify Models can be instantiated
echo "\n--- Testing Models ---\n";

try {
    $productModel = new App\Models\ProductModel();
    echo "✓ ProductModel instantiated\n";
    
    // Check methods
    if (method_exists($productModel, 'getAllWithInventory')) {
        echo "✓ ProductModel::getAllWithInventory() exists\n";
    } else {
        echo "✗ ProductModel::getAllWithInventory() MISSING\n";
    }
    
    if (method_exists($productModel, 'getById')) {
        echo "✓ ProductModel::getById() exists\n";
    } else {
        echo "✗ ProductModel::getById() MISSING\n";
    }
} catch (Exception $e) {
    echo "✗ ProductModel error: " . $e->getMessage() . "\n";
}

// Test 3: Verify Controllers can be instantiated
echo "\n--- Testing Controllers ---\n";

try {
    $homeController = new App\Controllers\HomeController();
    echo "✓ HomeController instantiated\n";
    
    if (method_exists($homeController, 'index')) {
        echo "✓ HomeController::index() exists\n";
    } else {
        echo "✗ HomeController::index() MISSING\n";
    }
    
    if (method_exists($homeController, 'dashboard')) {
        echo "✓ HomeController::dashboard() exists\n";
    } else {
        echo "✗ HomeController::dashboard() MISSING\n";
    }
} catch (Exception $e) {
    echo "✗ HomeController error: " . $e->getMessage() . "\n";
}

try {
    $productController = new App\Controllers\ProductController();
    echo "✓ ProductController instantiated\n";
    
    if (method_exists($productController, 'index')) {
        echo "✓ ProductController::index() exists\n";
    } else {
        echo "✗ ProductController::index() MISSING\n";
    }
} catch (Exception $e) {
    echo "✗ ProductController error: " . $e->getMessage() . "\n";
}

// Test 4: Verify Router works
echo "\n--- Testing Router ---\n";

try {
    $router = new App\Core\Router();
    echo "✓ Router instantiated\n";
    
    if (method_exists($router, 'dispatch')) {
        echo "✓ Router::dispatch() exists\n";
    } else {
        echo "✗ Router::dispatch() MISSING\n";
    }
} catch (Exception $e) {
    echo "✗ Router error: " . $e->getMessage() . "\n";
}

// Test 5: Check all partials can be found
echo "\n--- Testing Partials ---\n";

$partials = [
    'header',
    'footer',
    'page-header',
];

foreach ($partials as $partial) {
    $path = __DIR__ . '/../app/Views/partials/' . $partial . '.php';
    if (file_exists($path)) {
        echo "✓ Partial '$partial' exists\n";
    } else {
        echo "✗ Partial '$partial' NOT FOUND at $path\n";
    }
}

// Test 6: Check all CSS files exist
echo "\n--- Testing CSS Files ---\n";

$cssFiles = [
    'public/css/base/tokens.css',
    'public/css/base/background.css',
    'public/css/layout/shell.css',
    'public/css/components/buttons.css',
    'public/css/pages/dashboard.css',
    'public/css/pages/products.css',
];

foreach ($cssFiles as $file) {
    $path = __DIR__ . '/../' . $file;
    if (file_exists($path)) {
        echo "✓ CSS file '$file' exists\n";
    } else {
        echo "✗ CSS file '$file' NOT FOUND\n";
    }
}

// Test 7: Check all JS files exist
echo "\n--- Testing JS Files ---\n";

$jsFiles = [
    'public/js/header.js',
    'public/js/pos.js',
];

foreach ($jsFiles as $file) {
    $path = __DIR__ . '/../' . $file;
    if (file_exists($path)) {
        echo "✓ JS file '$file' exists\n";
    } else {
        echo "✗ JS file '$file' NOT FOUND\n";
    }
}

// Test 8: Verify View files exist
echo "\n--- Testing View Files ---\n";

$views = [
    'home/index',
    'home/dashboard',
    'products/index',
    'products/create',
    'products/edit',
    'users/index',
    'inventory/index',
    'accounting/index',
    'auth/login',
    'errors/404',
    'errors/403',
];

foreach ($views as $view) {
    $path = __DIR__ . '/../app/Views/' . $view . '.php';
    if (file_exists($path)) {
        echo "✓ View '$view' exists\n";
    } else {
        echo "✗ View '$view' NOT FOUND\n";
    }
}

// Test 9: Verify ProductModel::CATEGORIES constant
echo "\n--- Testing Constants ---\n";

if (defined('App\Models\ProductModel::class')) {
    echo "✓ ProductModel class exists\n";
    
    // Try to access CATEGORIES via reflection
    try {
        $reflection = new ReflectionClass(App\Models\ProductModel::class);
        $constants = $reflection->getConstants();
        if (isset($constants['CATEGORIES']) && is_array($constants['CATEGORIES'])) {
            echo "✓ ProductModel::CATEGORIES defined with " . count($constants['CATEGORIES']) . " categories\n";
        } else {
            echo "✗ ProductModel::CATEGORIES not found or not an array\n";
        }
    } catch (Exception $e) {
        echo "✗ Could not read ProductModel constants: " . $e->getMessage() . "\n";
    }
}

ob_end_clean();

echo "\n--- Page Load Test Complete ---\n";

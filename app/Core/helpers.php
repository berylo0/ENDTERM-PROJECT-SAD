<?php

/**
 * Global Helper Functions
 * 
 * This file contains all shared helper functions used throughout the application.
 * It is loaded early in the bootstrap process (before any views are rendered).
 */

/* ===== URL & Asset Helpers ===== */

if (!function_exists('url')) {
    /**
     * Generate a full application URL (routes)
     * Usage: url('/login') → http://localhost/ENDTERM-PROJECT-SAD/public/login
     */
    function url(string $path): string
    {
        if (!defined('BASE_URL')) {
            return '/' . ltrim($path, '/');
        }
        $path = '/' . ltrim($path, '/');
        return BASE_URL . $path;
    }
}

if (!function_exists('asset')) {
    /**
     * Generate a full asset URL (css, js, images, etc.)
     * Usage: asset('css/app.css') → http://localhost/ENDTERM-PROJECT-SAD/public/css/app.css
     */
    function asset(string $path): string
    {
        if (!defined('BASE_URL')) {
            return '/' . ltrim($path, '/');
        }
        return BASE_URL . '/' . ltrim($path, '/');
    }
}

/* ===== Escaping Helpers ===== */

if (!function_exists('e')) {
    /**
     * Shortcut for htmlspecialchars with ENT_QUOTES and UTF-8
     * Usage: e('user input') → safe HTML output
     */
    function e(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}

/* ===== Partial Helpers ===== */

if (!function_exists('partial')) {
    /**
     * Load and render a partial view file
     * Usage: partial('header', ['title' => 'My Title'])
     * Icons helper is auto-loaded if needed
     */
    function partial(string $name, array $data = []): void
    {
        extract($data);
        
        // Auto-load icon helper if not already loaded
        if (!function_exists('icon')) {
            $iconPath = __DIR__ . '/../Views/partials/icons.php';
            if (file_exists($iconPath)) {
                require $iconPath;
            }
        }
        
        $partial_path = __DIR__ . '/../Views/partials/' . $name . '.php';
        
        if (!file_exists($partial_path)) {
            throw new RuntimeException("Partial not found: $name at $partial_path");
        }
        
        require $partial_path;
    }
}

if (!function_exists('partial_include')) {
    /**
     * Include a partial view file and return as string
     * Usage: $html = partial_include('component', ['data' => $value])
     */
    function partial_include(string $name, array $data = []): string
    {
        extract($data);
        
        // Auto-load icon helper if not already loaded
        if (!function_exists('icon')) {
            $iconPath = __DIR__ . '/../Views/partials/icons.php';
            if (file_exists($iconPath)) {
                require $iconPath;
            }
        }
        
        $partial_path = __DIR__ . '/../Views/partials/' . $name . '.php';
        
        if (!file_exists($partial_path)) {
            throw new RuntimeException("Partial not found: $name at $partial_path");
        }
        
        ob_start();
        require $partial_path;
        return ob_get_clean();
    }
}

/* ===== Icon Helper ===== */

if (!function_exists('icon')) {
    /**
     * Return an inline SVG icon (Lucide-style)
     * Usage: icon('package', 18) or icon('search')
     * Unknown icons return empty string (never fatal)
     */
    function icon(string $name, int $size = 18, string $class = ''): string
    {
        $strokeWidth = 1.75;
        
        // Icon definitions (Lucide-style SVGs)
        $icons = [
            'package' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="' . $strokeWidth . '" stroke-linecap="round" stroke-linejoin="round" width="' . $size . '" height="' . $size . '" class="' . $class . '" aria-hidden="true"><line x1="16.5" y1="9.4" x2="7.5" y2="4.21"></line><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>',
            
            'box' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="' . $strokeWidth . '" stroke-linecap="round" stroke-linejoin="round" width="' . $size . '" height="' . $size . '" class="' . $class . '" aria-hidden="true"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>',
            
            'tag' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="' . $strokeWidth . '" stroke-linecap="round" stroke-linejoin="round" width="' . $size . '" height="' . $size . '" class="' . $class . '" aria-hidden="true"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path><line x1="7" y1="7" x2="7.01" y2="7"></line></svg>',
            
            'tags' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="' . $strokeWidth . '" stroke-linecap="round" stroke-linejoin="round" width="' . $size . '" height="' . $size . '" class="' . $class . '" aria-hidden="true"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path><line x1="7" y1="7" x2="7.01" y2="7"></line><path d="M9 11H7a2 2 0 0 1 2-2"></path></svg>',
            
            'wrench' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="' . $strokeWidth . '" stroke-linecap="round" stroke-linejoin="round" width="' . $size . '" height="' . $size . '" class="' . $class . '" aria-hidden="true"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 1 1-3-3l6.91-6.91A6 6 0 0 1 12.22 4m6.28 0l3.26 3.26"></path></svg>',
            
            'search' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="' . $strokeWidth . '" stroke-linecap="round" stroke-linejoin="round" width="' . $size . '" height="' . $size . '" class="' . $class . '" aria-hidden="true"><circle cx="11" cy="11" r="8"></circle><path d="m21 21-4.35-4.35"></path></svg>',
            
            'plus' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="' . $strokeWidth . '" stroke-linecap="round" stroke-linejoin="round" width="' . $size . '" height="' . $size . '" class="' . $class . '" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>',
            
            'pencil' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="' . $strokeWidth . '" stroke-linecap="round" stroke-linejoin="round" width="' . $size . '" height="' . $size . '" class="' . $class . '" aria-hidden="true"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>',
            
            'edit' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="' . $strokeWidth . '" stroke-linecap="round" stroke-linejoin="round" width="' . $size . '" height="' . $size . '" class="' . $class . '" aria-hidden="true"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>',
            
            'trash' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="' . $strokeWidth . '" stroke-linecap="round" stroke-linejoin="round" width="' . $size . '" height="' . $size . '" class="' . $class . '" aria-hidden="true"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg>',
            
            'arrow-right' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="' . $strokeWidth . '" stroke-linecap="round" stroke-linejoin="round" width="' . $size . '" height="' . $size . '" class="' . $class . '" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>',
            
            'arrow-up-right' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="' . $strokeWidth . '" stroke-linecap="round" stroke-linejoin="round" width="' . $size . '" height="' . $size . '" class="' . $class . '" aria-hidden="true"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg>',
            
            'alert-triangle' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="' . $strokeWidth . '" stroke-linecap="round" stroke-linejoin="round" width="' . $size . '" height="' . $size . '" class="' . $class . '" aria-hidden="true"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3.04h16.94a2 2 0 0 0 1.71-3.04l-8.47-14.14a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>',
            
            'check-circle' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="' . $strokeWidth . '" stroke-linecap="round" stroke-linejoin="round" width="' . $size . '" height="' . $size . '" class="' . $class . '" aria-hidden="true"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>',
            
            'check' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="' . $strokeWidth . '" stroke-linecap="round" stroke-linejoin="round" width="' . $size . '" height="' . $size . '" class="' . $class . '" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg>',
            
            'x' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="' . $strokeWidth . '" stroke-linecap="round" stroke-linejoin="round" width="' . $size . '" height="' . $size . '" class="' . $class . '" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>',
            
            'menu' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="' . $strokeWidth . '" stroke-linecap="round" stroke-linejoin="round" width="' . $size . '" height="' . $size . '" class="' . $class . '" aria-hidden="true"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>',
            
            'chevron-down' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="' . $strokeWidth . '" stroke-linecap="round" stroke-linejoin="round" width="' . $size . '" height="' . $size . '" class="' . $class . '" aria-hidden="true"><polyline points="6 9 12 15 18 9"></polyline></svg>',
            
            'log-out' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="' . $strokeWidth . '" stroke-linecap="round" stroke-linejoin="round" width="' . $size . '" height="' . $size . '" class="' . $class . '" aria-hidden="true"><path d="M10 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h3m7-5l5-5m0 0l-5-5m5 5H11"></path></svg>',
            
            'user' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="' . $strokeWidth . '" stroke-linecap="round" stroke-linejoin="round" width="' . $size . '" height="' . $size . '" class="' . $class . '" aria-hidden="true"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>',
            
            'users' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="' . $strokeWidth . '" stroke-linecap="round" stroke-linejoin="round" width="' . $size . '" height="' . $size . '" class="' . $class . '" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>',
            
            'shopping-cart' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="' . $strokeWidth . '" stroke-linecap="round" stroke-linejoin="round" width="' . $size . '" height="' . $size . '" class="' . $class . '" aria-hidden="true"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>',
            
            'receipt' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="' . $strokeWidth . '" stroke-linecap="round" stroke-linejoin="round" width="' . $size . '" height="' . $size . '" class="' . $class . '" aria-hidden="true"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4"></path><line x1="3" y1="6" x2="21" y2="6"></line><line x1="16" y1="10" x2="8" y2="10"></line><line x1="16" y1="14" x2="8" y2="14"></line><line x1="16" y1="18" x2="8" y2="18"></line></svg>',
            
            'file-text' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="' . $strokeWidth . '" stroke-linecap="round" stroke-linejoin="round" width="' . $size . '" height="' . $size . '" class="' . $class . '" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="12" y1="13" x2="8" y2="13"></line><line x1="12" y1="17" x2="8" y2="17"></line><polyline points="8 9 8 9.01"></polyline></svg>',
            
            'printer' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="' . $strokeWidth . '" stroke-linecap="round" stroke-linejoin="round" width="' . $size . '" height="' . $size . '" class="' . $class . '" aria-hidden="true"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>',
            
            'calculator' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="' . $strokeWidth . '" stroke-linecap="round" stroke-linejoin="round" width="' . $size . '" height="' . $size . '" class="' . $class . '" aria-hidden="true"><rect x="4" y="2" width="16" height="20" rx="2"></rect><rect x="8" y="6" width="8" height="4" rx="1"></rect><line x1="8" y1="13" x2="16" y2="13"></line><line x1="8" y1="17" x2="16" y2="17"></line><line x1="8" y1="21" x2="10" y2="21"></line><line x1="14" y1="21" x2="16" y2="21"></line></svg>',
            
            'bar-chart' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="' . $strokeWidth . '" stroke-linecap="round" stroke-linejoin="round" width="' . $size . '" height="' . $size . '" class="' . $class . '" aria-hidden="true"><line x1="12" y1="20" x2="12" y2="10"></line><line x1="18" y1="20" x2="18" y2="4"></line><line x1="6" y1="20" x2="6" y2="16"></line></svg>',
            
            'dollar-sign' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="' . $strokeWidth . '" stroke-linecap="round" stroke-linejoin="round" width="' . $size . '" height="' . $size . '" class="' . $class . '" aria-hidden="true"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>',
            
            'layers' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="' . $strokeWidth . '" stroke-linecap="round" stroke-linejoin="round" width="' . $size . '" height="' . $size . '" class="' . $class . '" aria-hidden="true"><polygon points="12 2 20 7 20 17 12 22 4 17 4 7 12 2"></polygon><polyline points="12 12 20 7"></polyline><polyline points="12 12 12 22"></polyline><polyline points="12 12 4 7"></polyline></svg>',
            
            'home' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="' . $strokeWidth . '" stroke-linecap="round" stroke-linejoin="round" width="' . $size . '" height="' . $size . '" class="' . $class . '" aria-hidden="true"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>',
            
            'settings' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="' . $strokeWidth . '" stroke-linecap="round" stroke-linejoin="round" width="' . $size . '" height="' . $size . '" class="' . $class . '" aria-hidden="true"><circle cx="12" cy="12" r="3"></circle><path d="M12 1v6m0 6v6M4.22 4.22l4.24 4.24m3.08 3.08l4.24 4.24M1 12h6m6 0h6m-16.78 7.78l4.24-4.24m3.08-3.08l4.24-4.24"></path></svg>',
            
            'filter' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="' . $strokeWidth . '" stroke-linecap="round" stroke-linejoin="round" width="' . $size . '" height="' . $size . '" class="' . $class . '" aria-hidden="true"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon></svg>',
            
            'sliders' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="' . $strokeWidth . '" stroke-linecap="round" stroke-linejoin="round" width="' . $size . '" height="' . $size . '" class="' . $class . '" aria-hidden="true"><line x1="4" y1="21" x2="4" y2="14"></line><line x1="4" y1="10" x2="4" y2="3"></line><line x1="12" y1="21" x2="12" y2="12"></line><line x1="12" y1="8" x2="12" y2="3"></line><line x1="20" y1="21" x2="20" y2="16"></line><line x1="20" y1="12" x2="20" y2="3"></line><line x1="1" y1="14" x2="7" y2="14"></line><line x1="9" y1="8" x2="15" y2="8"></line><line x1="17" y1="16" x2="23" y2="16"></line></svg>',
            
            'refresh-cw' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="' . $strokeWidth . '" stroke-linecap="round" stroke-linejoin="round" width="' . $size . '" height="' . $size . '" class="' . $class . '" aria-hidden="true"><polyline points="23 4 23 10 17 10"></polyline><polyline points="1 20 1 14 7 14"></polyline><path d="M3.51 9a9 9 0 0 1 14.85-3.36M20.49 15a9 9 0 0 1-14.85 3.36"></path></svg>',
            
            'truck' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="' . $strokeWidth . '" stroke-linecap="round" stroke-linejoin="round" width="' . $size . '" height="' . $size . '" class="' . $class . '" aria-hidden="true"><rect x="1" y="6" width="15" height="12"></rect><path d="M16 6h3a1 1 0 0 1 1 1v4"></path><circle cx="5.5" cy="20" r="2.5"></circle><circle cx="18.5" cy="20" r="2.5"></circle></svg>',
            
            'dashboard' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="' . $strokeWidth . '" stroke-linecap="round" stroke-linejoin="round" width="' . $size . '" height="' . $size . '" class="' . $class . '" aria-hidden="true"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>',
            
            'inventory' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="' . $strokeWidth . '" stroke-linecap="round" stroke-linejoin="round" width="' . $size . '" height="' . $size . '" class="' . $class . '" aria-hidden="true"><line x1="8" y1="6" x2="21" y2="6"></line><line x1="8" y1="12" x2="21" y2="12"></line><line x1="8" y1="18" x2="21" y2="18"></line><line x1="3" y1="6" x2="3.01" y2="6"></line><line x1="3" y1="12" x2="3.01" y2="12"></line><line x1="3" y1="18" x2="3.01" y2="18"></line></svg>',
            
            'products' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="' . $strokeWidth . '" stroke-linecap="round" stroke-linejoin="round" width="' . $size . '" height="' . $size . '" class="' . $class . '" aria-hidden="true"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>',
            
            'accounting' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="' . $strokeWidth . '" stroke-linecap="round" stroke-linejoin="round" width="' . $size . '" height="' . $size . '" class="' . $class . '" aria-hidden="true"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>',
            
            'pos' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="' . $strokeWidth . '" stroke-linecap="round" stroke-linejoin="round" width="' . $size . '" height="' . $size . '" class="' . $class . '" aria-hidden="true"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect><line x1="1" y1="10" x2="23" y2="10"></line></svg>',
            
            'dot' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="' . $size . '" height="' . $size . '" class="' . $class . '" aria-hidden="true"><circle cx="12" cy="12" r="4"></circle></svg>',
            
            'droplet' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="' . $strokeWidth . '" stroke-linecap="round" stroke-linejoin="round" width="' . $size . '" height="' . $size . '" class="' . $class . '" aria-hidden="true"><path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"></path></svg>',
            
            'droplets' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="' . $strokeWidth . '" stroke-linecap="round" stroke-linejoin="round" width="' . $size . '" height="' . $size . '" class="' . $class . '" aria-hidden="true"><path d="M7 16.3c2.5 2.5 6.5 2.5 9 0M5.5 13c2 2 5.5 2 7.5 0M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"></path><path d="M12 10.69l2.83 2.83a3 3 0 1 1-4.24 0z"></path></svg>',
            
            'link' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="' . $strokeWidth . '" stroke-linecap="round" stroke-linejoin="round" width="' . $size . '" height="' . $size . '" class="' . $class . '" aria-hidden="true"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path></svg>',
            
            'circle-dot' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="' . $strokeWidth . '" stroke-linecap="round" stroke-linejoin="round" width="' . $size . '" height="' . $size . '" class="' . $class . '" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><circle cx="12" cy="12" r="3"></circle></svg>',
            
            'shopping-bag' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="' . $strokeWidth . '" stroke-linecap="round" stroke-linejoin="round" width="' . $size . '" height="' . $size . '" class="' . $class . '" aria-hidden="true"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>',
            
            'cog' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="' . $strokeWidth . '" stroke-linecap="round" stroke-linejoin="round" width="' . $size . '" height="' . $size . '" class="' . $class . '" aria-hidden="true"><circle cx="12" cy="12" r="3"></circle><path d="M12 1v6m0 6v6M4.22 4.22l4.24 4.24m3.08 3.08l4.24 4.24M1 12h6m6 0h6M4.22 19.78l4.24-4.24m3.08-3.08l4.24-4.24"></path></svg>',
            
            'alert' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="' . $strokeWidth . '" stroke-linecap="round" stroke-linejoin="round" width="' . $size . '" height="' . $size . '" class="' . $class . '" aria-hidden="true"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3.04h16.94a2 2 0 0 0 1.71-3.04l-8.47-14.14a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>',
        ];
        
        return $icons[$name] ?? '';
    }
}

/* ===== Money Helper ===== */

if (!function_exists('money')) {
    /**
     * Format a float as Philippine Peso (₱) with 2 decimal places
     * Usage: money(1234.5) → ₱1,234.50
     */
    function money(float $value): string
    {
        return '₱' . number_format($value, 2, '.', ',');
    }
}

/* ===== Page Header Helper ===== */

if (!function_exists('page_header')) {
    /**
     * Render a page header with title, description, and optional actions
     * Usage: page_header('Products', 'Manage products', ['Add' => '/products/create'])
     */
    function page_header(string $title, ?string $description = null, array $actions = []): void
    {
        ?>
        <div class="page-header">
            <div class="page-header-left">
                <h1 class="page-header-title"><?= e($title) ?></h1>
                <?php if ($description): ?>
                <p class="page-header-description"><?= e($description) ?></p>
                <?php endif; ?>
            </div>
            <?php if (!empty($actions)): ?>
            <div class="page-header-right">
                <?php foreach ($actions as $label => $url): ?>
                <a href="<?= e(url($url)) ?>" class="btn btn-primary"><?= e($label) ?></a>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
        <?php
    }
}

/* ===== Product Image Helper ===== */

if (!function_exists('product_image_url')) {
    /**
     * Get the URL for a product image
     * Returns the thumbnail URL if available, full image otherwise
     * Returns null if no image exists
     * Usage: product_image_url($product, $thumb = true)
     */
    function product_image_url(array $product, bool $thumb = true): ?string
    {
        if (empty($product['image_path'])) {
            return null;
        }

        $imagePath = ltrim($product['image_path'], '/');
        
        if ($thumb) {
            // Try to construct thumbnail path
            $dir = dirname($imagePath);
            $file = basename($imagePath);
            $thumbPath = $dir . '/thumb_' . $file;
            return asset($thumbPath);
        }

        return asset($imagePath);
    }
}

/* ===== Category Icon Helper ===== */

if (!function_exists('category_icon')) {
    /**
     * Map a product category to an icon name
     * Usage: category_icon('engine_oil') → 'droplet'
     */
    function category_icon(string $category): string
    {
        $mapping = [
            'engine_oil' => 'droplet',
            'engine_coolant' => 'droplets',
            'gear_oil' => 'droplet',
            'accessories' => 'shopping-bag',
            'tires' => 'circle-dot',
            'rims' => 'circle-dot',
            'chains' => 'link',
            'sprockets' => 'cog',
            'maintenance' => 'wrench',
        ];

        return $mapping[$category] ?? 'package';
    }
}


/* ===== Additional Icons for Categories ===== */
/* These SVGs are added to support category icon mapping */

if (!function_exists('icon_droplet')) {
    function icon_droplet(int $size = 18): string {
        $strokeWidth = 1.75;
        return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="' . $strokeWidth . '" stroke-linecap="round" stroke-linejoin="round" width="' . $size . '" height="' . $size . '" aria-hidden="true"><path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"></path></svg>';
    }
}

if (!function_exists('icon_droplets')) {
    function icon_droplets(int $size = 18): string {
        $strokeWidth = 1.75;
        return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="' . $strokeWidth . '" stroke-linecap="round" stroke-linejoin="round" width="' . $size . '" height="' . $size . '" aria-hidden="true"><path d="M7 16.3c2.5 2.5 6.5 2.5 9 0M5.5 13c2 2 5.5 2 7.5 0M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"></path><path d="M12 10.69l2.83 2.83a3 3 0 1 1-4.24 0z"></path></svg>';
    }
}

if (!function_exists('icon_link')) {
    function icon_link(int $size = 18): string {
        $strokeWidth = 1.75;
        return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="' . $strokeWidth . '" stroke-linecap="round" stroke-linejoin="round" width="' . $size . '" height="' . $size . '" aria-hidden="true"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path></svg>';
    }
}

if (!function_exists('icon_circle_dot')) {
    function icon_circle_dot(int $size = 18): string {
        $strokeWidth = 1.75;
        return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="' . $strokeWidth . '" stroke-linecap="round" stroke-linejoin="round" width="' . $size . '" height="' . $size . '" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><circle cx="12" cy="12" r="3"></circle></svg>';
    }
}

if (!function_exists('icon_cog')) {
    function icon_cog(int $size = 18): string {
        $strokeWidth = 1.75;
        return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="' . $strokeWidth . '" stroke-linecap="round" stroke-linejoin="round" width="' . $size . '" height="' . $size . '" aria-hidden="true"><circle cx="12" cy="12" r="3"></circle><path d="M12 1v6m0 6v6M4.22 4.22l4.24 4.24m3.08 3.08l4.24 4.24M1 12h6m6 0h6M4.22 19.78l4.24-4.24m3.08-3.08l4.24-4.24"></path></svg>';
    }
}

if (!function_exists('icon_shopping_bag')) {
    function icon_shopping_bag(int $size = 18): string {
        $strokeWidth = 1.75;
        return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="' . $strokeWidth . '" stroke-linecap="round" stroke-linejoin="round" width="' . $size . '" height="' . $size . '" aria-hidden="true"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>';
    }
}


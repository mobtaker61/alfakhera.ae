<?php
/**
 * ALJAWDA ALFAKHERA - Built-in PHP Development Server Router
 * Handles clean URLs without .php extensions and static asset routing
 */

$raw_uri = $_SERVER['REQUEST_URI'];
$parsed_path = parse_url($raw_uri, PHP_URL_PATH);
$decoded_path = urldecode($parsed_path);
$file_path = __DIR__ . $decoded_path;

// 1. If static file (css, js, images, video, fonts, svg) exists, serve it directly
if ($decoded_path !== '/' && file_exists($file_path) && !is_dir($file_path)) {
    return false;
}

// 2. If request is root "/", serve index.php
if ($decoded_path === '/' || $decoded_path === '') {
    require __DIR__ . '/index.php';
    exit;
}

// 3. Admin routes (e.g. /admin, /admin/, /admin/index.php)
$clean_slug = trim($decoded_path, '/');

if ($clean_slug === 'admin' || $clean_slug === 'admin/index.php') {
    require __DIR__ . '/admin/index.php';
    exit;
}

if (str_starts_with($clean_slug, 'admin/')) {
    $admin_sub = substr($clean_slug, 6);
    $admin_target = __DIR__ . '/admin/' . $admin_sub;
    if (file_exists($admin_target) && !is_dir($admin_target)) {
        return false; // Static asset in admin
    }
    if (file_exists($admin_target . '.php')) {
        require $admin_target . '.php';
        exit;
    }
    require __DIR__ . '/admin/index.php';
    exit;
}

// 4. Exact .php file match (e.g. /sourcing -> sourcing.php)
$php_target = __DIR__ . '/' . $clean_slug . '.php';
if (file_exists($php_target)) {
    require $php_target;
    exit;
}

// 5. Fallback: 404
http_response_code(404);
echo "<h1>404 - Page Not Found</h1><p>The requested URL was not found on this server.</p><a href='/'>Return to Home</a>";
exit;

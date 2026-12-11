<?php
/**
 * TechVerse - CLI Development Server Router
 * Used by `php -S localhost:8000 router.php`
 */
$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$file = __DIR__ . $uri;

// Pass through static assets directly (CSS, JS, images, uploads)
if ($uri !== '/' && file_exists($file) && !is_dir($file)) {
    return false;
}

// Forward all application requests to root front controller
require __DIR__ . '/index.php';

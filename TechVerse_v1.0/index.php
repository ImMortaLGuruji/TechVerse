<?php
/**
 * TechVerse - Production Front Controller & Router
 *
 * Routes incoming web requests to the appropriate page controller in src/.
 */

$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$path = trim($uri, '/');

// Direct mapping of public and administrative routes
$routes = [
    ''                   => 'index.php',
    'index.php'          => 'index.php',
    'home'               => 'index.php',
    'category'           => 'category.php',
    'category.php'       => 'category.php',
    'article'            => 'article.php',
    'article.php'        => 'article.php',
    'search'             => 'search.php',
    'search.php'         => 'search.php',
    'saved'              => 'saved.php',
    'saved.php'          => 'saved.php',
    'login'              => 'login.php',
    'login.php'          => 'login.php',
    'logout'             => 'logout.php',
    'logout.php'         => 'logout.php',
    'admin'              => 'admin-articles.php',
    'admin-articles'     => 'admin-articles.php',
    'admin-articles.php' => 'admin-articles.php',
    'admin-categories'     => 'admin-categories.php',
    'admin-categories.php' => 'admin-categories.php',
    'article-form'       => 'article-form.php',
    'article-form.php'   => 'article-form.php',
    'delete-article'     => 'delete-article.php',
    'delete-article.php' => 'delete-article.php',
];

// Direct src/ subpath access
if (str_starts_with($path, 'src/')) {
    $sub = substr($path, 4);
    $targetFile = __DIR__ . '/src/' . $sub;
    if (file_exists($targetFile) && !is_dir($targetFile)) {
        require $targetFile;
        exit;
    }
}

// Dispatched route
if (isset($routes[$path])) {
    $targetFile = __DIR__ . '/src/' . $routes[$path];
    if (file_exists($targetFile)) {
        require $targetFile;
        exit;
    }
}

// 404 Handler
http_response_code(404);
echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>404 - Not Found</title><link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"></head><body class="bg-light p-5 text-center"><div class="container" style="max-width:540px"><h1 class="display-4 fw-bold">404</h1><p class="text-secondary">The requested page could not be found.</p><a href="/" class="btn btn-dark rounded-pill px-4">Return to TechVerse</a></div></body></html>';
exit;
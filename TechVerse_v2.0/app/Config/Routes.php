<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Public Pages
$routes->get('/', 'Home::index');
$routes->get('index.php', 'Home::index');
$routes->get('home', 'Home::index');

$routes->get('category', 'Category::index');
$routes->get('category.php', 'Category::index');

$routes->get('article', 'Article::index');
$routes->post('article/(:num)/comment', 'Article::comment/$1');
$routes->get('article/(:any)', 'Article::index/$1');
$routes->get('article.php', 'Article::index');

$routes->get('search', 'Search::index');
$routes->get('search.php', 'Search::index');

$routes->get('saved', 'Saved::index');
$routes->get('saved.php', 'Saved::index');

// Authentication
$routes->match(['get', 'post'], 'login', 'Auth::login');
$routes->match(['get', 'post'], 'login.php', 'Auth::login');
$routes->match(['get', 'post'], 'register', 'Auth::register');
$routes->get('logout', 'Auth::logout');
$routes->get('logout.php', 'Auth::logout');

// Admin Panel (Protected by RoleFilter: reporter, editor, admin)
$routes->group('', ['filter' => 'role:reporter,editor,admin'], static function (RouteCollection $routes) {
    $routes->get('admin', 'Admin::articles');
    $routes->get('admin-articles', 'Admin::articles');
    $routes->get('admin-articles.php', 'Admin::articles');

    $routes->match(['get', 'post'], 'article-form', 'Admin::form');
    $routes->match(['get', 'post'], 'article-form/(:num)', 'Admin::form/$1');
    $routes->match(['get', 'post'], 'article-form.php', 'Admin::form');

    $routes->get('delete-article', 'Admin::delete');
    $routes->get('delete-article/(:num)', 'Admin::delete/$1');
    $routes->get('delete-article.php', 'Admin::delete');
});

// Comment Moderation (Editor & Admin only)
$routes->group('admin', ['filter' => 'role:editor,admin'], static function (RouteCollection $routes) {
    $routes->get('comments', 'Admin::comments');
    $routes->post('comments/(:num)', 'Admin::moderateComment/$1');
});

// Versioned REST API (/api/v1)
$routes->group('api/v1', ['namespace' => 'App\Controllers\Api\V1'], static function (RouteCollection $routes) {
    // Public Auth & Read Endpoints
    $routes->post('auth/login', 'AuthController::login');
    $routes->get('topics', 'TopicsController::index');
    $routes->get('articles', 'ArticlesController::index');
    $routes->get('articles/(:num)/comments', 'CommentsController::index/$1');
    $routes->post('articles/(:num)/comments', 'CommentsController::create/$1');
    $routes->get('articles/(:segment)', 'ArticlesController::show/$1');

    // Authenticated Token Endpoints
    $routes->group('', ['filter' => 'apiauth'], static function (RouteCollection $routes) {
        $routes->post('auth/logout', 'AuthController::logout');
        $routes->get('auth/me', 'AuthController::me');
    });

    // Protected Editorial Endpoints (Reporter, Editor, Admin)
    $routes->group('', ['filter' => 'apiauth:reporter,editor,admin'], static function (RouteCollection $routes) {
        $routes->post('articles', 'ArticlesController::create');
        $routes->put('articles/(:num)', 'ArticlesController::update/$1');
        $routes->patch('articles/(:num)', 'ArticlesController::update/$1');
        $routes->delete('articles/(:num)', 'ArticlesController::delete/$1');
    });
});

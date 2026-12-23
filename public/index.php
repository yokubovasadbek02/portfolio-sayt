<?php

declare(strict_types=1);

ini_set('session.cookie_httponly', '1');
ini_set('session.cookie_samesite', 'Lax');
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('BASE_PATH', dirname(__DIR__));

spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relativeClass = substr($class, strlen($prefix));
    $file = BASE_PATH . '/app/' . str_replace('\\', '/', $relativeClass) . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});

use App\Core\Auth;
use App\Core\Router;

$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$publicRoutes = ['/login', '/register', '/logout'];
if (!in_array($currentPath, $publicRoutes, true) && !Auth::check()) {
    header('Location: /login');
    exit;
}

$router = new Router();
$router->get('/', 'HomeController@index');
$router->get('/login', 'AuthController@showLogin');
$router->post('/login', 'AuthController@login');

$router->get('/register', 'AuthController@showRegister');
$router->post('/register', 'AuthController@register');

$router->get('/logout', 'AuthController@logout');

$router->get('/submit', 'SubmissionController@showForm');
$router->post('/submit', 'SubmissionController@store');
$router->get('/submissions', 'SubmissionController@index');
$router->get('/submissions/edit', 'SubmissionController@edit');
$router->post('/submissions/update', 'SubmissionController@update');
$router->post('/submissions/delete', 'SubmissionController@destroy');

$router->dispatch($_SERVER['REQUEST_URI'] ?? '/', $_SERVER['REQUEST_METHOD'] ?? 'GET');
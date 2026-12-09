<?php

declare(strict_types=1);

namespace App\Core;

class Router
{
    private array $routes = [];

    public function get(string $uri, string $controllerAction): void
    {
        $this->routes['GET'][$uri] = $controllerAction;
    }

    public function post(string $uri, string $controllerAction): void
    {
        $this->routes['POST'][$uri] = $controllerAction;
    }

    public function dispatch(string $uri, string $method): void
    {
        $path = parse_url($uri, PHP_URL_PATH) ?: '/';
        $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));

        if ($scriptDir !== '/' && $scriptDir !== '.' && str_starts_with($path, $scriptDir)) {
            $path = substr($path, strlen($scriptDir));
        }
        $path = '/' . trim($path, '/');

        if (isset($this->routes[$method][$path])) {
            [$controllerName, $action] = explode('@', $this->routes[$method][$path]);
            $controllerFile = BASE_PATH . '/app/Controllers/' . $controllerName . '.php';

            if (file_exists($controllerFile)) {
                require_once $controllerFile;
                $fqcn = 'App\\Controllers\\' . $controllerName;
                $classToInstantiate = class_exists($fqcn) ? $fqcn : $controllerName;
                $controller = new $classToInstantiate();
                $controller->$action();
                return;
            }
        }

        http_response_code(404);
        echo "<h1>404 — Sahifa topilmadi</h1>";
    }
}
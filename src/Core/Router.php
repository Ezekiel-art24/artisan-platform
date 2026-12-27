<?php
declare(strict_types=1);

namespace App\Core;

final class Router
{
    private array $routes = [];

    public function get(string $path, array $handler): void
    {
        $this->add('GET', $path, $handler);
    }

    public function post(string $path, array $handler): void
    {
        $this->add('POST', $path, $handler);
    }

    // Paths may contain numeric parameters, for example /products/{id}
    private function add(string $method, string $path, array $handler): void
    {
        $pattern = '#^' . preg_replace('#\{(\w+)\}#', '(\d+)', $path) . '$#';
        $this->routes[] = [$method, $pattern, $handler];
    }

    public function dispatch(string $method, string $uri): void
    {
        $path = rtrim((string) parse_url($uri, PHP_URL_PATH), '/') ?: '/';
        $method = $method === 'HEAD' ? 'GET' : $method;

        // Every POST must carry a valid CSRF token
        if ($method === 'POST' && !Csrf::check($_POST['_token'] ?? null)) {
            http_response_code(419);
            View::render('error', ['title' => 'Form expired', 'message' => 'Go back, reload the page and send the form again.']);
            return;
        }

        foreach ($this->routes as [$routeMethod, $pattern, $handler]) {
            if ($routeMethod === $method && preg_match($pattern, $path, $matches)) {
                [$class, $action] = $handler;
                (new $class())->$action(...array_map('intval', array_slice($matches, 1)));
                return;
            }
        }

        http_response_code(404);
        View::render('error', ['title' => 'Page not found', 'message' => 'Check the address or return to the home page.']);
    }
}

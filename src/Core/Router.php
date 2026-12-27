<?php
declare(strict_types=1);

namespace App\Core;

final class Router
{
    private array $routes = [];

    public function get(string $path, array $handler, array $roles = []): void
    {
        $this->add('GET', $path, $handler, $roles);
    }

    public function post(string $path, array $handler, array $roles = []): void
    {
        $this->add('POST', $path, $handler, $roles);
    }

    // Paths may contain numeric parameters, for example /products/{id}
    private function add(string $method, string $path, array $handler, array $roles): void
    {
        $pattern = '#^' . preg_replace('#\{(\w+)\}#', '(\d+)', $path) . '$#';
        $this->routes[] = [$method, $pattern, $handler, $roles];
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

        foreach ($this->routes as [$routeMethod, $pattern, $handler, $roles]) {
            if ($routeMethod === $method && preg_match($pattern, $path, $matches)) {
                // Protected pages: log in first, and have the right role
                if ($roles !== []) {
                    $user = Auth::user();
                    if ($user === null) {
                        header('Location: /login');
                        return;
                    }
                    if (!in_array($user['role'], $roles, true)) {
                        http_response_code(403);
                        View::render('error', ['title' => 'Access refused', 'message' => 'Your account cannot open this page.']);
                        return;
                    }
                }
                [$class, $action] = $handler;
                (new $class())->$action(...array_map('intval', array_slice($matches, 1)));
                return;
            }
        }

        http_response_code(404);
        View::render('error', ['title' => 'Page not found', 'message' => 'Check the address or return to the home page.']);
    }
}

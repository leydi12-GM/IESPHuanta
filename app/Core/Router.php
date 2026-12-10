<?php
namespace App\Core;

class Router
{
    private array $routes = [];

    public function add(string $pattern, string $handler): void
    {
        $pattern = trim($pattern, '/');
        $this->routes[$pattern] = $handler;
    }

    public function dispatch(string $uri): void
    {
        $uri = trim($uri, '/');

        // Direct match
        if (isset($this->routes[$uri])) {
            $this->callHandler($this->routes[$uri], []);
            return;
        }

        // Pattern match with {param}
        foreach ($this->routes as $pattern => $handler) {
            if (strpos($pattern, '{') === false) {
                continue;
            }
            $regex = '#^' . preg_replace('/\{[a-zA-Z0-9_]+\}/', '([^/]+)', $pattern) . '$#';
            if (preg_match($regex, $uri, $matches)) {
                array_shift($matches);
                $this->callHandler($handler, $matches);
                return;
            }
        }

        // 404
        http_response_code(404);
        $controller = new \App\Controllers\HomeController();
        $controller->notFound();
    }

    private function callHandler(string $handler, array $params): void
    {
        [$className, $method] = explode('@', $handler);
        $fqcn = 'App\\Controllers\\' . $className;
        $controller = new $fqcn();
        call_user_func_array([$controller, $method], $params);
    }
}

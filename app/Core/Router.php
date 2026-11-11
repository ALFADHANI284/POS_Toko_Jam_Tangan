<?php

namespace App\Core;

use RuntimeException;

class Router
{
    private array $routes = [];

    public function get(string $path, array|callable $handler, array $middlewares = []): void
    {
        $this->addRoute('GET', $path, $handler, $middlewares);
    }

    public function post(string $path, array|callable $handler, array $middlewares = []): void
    {
        $this->addRoute('POST', $path, $handler, $middlewares);
    }

    private function addRoute(string $method, string $path, array|callable $handler, array $middlewares): void
    {
        // Normalisasi path
        $path = '/' . trim($path, '/');
        if ($path === '//') {
            $path = '/';
        }

        $this->routes[] = [
            'method' => $method,
            'path' => $path,
            'handler' => $handler,
            'middlewares' => $middlewares,
        ];
    }

    public function dispatch(Request $request): void
    {
        $requestMethod = $request->method();
        if ($requestMethod === 'HEAD') {
            $requestMethod = 'GET';
        }
        $requestPath = $request->path();

        foreach ($this->routes as $route) {
            if ($route['method'] !== $requestMethod) {
                continue;
            }

            $pattern = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '(?P<$1>[^/]+)', $route['path']);
            $pattern = '#^' . $pattern . '$#';

            if (preg_match($pattern, $requestPath, $matches)) {
                // Jalankan middlewares
                $this->runMiddlewares($route['middlewares']);

                // Filter parameter numerik dari regex matches
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);

                $handler = $route['handler'];

                if (is_callable($handler)) {
                    call_user_func_array($handler, array_merge([$request], $params));
                    return;
                }

                if (is_array($handler)) {
                    [$controllerClass, $action] = $handler;
                    if (!class_exists($controllerClass)) {
                        throw new RuntimeException("Controller [{$controllerClass}] tidak ditemukan.");
                    }
                    $controller = new $controllerClass();
                    if (!method_exists($controller, $action)) {
                        throw new RuntimeException("Method [{$action}] tidak ditemukan pada controller [{$controllerClass}].");
                    }
                    call_user_func_array([$controller, $action], array_merge([$request], $params));
                    return;
                }
            }
        }

        // 404 Not Found
        http_response_code(404);
        View::render('errors/404', ['title' => 'Halaman Tidak Ditemukan'], null);
    }

    private function runMiddlewares(array $middlewares): void
    {
        foreach ($middlewares as $middleware) {
            switch ($middleware) {
                case 'auth':
                    if (!Auth::check()) {
                        Session::flash('error', 'Silakan login terlebih dahulu untuk mengakses sistem.');
                        Response::redirect('/login');
                    }
                    break;

                case 'guest':
                    if (Auth::check()) {
                        Response::redirect('/dashboard');
                    }
                    break;

                case 'admin':
                    if (!Auth::check() || !Auth::isAdmin()) {
                        Session::flash('error', 'Akses ditolak. Fitur ini hanya untuk Administrator.');
                        Response::redirect('/dashboard');
                    }
                    break;
            }
        }
    }
}

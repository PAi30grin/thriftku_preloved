<?php
class Router
{
    private array $routes = [];

    public function add(string $method, string $path, string $controller, string $action): void
    {

        $pattern = preg_replace('#\{[a-zA-Z_]+\}#', '([^/]+)', $path);
        $trimmed = $pattern === '/' ? '/' : rtrim($pattern, '/');
        $pattern = '#^' . $trimmed . '$#';
        $this->routes[] = [
            'method' => strtoupper($method),
            'pattern' => $pattern,
            'controller' => $controller,
            'action' => $action,
        ];
    }

    public function get(string $path, string $controller, string $action): void
    {
        $this->add('GET', $path, $controller, $action);
    }

    public function post(string $path, string $controller, string $action): void
    {
        $this->add('POST', $path, $controller, $action);
    }

    public function dispatch(): void
    {
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        $basePath = rtrim(parse_url(BASE_URL, PHP_URL_PATH), '/');
        if ($basePath !== '' && strpos($uri, $basePath) === 0) {
            $uri = substr($uri, strlen($basePath));
        }
        $uri = rtrim($uri, '/');
        if ($uri === '') {
            $uri = '/';
        }
        $method = $_SERVER['REQUEST_METHOD'];

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) continue;
            if (preg_match($route['pattern'], $uri, $matches)) {
                array_shift($matches);
                $controllerClass = $route['controller'];
                $controllerFile = __DIR__ . '/../Controllers/' . $controllerClass . '.php';
                if (!file_exists($controllerFile)) {
                    $this->notFound();
                }
                require_once $controllerFile;
                $controller = new $controllerClass();
                $action = $route['action'];
                call_user_func_array([$controller, $action], $matches);
                return;
            }
        }
        $this->notFound();
    }

    private function notFound(): void
    {
        http_response_code(404);
        echo '<h1>404 - Halaman tidak ditemukan</h1>';
        echo '<a href="' . BASE_URL . '/">Kembali ke beranda</a>';
        exit;
    }
}

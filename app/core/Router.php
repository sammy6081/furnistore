<?php
namespace App\Core;

class Router {
    private $routes = [];

    public function get($path, $handler) {
        $this->addRoute('GET', $path, $handler);
    }

    public function post($path, $handler) {
        $this->addRoute('POST', $path, $handler);
    }

    private function addRoute($method, $path, $handler) {
        $this->routes[] = [
            'method' => $method,
            'path'   => $path,
            'handler'=> $handler
        ];
    }

    public function dispatch($uri, $method) {
        $uri = parse_url($uri, PHP_URL_PATH);

        foreach ($this->routes as $route) {
            if ($route['method'] === $method && preg_match($this->convertPathToRegex($route['path']), $uri, $matches)) {
                array_shift($matches); // remove full match
                return $this->callHandler($route['handler'], $matches);
            }
        }

        http_response_code(404);
        echo "404 Not Found";
    }

    private function convertPathToRegex($path) {
        // Convert /product/{slug} → regex
        $regex = preg_replace('#\{[^}]+\}#', '([^/]+)', $path);
        return "#^" . $regex . "$#";
    }

    private function callHandler($handler, $params) {
        if (is_callable($handler)) {
            return call_user_func_array($handler, $params);
        }

        if (is_string($handler)) {
            [$controller, $method] = explode('@', $handler);
            $controllerClass = "\\App\\Controllers\\{$controller}";
            if (class_exists($controllerClass)) {
                $instance = new $controllerClass();
                return call_user_func_array([$instance, $method], $params);
            }
        }

        throw new \Exception("Invalid route handler");
    }
}
?>
<?php
namespace Core;

class Router {
    private $routes = [];

    public function add($method, $uri, $controller, $action) {
        // Simple string replacement to handle optional parameters or exact matches
        // For simplicity in this vanilla app, we'll use regex for paths with ids
        $uri = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '(?P<\1>[a-zA-Z0-9_-]+)', $uri);
        $uri = str_replace('/', '\/', $uri);
        
        $this->routes[] = [
            'method' => $method,
            'uri' => '/^' . $uri . '$/',
            'controller' => "Controllers\\$controller",
            'action' => $action
        ];
    }

    public function dispatch($requestUri, $requestMethod) {
        // Remove query string
        $path = parse_url($requestUri, PHP_URL_PATH);
        // Remove BASE_URL if present
        if (strpos($path, BASE_URL) === 0) {
            $path = substr($path, strlen(BASE_URL));
        }
        if (empty($path)) {
            $path = '/';
        }

        foreach ($this->routes as $route) {
            if ($route['method'] === $requestMethod && preg_match($route['uri'], $path, $matches)) {
                $controllerName = $route['controller'];
                $actionName = $route['action'];

                // Filter out numeric keys from matches to pass as params
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);

                if (class_exists($controllerName)) {
                    $controller = new $controllerName();
                    if (method_exists($controller, $actionName)) {
                        call_user_func_array([$controller, $actionName], [$params]);
                        return;
                    }
                }
            }
        }
        
        // Handle 404
        http_response_code(404);
        echo "404 Not Found";
    }
}

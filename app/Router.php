<?php
/**
 * Application Router
 */

namespace App;

use Exception;

class Router
{
    protected $routes = [];
    protected $currentRoute = null;

    /**
     * Register GET route
     * 
     * @param string $path
     * @param string $controller
     * @param string $method
     */
    public function get($path, $controller, $method)
    {
        $this->registerRoute('GET', $path, $controller, $method);
    }

    /**
     * Register POST route
     * 
     * @param string $path
     * @param string $controller
     * @param string $method
     */
    public function post($path, $controller, $method)
    {
        $this->registerRoute('POST', $path, $controller, $method);
    }

    /**
     * Register route
     * 
     * @param string $httpMethod
     * @param string $path
     * @param string $controller
     * @param string $method
     */
    protected function registerRoute($httpMethod, $path, $controller, $method)
    {
        $this->routes[] = [
            'method' => $httpMethod,
            'path' => $path,
            'controller' => $controller,
            'action' => $method
        ];
    }

    /**
     * Dispatch request
     * 
     * @param string $method
     * @param string $path
     */
    public function dispatch($method = null, $path = null)
    {
        $method = $method ?? $_SERVER['REQUEST_METHOD'];
        $path = $path ?? parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
        $basePath = '/' . trim(str_replace('index.php', '', $scriptName), '/');

        if ($basePath !== '/' && $basePath !== '' && strpos($path, $basePath) === 0) {
            $path = substr($path, strlen($basePath));
        }

        $path = preg_replace('#^/(astrology-app/public|astrology-app|public)#', '', $path);
        $path = '/' . trim($path, '/');

        foreach ($this->routes as $route) {
            if ($this->matchRoute($method, $path, $route)) {
                return $this->callController($route);
            }
        }

        // Route not found
        http_response_code(404);
        echo 'Route not found: ' . $method . ' ' . $path;
        exit;
    }

    /**
     * Match route pattern
     * 
     * @param string $method
     * @param string $path
     * @param array $route
     * @return bool
     */
    protected function matchRoute($method, $path, $route)
    {
        if ($route['method'] !== $method) {
            return false;
        }

        // Convert route pattern to regex
        $pattern = preg_replace('/\{([a-zA-Z_]+)\}/', '(?P<$1>[^/]+)', $route['path']);
        $pattern = '#^' . $pattern . '$#';

        if (preg_match($pattern, $path, $matches)) {
            // Store named parameters in $_GET
            foreach ($matches as $key => $value) {
                if (!is_numeric($key)) {
                    $_GET[$key] = $value;
                }
            }
            return true;
        }

        return false;
    }

    /**
     * Call controller action
     * 
     * @param array $route
     * @return mixed
     * @throws Exception
     */
    protected function callController($route)
    {
        $controllerClass = 'App\\Controllers\\' . $route['controller'];
        $method = $route['action'];

        if (!class_exists($controllerClass)) {
            throw new Exception('Controller not found: ' . $controllerClass);
        }

        $controller = new $controllerClass();

        if (!method_exists($controller, $method)) {
            throw new Exception('Action not found: ' . $method);
        }

        return call_user_func([$controller, $method]);
    }
}

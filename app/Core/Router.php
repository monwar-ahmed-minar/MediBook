<?php
// ============================================================
// app/Core/Router.php
// The Router decides WHICH controller to call based on the URL
// ============================================================

class Router {
    
    private $routes = [];
    
    public function get($path, $handler) {
        $this->routes['GET'][$path] = $handler;
    }
    
    public function post($path, $handler) {
        $this->routes['POST'][$path] = $handler;
    }
    
    // -------------------------------------------------------
    // dispatch()
    // Reads the current URL and calls the right controller
    // -------------------------------------------------------
    public function dispatch() {
        // Step 1: Strip query string from URI cleanly
        // parse_url is safer than strtok - handles all edge cases
        $requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        // Step 2: Get the base path (e.g. "/my-project")
        $basePath = rtrim(parse_url(BASE_URL, PHP_URL_PATH), '/');

        // Step 3: Remove base path prefix from URI
        // "/my-project/appointment/book" becomes "/appointment/book"
        if ($basePath !== '' && strpos($requestUri, $basePath) === 0) {
            $requestUri = substr($requestUri, strlen($basePath));
        }

        // Step 4: Trim slashes to get clean path e.g. "appointment/book"
        $path = trim($requestUri, '/');

        // Empty path = home page
        if ($path === '') {
            $path = 'home';
        }

        // GET or POST
        $method = $_SERVER['REQUEST_METHOD'];
        
        // Look for exact match first
        if (isset($this->routes[$method][$path])) {
            $this->callHandler($this->routes[$method][$path]);
        } else {
            // Try dynamic routes like "appointment/view/{id}"
            $matched = $this->matchDynamicRoute($method, $path);
            if (!$matched) {
                $this->show404();
            }
        }
    }
    
    // -------------------------------------------------------
    // matchDynamicRoute()
    // Handles URLs with {id} parameters
    // -------------------------------------------------------
    private function matchDynamicRoute($method, $path) {
        if (!isset($this->routes[$method])) return false;
        
        foreach ($this->routes[$method] as $route => $handler) {
            $pattern = preg_replace('/\{[^}]+\}/', '([^/]+)', $route);
            $pattern = '#^' . $pattern . '$#';
            
            if (preg_match($pattern, $path, $matches)) {
                array_shift($matches);
                $this->callHandler($handler, $matches);
                return true;
            }
        }
        return false;
    }
    
    // -------------------------------------------------------
    // callHandler()
    // Loads controller file and calls the method
    // -------------------------------------------------------
    private function callHandler($handler, $params = []) {
        [$controllerName, $method] = explode('@', $handler);
        
        $controllerFile = __DIR__ . '/../Controllers/' . $controllerName . '.php';
        
        if (!file_exists($controllerFile)) {
            die("<h2 style='font-family:sans-serif;color:red'>Controller not found: Controllers/{$controllerName}.php</h2>");
        }
        
        require_once $controllerFile;
        $controller = new $controllerName();
        
        if (!method_exists($controller, $method)) {
            die("<h2 style='font-family:sans-serif;color:red'>Method '{$method}' not found in {$controllerName}.</h2>");
        }
        
        call_user_func_array([$controller, $method], $params);
    }
    
    private function show404() {
        http_response_code(404);
        require_once __DIR__ . '/../Views/errors/404.php';
    }
}

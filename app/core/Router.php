<?php

class Router {
    private $routes = [];

    public function get($uri, $action) {
        $this->routes['GET'][$uri] = $action;
    }

    public function post($uri, $action) {
        $this->routes['POST'][$uri] = $action;
    }

    public function put($uri, $action) {
        $this->routes['PUT'][$uri] = $action;
    }

    public function delete($uri, $action) {
        $this->routes['DELETE'][$uri] = $action;
    }

    public function run() {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        $uri = str_replace('/streaming-backend/public', '', $uri);

        if (isset($this->routes[$method][$uri])) {
            [$controller, $methodName] = explode('@', $this->routes[$method][$uri]);
            require_once __DIR__ . "/../controllers/$controller.php";
            call_user_func([new $controller, $methodName]);
        } else {
            http_response_code(404);
            echo json_encode(["error" => "Route not found"]);
        }
    }
}

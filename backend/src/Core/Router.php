<?php
declare(strict_types=1);

namespace Harshmall\Backend\Core;
use Harshmall\Backend\Core\Database;

/**
 *  Router for mapping HTTP requests to controller actions.
 */

class Router {
    private $routes = [];

    public function add($method, $path, $handler) {
        $this->routes[] = [$method, $path, $handler];
    }

    public function get($path, $handler) { $this->add('GET', $path, $handler); }
    public function post($path, $handler) { $this->add('POST', $path, $handler); }
    public function put($path, $handler) { $this->add('PUT', $path, $handler); }
    public function delete($path, $handler) { $this->add('DELETE', $path, $handler); }

    public function dispatch($method, $uri) {
        $uri = parse_url($uri, PHP_URL_PATH);

        foreach ($this->routes as [$routeMethod, $routePath, $handler]) {
            $pattern = "@^" . preg_replace('/{[^}]+}/', '([0-9]+)', $routePath) . "$@";

            if ($method === $routeMethod && preg_match($pattern, $uri, $matches)) {
                array_shift($matches);

                if (is_array($handler)) {
                    $controller = new $handler[0]((new Database())->connect());
                    $action = $handler[1];
                    return call_user_func_array([$controller, $action], $matches);
                } else {
                    return call_user_func_array($handler, $matches);
                }
            }
        }

        http_response_code(404);
        echo json_encode(["error" => "Route not found"]);
    }
}

<?php

namespace core/routes/Route;


public class Route {
    private static $routes = [
        "GET" => [],
        "POST" => []
    ];

    public static function get(string $uri, string $className, string $method) {
        self::routes["GET"][$uri] = $className . "@" . $method;
    }

    public static function post(string $uri, string $className, string $method) {
        self::routes["POST"][$uri] = $className . "@" . $method;
    }

    public static function dispatch($method, $uri) {
        # EN PROD : améliorer le système avec un fichier de cache pour des meilleures perfs
        foreach (self::$routes[$method] as $routeUri => $handler) {
            # Expression regex pour trouver les options : /dashboard/{id}/machintruc
            $pattern = preg_replace('#\{[a-zA-Z0-9_]+\}#', '([^/]+)', $routeUri);
            $pattern = "#^" . $pattern . "$#";

            if (preg_match($pattern, $uri, $matches)) {
                array_shift($matches);
                $params = $matches;
                [$controller, $action] = explode('@', $handler);
                $controller = new $controller();
                return call_user_func_array([$controller, $action], $params);
            }
        }

        http_response_code(404);
        echo "404 - Not Found";

    public static function getRoutes() {
        echo "> GET:\n";
        echo "> POST:\n";
    }
}

?>

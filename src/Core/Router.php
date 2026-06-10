<?php

namespace App\Core;

class Router
{
    private static $routes = [];

    public static function get(string $uri, string $handler)
    {
        self::$routes[] = [
            'method' => 'GET',
            'uri' => $uri,
            'handler' => $handler
        ];
    }
    public static function post(string $uri, string $handler)
    {
        self::$routes[] = [
            'method' => 'POST',
            'uri' => $uri,
            'handler' => $handler
        ];
    }

    public static function dispatch(string $method, string $uri)
    {
        //loop through self::$routes
        foreach (self::$routes as $route) {
            if ($method === $route['method'] && $uri === $route['uri']) {
                $parts = explode('@', $route['handler']);
                $class = $parts[0];
                $action = $parts[1];

                if (!class_exists($class)) {
                    http_response_code(500);
                    Response::json(['error' => 'Controller not found']);
                    return;
                }

                if (!method_exists($class, $action)) {
                    http_response_code(500);
                    Response::json(['error' => 'Method not found']);
                    return;
                }

                $instance = new $class();
                $instance->$action(new Request());
                return;
            }
        }
        http_response_code(404);
        Response::json(['error' => 'Route not found'], 404);
    }
}

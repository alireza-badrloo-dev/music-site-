<?php
namespace Core;

class Router
{
    protected static $routes = [];

    protected static function addroutes($route,$controller,$action,$method,$middleware){
        self::$routes[$method][$route] = ["controller" => $controller, "action" => $action , "middleware" => $middleware];
    }
    public static function get($route, $controller, $action ,$middleware = "")
    {
        self::addroutes($route,$controller,$action, "GET" , $middleware);
    }

    public static function post($route, $controller, $action, $middleware = "")
    {
        self::addroutes($route,$controller,$action,"POST", $middleware);
    }

    public static function dispatch()
    {
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH); // حذف query string
        $base = '/final/public'; // مسیر پروژه
        $uri = str_replace($base, '', $uri);
        $uri = '/' . trim($uri, '/');

        $method = $_SERVER["REQUEST_METHOD"];
        if ($method == "POST") {
            if (!isset($_POST["csrf_token"]) OR $_POST["csrf_token"] != $_SESSION["csrf_token"]) {
                die("CSRF Attack Detected!");
            }
        }
        foreach (self::$routes[$method] as $routes => $value) {
            $pattern = "#^" . preg_replace("/\{([a-zA-Z]+)\}/", "(?P<$1>[^/]+)", $routes) . "$#";
            if (preg_match($pattern, $uri, $matches)) {
                $params = array_filter($matches, "is_string", ARRAY_FILTER_USE_KEY);
                $controller = $value["controller"];
                $action = $value["action"];
                $middleware = $value["middleware"];
                if ($middleware) {
                    $middleware =  new $middleware();
                    $middleware->Handle();
                }
                $controller = new $controller();
                return call_user_func_array([$controller, $action], array_values($params));
            }
        }

        http_response_code(404);
        die("Route Not Found");
    }

}

<?php

require_once __DIR__ . '/../Controllers/HomeController.php';

class Router {
    public static function route($url) {
        $routes = require __DIR__ . '/../../routes/web.php';

        if (array_key_exists($url, $routes)) {
            $controller = $routes[$url];
            return (new $controller)->index();
        }

        http_response_code(404);
        echo "404 - Page not found";
    }
}

?>
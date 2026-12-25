<?php
class Route{
    function start(){
        $url = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $script = $_SERVER['SCRIPT_NAME'];
        $tail = strpos($url, $script) === 0 ? substr($url, strlen($script)) : '';
        $route = explode('/', trim($tail, '/'));

        $controller_name = !empty($route[0]) ? $route[0] : CONTROLLERDEFAULT;
        $action = !empty($route[1]) ? $route[1] : ACTIONDEFAULT;

        $controller_path = 'controllers/'.strtolower(basename($controller_name)).'.php';
        $model_path = 'models/'.strtolower(basename($controller_name)).'.php';

        if(file_exists($model_path)){
            include $model_path;
        }

        if(file_exists($controller_path)){
            include $controller_path;
            $controller_name .= 'Controller';
            $controller = new $controller_name;

            if(method_exists($controller, $action)){
                $controller->$action();
                return;
            }
        }

        header('HTTP/1.0 404 Not Found');
        echo '404';
    }
}

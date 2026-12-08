<?php

use classes\Config;

const DOMAIN_CONTROLLERS = [
    'sudoku.5-5.su' => SudokuController::class,
    'skipbo.5-5.su' => SkipboController::class,
];

include_once __DIR__ . '/autoload.php';

!defined('ROOT_DIR') ? define('ROOT_DIR', __DIR__) : '';

if (Config::isDev()) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
}

$host = $_SERVER['HTTP_HOST'] ?? '';
$defaultController = DOMAIN_CONTROLLERS[$host] ?? BaseController::DEFAULT_CONTROLLER;

$path = parse_url($_SERVER['REQUEST_URI'])['path'];
$pathParts = explode('/', $path);
if (strpos($pathParts[1], 'ndex.php')) {
    header('HTTP/1.0 403 Forbidden');

    print_r($pathParts);
    echo 'Access denied - index.php';

    exit;
}

$controller = ($pathParts[1] ?? false)
    ? (ucfirst($pathParts[1]) . 'Controller')
    : $defaultController;

$action = ($pathParts[2] ?? '') ?: $controller::DEFAULT_ACTION;
$subAction = $pathParts[3] ?? '';

if (class_exists($controller) && method_exists($controller, $action . 'Action')) {
    $res = (new $controller(
        $action, $_REQUEST + ($subAction ? [BaseController::SUB_ACTION_PARAM => $subAction] : [])
    ))->Run();

    print is_array($res) ? json_encode($res, JSON_UNESCAPED_UNICODE) : $res;
} else {
    header('HTTP/1.0 403 Forbidden');
    print_r(['$pathParts' => $pathParts, '$controller' => $controller, '$action' => $action]);
    echo 'Access denied';
}

exit();


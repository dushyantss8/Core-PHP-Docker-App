<?php

declare(strict_types=1);

use App\App;
use App\Container;
use App\Router;

require __DIR__ . "/../vendor/autoload.php";

// Constants
define('VIEW_PATH', dirname(__DIR__) . '/views');

$container = new Container();
$router = new Router($container);

// New, instead register routes from attributes
$router->registerRoutesFromControllerAttributes(
    [
        \App\Controllers\HomeController::class,
        \App\Controllers\GeneratorController::class,
        \App\Controllers\InvoiceController::class,
        \App\Controllers\UserController::class
    ]
);

$app = new App(
    $container,
    router: $router,
    request: [
        'uri' => $_SERVER['REQUEST_URI'],
        'method' => $_SERVER['REQUEST_METHOD'],
    ]
);

$app->boot()->run();





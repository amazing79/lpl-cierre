<?php

declare(strict_types=1);

use App\Controllers\Error404Controller;
use GuzzleHttp\Psr7\ServerRequest;
use HttpSoft\Emitter\SapiEmitter;
use League\Route\Http\Exception\NotFoundException;
use League\Route\Router;
use App\Controllers\HomeController;
use App\Controllers\ProductController;

ini_set("display_errors", 1);

require dirname(__DIR__) . '/vendor/autoload.php';

$request = ServerRequest::fromGlobals();

$router = new Router();
//Forma mas comun, indicar valores como array clase, y metodo
$router->get('/', [HomeController::class, "index"]);
//otra forma que se puede ver en otros frameworks
$router->get( '/products', "App\Controllers\ProductController::index");
$router->get('/products/{id:number}', [ProductController::class, "show"]);

try {
    $response = $router->dispatch($request);
} catch(NotFoundException $e) {
    $controller = new Error404Controller();
    $response = $controller->index();
  
} finally{
    $emitter = new SapiEmitter();
    $emitter->emit($response);
}

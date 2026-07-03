<?php

declare(strict_types=1);

use GuzzleHttp\Psr7\Response;
use GuzzleHttp\Psr7\ServerRequest;
use GuzzleHttp\Psr7\Utils;
use HttpSoft\Emitter\SapiEmitter;
use League\Route\Http\Exception\NotFoundException;
use League\Route\Router;

ini_set("display_errors", 1);

require dirname(__DIR__) . '/vendor/autoload.php';

$request = ServerRequest::fromGlobals();
/*
$path = $request->getUri()->getPath();
$page = match($path) {
    "/" => "Home",
    "/products" => "Productos",
    "/products/show" => "Product",
    default => "404"
};
*/
$router = new Router();

$router->map('GET', '/', function() {
    ob_start();
    require_once dirname(__DIR__) ."/Home.php";

    $content = ob_get_clean();
    $stream = Utils::streamFor($content);
    $response = new Response();
    $response = $response->withStatus(418)
                    ->withHeader("X-Powered-By", "PHP")
                    ->withBody($stream);
    return $response;
});


$router->get( '/products', function() {
     ob_start();
    require_once dirname(__DIR__) ."/Productos.php";

    $content = ob_get_clean();
    $stream = Utils::streamFor($content);
    $response = new Response();
    $response = $response->withStatus(418)
                    ->withHeader("X-Powered-By", "PHP")
                    ->withBody($stream);
    return $response;
});

$router->get('/products/{id:number}', function ($request, $args) {
     ob_start();
    require_once dirname(__DIR__) ."/Product.php";

    $content = ob_get_clean();
    $stream = Utils::streamFor($content);
    $response = new Response();
    $response = $response->withStatus(418)
                    ->withHeader("X-Powered-By", "PHP")
                    ->withBody($stream);
    return $response;
});

try {
    $response = $router->dispatch($request);
    $emitter = new SapiEmitter();
    $emitter->emit($response);

} catch(NotFoundException $e) {
     ob_start();
    require_once dirname(__DIR__) ."/404.php";

    $content = ob_get_clean();
    $stream = Utils::streamFor($content);
    $response = new Response();
    $response = $response->withStatus(418)
                    ->withHeader("X-Powered-By", "PHP")
                    ->withBody($stream);
    $emitter = new SapiEmitter();
    $emitter->emit($response);
}

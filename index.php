<?php
require_once 'vendor/autoload.php';
require_once 'controllers/dispositivosController.php';

use MiladRahimi\PhpRouter\Router;
use Laminas\Diactoros\Response\JsonResponse;

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}


$router = Router::create();

$router->get('/', function () {
    return new JsonResponse(['message' => 'ok']);
});

$router->get('/dispositivos',[dispositivosController::class,'obtenerDispositivos']);

$router->get('/dispositivos/{id}',[dispositivosController::class,'obtenerDispositivo']);

$router->post('/dispositivos',[dispositivosController::class,'cargarDispositivo']);

$router->delete('/dispositivos/{id}',[dispositivosController::class,'eliminarDispositivo']);

$router->dispatch();
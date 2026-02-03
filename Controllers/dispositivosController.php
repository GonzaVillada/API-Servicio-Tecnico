<?php

use Laminas\Diactoros\Response\JsonResponse;
use Laminas\Diactoros\ServerRequest;

require_once __DIR__ . '/../models/Dispositivos.php';

class dispositivosController
{
   
    public function obtenerDispositivos()
    {
        $dispositivos = new Dispositivos;
        return new JsonResponse($dispositivos->get());
    }

   
    public function obtenerDispositivo($id)
    {
        
        if (!preg_match('/^[1-9]\d*$/', $id)) {
            return new JsonResponse(['message' => 'ID inválido'], 400);
        }

        $dispositivos = new Dispositivos;
        $resultado = $dispositivos->getById($id);

        if ($resultado) {
            return new JsonResponse($resultado);
        } else {
            return new JsonResponse(['message' => 'Dispositivo no encontrado'], 404);
        }
    }

    
    public function cargarDispositivo(ServerRequest $request)
    {
        $data = $request->getParsedBody();

       
        if (empty($data)) {
            $json = $request->getBody()->getContents();
            $data = json_decode($json) ?? [];
        }

       
        $tipo = $data->tipo ?? null;
        $marca = $data->marca ?? '';
        $modelo = $data->modelo ?? '';
        $problema = $data->problema ?? '';
        $cliente = $data->cliente ?? null;

        if (!preg_match('/^[1-9]\d*$/', $tipo)) {
            return new JsonResponse(['message' => 'Tipo inválido'], 400);
        }

        if (!preg_match('/^[A-Za-z0-9ÁÉÍÓÚáéíóúÑñ!@#$%^&*(),.?":{}|<>_\-+=\[\]¿?¡!\\\\\'\/\s]+$/u', $marca)) {
            return new JsonResponse(['message' => 'Marca inválida'], 400);
        }

        if (!preg_match('/^[A-Za-z0-9ÁÉÍÓÚáéíóúÑñ!@#$%^&*(),.?":{}|<>_\-+=\[\]¿?¡!\\\\\'\/\s]+$/u', $modelo)) {
            return new JsonResponse(['message' => 'Modelo inválido'], 400);
        }

        if (!preg_match('/^[A-Za-z0-9ÁÉÍÓÚáéíóúÑñ!@#$%^&*(),.?":{}|<>_\-+=\[\]¿?¡!\\\\\'\/\s]+$/u', $problema)) {
            return new JsonResponse(['message' => 'Problema inválido'], 400);
        }

        if (!preg_match('/^[1-9]\d*$/', $cliente)) {
            return new JsonResponse(['message' => 'Cliente inválido'], 400);
        }

        $dispositivos = new Dispositivos;
        $resultado = $dispositivos->create($tipo, $marca, $modelo, $problema, $cliente);

        return new JsonResponse($resultado);
    }

    public function eliminarDispositivo($id)
    {
        if (!preg_match('/^[1-9]\d*$/', $id)) {
            return new JsonResponse(['message' => 'ID inválido'], 400);
        }

        $dispositivos = new Dispositivos;
        $resultado = $dispositivos->delete($id);

        if ($resultado) {
            return new JsonResponse(['message' => 'Dispositivo eliminado']);
        } else {
            return new JsonResponse(['message' => 'Error al eliminar el dispositivo'], 500);
        }
    }
}

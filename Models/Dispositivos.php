<?php

require_once __DIR__ . "/../settings/db.php";

class Dispositivos 
{
    protected $connection;

    public function __construct()
    {
        $this->connection = db::connect();
    }

    public function get()
    {
        try {
            $query = 'SELECT 
                        d.id,
                        d.marca,
                        d.modelo,
                        d.problema,
                        t.nombre AS tipo_dispositivo,
                        c.nombre AS nombre_cliente,
                        c.apellido AS apellido_cliente,
                        c.telefono AS telefono_cliente
                      FROM dispositivo d
                      INNER JOIN tipo t ON d.tipo = t.id_tipo
                      INNER JOIN cliente c ON d.cliente = c.id_cliente
                      ORDER BY d.id DESC';

            $stmt = $this->connection->prepare($query);
            $stmt->execute();

            if ($stmt->errno) {
                throw new Exception($stmt->error);
            }

            $resultado = $stmt->get_result();
            $data_array = [];

            while ($data = $resultado->fetch_assoc()) {
                $data_array[] = $data;
            }

            return $data_array;

        } catch (Exception $e) {
            error_log("Error en get(): " . $e->getMessage());
            return [];
        }
    }

    public function getById($id)
{
    try {
        $query = 'SELECT 
                    d.id,
                    d.marca,
                    d.modelo,
                    d.problema,
                    t.nombre AS tipo_dispositivo,
                    c.nombre AS nombre_cliente,
                    c.apellido AS apellido_cliente,
                    c.telefono AS telefono_cliente
                  FROM dispositivo d
                  INNER JOIN tipo t ON d.tipo = t.id_tipo
                  INNER JOIN cliente c ON d.cliente = c.id_cliente
                  WHERE d.id = ?';

        $stmt = $this->connection->prepare($query);

        if (!$stmt) {
            throw new Exception("Error al preparar la consulta: " . $this->connection->error);
        }

       
        $stmt->bind_param("i", $id);
        $stmt->execute();

        if ($stmt->errno) {
            throw new Exception($stmt->error);
        }

        $resultado = $stmt->get_result();

        $data = $resultado->fetch_assoc();

        return $data ?: null;

    } catch (Exception $e) {
        error_log("Error en getById(): " . $e->getMessage());
        return null;
    }
}

public function create($tipo, $marca, $modelo, $problema, $cliente)
{
    try {
        $query = 'INSERT INTO dispositivo (tipo, marca, modelo, problema, cliente)
                  VALUES (?, ?, ?, ?, ?)';

        $stmt = $this->connection->prepare($query);

        if (!$stmt) {
            throw new Exception("Error al preparar la consulta: " . $this->connection->error);
        }

        
        $stmt->bind_param("isssi", $tipo, $marca, $modelo, $problema, $cliente);
        $stmt->execute();

        if ($stmt->errno) {
            throw new Exception($stmt->error);
        }


        return ['message' => 'Dispositivo guardado'];

    } catch (Exception $e) {
        error_log("Error en create(): " . $e->getMessage());
        return false;
    }
}

public function delete($id)
{
    try {
        $query = 'DELETE FROM dispositivo WHERE id = ?';

        $stmt = $this->connection->prepare($query);

        if (!$stmt) {
            throw new Exception("Error al preparar la consulta: " . $this->connection->error);
        }

        $stmt->bind_param("i", $id);
        $stmt->execute();

        if ($stmt->errno) {
            throw new Exception($stmt->error);
        }

        return ['message' => 'dispositivo eliminado'];

    } catch (Exception $e) {
        error_log("Error en delete(): " . $e->getMessage());
        return false;
    }
}



}

<?php

class VerificacionCorreoModel
{
    private $db;

    public function __construct(PDO $conexionPDO)
    {
        $this->db = $conexionPDO;
        $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    public function guardarCodigo(string $correo, string $codigo_hash, string $fecha_expiracion): bool
    {
        try {
            // Eliminar códigos previos para el mismo correo para mantener la tabla limpia
            $this->eliminarCodigosCorreo($correo);

            $query = "INSERT INTO verificacion_correos (correo_electronico, codigo_hash, fecha_expiracion, intentos, es_verificado)
                      VALUES (:correo, :codigo_hash, :fecha_expiracion, 0, 0)";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':correo', $correo, PDO::PARAM_STR);
            $stmt->bindParam(':codigo_hash', $codigo_hash, PDO::PARAM_STR);
            $stmt->bindParam(':fecha_expiracion', $fecha_expiracion, PDO::PARAM_STR);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error en VerificacionCorreoModel::guardarCodigo -> " . $e->getMessage());
            return false;
        }
    }

    public function obtenerUltimoCodigo(string $correo): ?array
    {
        try {
            $query = "SELECT * FROM verificacion_correos WHERE correo_electronico = :correo ORDER BY id DESC LIMIT 1";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':correo', $correo, PDO::PARAM_STR);
            $stmt->execute();
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            return $resultado ?: null;
        } catch (PDOException $e) {
            error_log("Error en VerificacionCorreoModel::obtenerUltimoCodigo -> " . $e->getMessage());
            return null;
        }
    }

    public function incrementarIntentos(int $id): bool
    {
        try {
            $query = "UPDATE verificacion_correos SET intentos = intentos + 1 WHERE id = :id";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error en VerificacionCorreoModel::incrementarIntentos -> " . $e->getMessage());
            return false;
        }
    }

    public function marcarVerificado(int $id): bool
    {
        try {
            $query = "UPDATE verificacion_correos SET es_verificado = 1 WHERE id = :id";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error en VerificacionCorreoModel::marcarVerificado -> " . $e->getMessage());
            return false;
        }
    }

    public function estaVerificado(string $correo): bool
    {
        try {
            date_default_timezone_set('America/Argentina/Buenos_Aires');
            $ahora = date('Y-m-d H:i:s');
            $query = "SELECT id FROM verificacion_correos 
                      WHERE correo_electronico = :correo 
                        AND es_verificado = 1 
                        AND fecha_expiracion > :ahora 
                      ORDER BY id DESC LIMIT 1";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':correo', $correo, PDO::PARAM_STR);
            $stmt->bindParam(':ahora', $ahora, PDO::PARAM_STR);
            $stmt->execute();
            return (bool)$stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en VerificacionCorreoModel::estaVerificado -> " . $e->getMessage());
            return false;
        }
    }

    public function eliminarCodigosCorreo(string $correo): bool
    {
        try {
            $query = "DELETE FROM verificacion_correos WHERE correo_electronico = :correo";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':correo', $correo, PDO::PARAM_STR);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error en VerificacionCorreoModel::eliminarCodigosCorreo -> " . $e->getMessage());
            return false;
        }
    }
}

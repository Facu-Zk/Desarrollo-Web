<?php

class RecuperacionContrasenaModel
{
    private $db;

    public function __construct(PDO $conexionPDO)
    {
        $this->db = $conexionPDO;
        $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    public function obtenerUltimoCodigo(int $id_usuario)
    {
        try {
            $query = "SELECT * FROM recuperacion_contrasenas WHERE id_usuario = :id_usuario ORDER BY id DESC LIMIT 1";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en RecuperacionContrasenaModel::obtenerUltimoCodigo -> " . $e->getMessage());
            return false;
        }
    }

        public function guardarCodigo(int $id_usuario, string $codigo_hash, string $fecha_expiracion)
    {
        try {
            $this->db->beginTransaction();

            // Eliminar códigos anteriores del usuario
            $queryDelete = "DELETE FROM recuperacion_contrasenas WHERE id_usuario = :id_usuario";
            $stmtDelete = $this->db->prepare($queryDelete);
            $stmtDelete->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
            $stmtDelete->execute();

            // Insertar el nuevo código
            $queryInsert = "INSERT INTO recuperacion_contrasenas (id_usuario, codigo_hash, fecha_expiracion) VALUES (:id_usuario, :codigo_hash, :fecha_expiracion)";
            $stmtInsert = $this->db->prepare($queryInsert);
            $stmtInsert->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
            $stmtInsert->bindParam(':codigo_hash', $codigo_hash, PDO::PARAM_STR);
            $stmtInsert->bindParam(':fecha_expiracion', $fecha_expiracion, PDO::PARAM_STR);
            $stmtInsert->execute();

            $this->db->commit();
            return true;
        } catch (PDOException $e) {
            $this->db->rollBack();
            error_log("Error en RecuperacionContrasenaModel::guardarCodigo -> " . $e->getMessage());
            return false;
        }
    }

    public function eliminarCodigosUsuario(int $id_usuario)
    {
        try {
            $query = "DELETE FROM recuperacion_contrasenas WHERE id_usuario = :id_usuario";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error en RecuperacionContrasenaModel::eliminarCodigosUsuario -> " . $e->getMessage());
            return false;
        }
    }
}

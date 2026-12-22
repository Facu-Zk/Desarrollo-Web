<?php

class RolModel
{
    private $db;

    public function __construct(PDO $conexionPDO)
    {
        $this->db = $conexionPDO;
        $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    public function obtenerRolPorNombre(string $nombre_rol)
    {
        try {
            $query = "SELECT id FROM roles WHERE nombre_rol = :nombre_rol";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':nombre_rol', $nombre_rol, PDO::PARAM_STR);
            $stmt->execute();
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            return $resultado ? $resultado['id'] : null;
        } catch (PDOException $e) {
            error_log("Error en RolModel::obtenerRolPorNombre -> " . $e->getMessage());
            return null;
        }
    }
}

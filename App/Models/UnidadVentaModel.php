<?php

class UnidadVentaModel {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function obtenerUnidadesVenta() {
        $query = "SELECT id, nombre_unidad, simbolo_unidad FROM unidades_venta ORDER BY id ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorId($id) {
        $query = "SELECT id, nombre_unidad, simbolo_unidad FROM unidades_venta WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>

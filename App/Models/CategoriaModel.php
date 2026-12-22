<?php

class CategoriaModel {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function obtenerCategorias() {
        $query = "SELECT id, nombre_categoria FROM categorias ORDER BY nombre_categoria ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>

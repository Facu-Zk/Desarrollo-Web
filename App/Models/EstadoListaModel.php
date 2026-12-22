<?php

class EstadoListaModel {
    private $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    public function obtenerEstadosLista() {
        $query = "SELECT * FROM estados_lista";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>

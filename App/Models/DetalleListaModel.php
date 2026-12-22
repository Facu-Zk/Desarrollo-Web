<?php

class DetalleListaModel {
    private $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    public function agregarDetalleLista($id_lista, $id_producto, $cantidad, $precio_al_momento) {
        $query = "INSERT INTO detalle_listas (id_lista, id_producto, cantidad, precio_al_momento)
                  VALUES (:id_lista, :id_producto, :cantidad, :precio_al_momento)";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(":id_lista", $id_lista, PDO::PARAM_INT);
        $stmt->bindParam(":id_producto", $id_producto, PDO::PARAM_INT);
        $stmt->bindParam(":cantidad", $cantidad, PDO::PARAM_INT);
        $stmt->bindParam(":precio_al_momento", $precio_al_momento);
        return $stmt->execute();
    }

    public function obtenerDetallesPorListaId($id_lista) {
        $query = "SELECT dl.*, p.nombre_producto, p.codigo_local, p.url_imagen_producto, p.precio as precio_original, p.precio_oferta, p.en_oferta, p.id_estado_producto, uv.nombre_unidad, uv.simbolo_unidad
                  FROM detalle_listas dl
                  JOIN productos p ON dl.id_producto = p.id
                  LEFT JOIN unidades_venta uv ON p.id_unidad_venta = uv.id
                  WHERE dl.id_lista = :id_lista";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(":id_lista", $id_lista, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function eliminarDetallesPorListaId($id_lista) {
        $query = "DELETE FROM detalle_listas WHERE id_lista = :id_lista";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(":id_lista", $id_lista, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
?>
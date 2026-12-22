<?php

class ListaModel {
    private $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    public function crearLista($id_usuario_cliente, $id_estado_lista, $id_lista_forzado = null) {
        if ($id_lista_forzado !== null) {
            $query = "INSERT INTO listas (id, id_usuario_cliente, id_estado_lista, fecha_creacion) VALUES (:id, :id_usuario_cliente, :id_estado_lista, NOW())";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(":id", $id_lista_forzado, PDO::PARAM_INT);
            $stmt->bindParam(":id_usuario_cliente", $id_usuario_cliente, PDO::PARAM_INT);
            $stmt->bindParam(":id_estado_lista", $id_estado_lista, PDO::PARAM_INT);

            if ($stmt->execute()) {
                return $id_lista_forzado;
            }
            return false;
        }

        $query = "INSERT INTO listas (id_usuario_cliente, id_estado_lista, fecha_creacion) VALUES (:id_usuario_cliente, :id_estado_lista, NOW())";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(":id_usuario_cliente", $id_usuario_cliente, PDO::PARAM_INT);
        $stmt->bindParam(":id_estado_lista", $id_estado_lista, PDO::PARAM_INT);

        if ($stmt->execute()) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    public function actualizarEstadoLista($id_lista, $id_estado_lista, $id_estado_anterior = null) {
        $query = "UPDATE listas SET id_estado_lista = :id_estado_lista, id_estado_anterior = :id_estado_anterior WHERE id = :id_lista";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(":id_estado_lista", $id_estado_lista, PDO::PARAM_INT);

        if ($id_estado_anterior === null) {
            $stmt->bindValue(":id_estado_anterior", null, PDO::PARAM_NULL);
        } else {
            $stmt->bindParam(":id_estado_anterior", $id_estado_anterior, PDO::PARAM_INT);
        }

        $stmt->bindParam(":id_lista", $id_lista, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function actualizarEditadoPor($id_lista, $id_usuario) {
        $query = "UPDATE listas SET editado_por = :id_usuario WHERE id = :id_lista";
        $stmt = $this->db->prepare($query);

        if ($id_usuario === null) {
            $stmt->bindValue(":id_usuario", null, PDO::PARAM_NULL);
        } else {
            $stmt->bindParam(":id_usuario", $id_usuario, PDO::PARAM_INT);
        }

        $stmt->bindParam(":id_lista", $id_lista, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function actualizarVendedorFinal($id_lista, $id_vendedor) {
        $query = "UPDATE listas SET id_vendedor_final = :id_vendedor WHERE id = :id_lista";
        $stmt = $this->db->prepare($query);

        if ($id_vendedor === null) {
            $stmt->bindValue(":id_vendedor", null, PDO::PARAM_NULL);
        } else {
            $stmt->bindParam(":id_vendedor", $id_vendedor, PDO::PARAM_INT);
        }

        $stmt->bindParam(":id_lista", $id_lista, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function obtenerTodasLasListas() {
        $query = "SELECT l.*, el.nombre_estado,
                         COALESCE(du.razon_social, CONCAT(du.nombre, ' ', du.apellido)) as cliente,
                         (SELECT SUM(dl.cantidad * dl.precio_al_momento) FROM detalle_listas dl WHERE dl.id_lista = l.id) as total_estimado
                  FROM listas l
                  JOIN estados_lista el ON l.id_estado_lista = el.id
                  JOIN detalle_usuarios du ON l.id_usuario_cliente = du.id_usuario
                  ORDER BY l.fecha_creacion DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerHistorialListasUsuario($id_usuario_cliente) {
        $query = "SELECT l.*, el.nombre_estado FROM listas l
                  JOIN estados_lista el ON l.id_estado_lista = el.id
                  WHERE l.id_usuario_cliente = :id_usuario_cliente
                  ORDER BY l.fecha_creacion DESC";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(":id_usuario_cliente", $id_usuario_cliente, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerListaPorId($id_lista) {
        $query = "SELECT l.*, el.nombre_estado, el_ant.nombre_estado AS nombre_estado_anterior
                  FROM listas l
                  JOIN estados_lista el ON l.id_estado_lista = el.id
                  LEFT JOIN estados_lista el_ant ON l.id_estado_anterior = el_ant.id
                  WHERE l.id = :id_lista";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(":id_lista", $id_lista, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function obtenerListaPorIdParaActualizar(int $id_lista) {
        $query = "SELECT * FROM listas WHERE id = :id_lista FOR UPDATE";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(":id_lista", $id_lista, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function actualizarFechaCreacion(int $id_lista) {
        $query = "UPDATE listas SET fecha_creacion = NOW() WHERE id = :id_lista";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(":id_lista", $id_lista, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function eliminarLista($id_lista) {
        $query = "DELETE FROM listas WHERE id = :id_lista";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(":id_lista", $id_lista, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function bloquearLista($id_lista, $id_usuario) {
        $query = "UPDATE listas SET bloqueado_por_id = :id_usuario, fecha_bloqueo = NOW() WHERE id = :id_lista";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(":id_usuario", $id_usuario, PDO::PARAM_INT);
        $stmt->bindParam(":id_lista", $id_lista, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function desbloquearLista($id_lista) {
        $query = "UPDATE listas SET bloqueado_por_id = NULL, fecha_bloqueo = NULL WHERE id = :id_lista";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(":id_lista", $id_lista, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
?>
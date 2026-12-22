<?php

class ProductoModel {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function obtenerProductoPorId($id) {
        $query = "SELECT p.*, c.nombre_categoria, e.nombre_estado, uv.nombre_unidad, uv.simbolo_unidad
                  FROM productos p
                  LEFT JOIN categorias c ON p.id_categoria = c.id
                  LEFT JOIN estados_producto e ON p.id_estado_producto = e.id
                  LEFT JOIN unidades_venta uv ON p.id_unidad_venta = uv.id
                  WHERE p.id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function obtenerTodos() {
        $query = "SELECT p.*, c.nombre_categoria, e.nombre_estado, uv.nombre_unidad, uv.simbolo_unidad
                  FROM productos p
                  LEFT JOIN categorias c ON p.id_categoria = c.id
                  LEFT JOIN estados_producto e ON p.id_estado_producto = e.id
                  LEFT JOIN unidades_venta uv ON p.id_unidad_venta = uv.id
                  ORDER BY p.id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerProductoPorCodigoLocal($codigo_local) {
        $query = "SELECT * FROM productos WHERE codigo_local = :codigo_local LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':codigo_local', $codigo_local);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function crearProducto($id_categoria, $id_unidad_venta, $codigo_local, $nombre_producto, $descripcion, $detalles_tecnicos, $precio, $id_estado_producto, $url_imagen_producto, $proveedor, $creado_por) {
        $query = "INSERT INTO productos (id_categoria, id_unidad_venta, codigo_local, nombre_producto, descripcion, detalles_tecnicos, precio, id_estado_producto, url_imagen_producto, proveedor, creado_por)
                  VALUES (:id_categoria, :id_unidad_venta, :codigo_local, :nombre_producto, :descripcion, :detalles_tecnicos, :precio, :id_estado_producto, :url_imagen_producto, :proveedor, :creado_por)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id_categoria', $id_categoria);
        $stmt->bindParam(':id_unidad_venta', $id_unidad_venta);
        $stmt->bindParam(':codigo_local', $codigo_local);
        $stmt->bindParam(':nombre_producto', $nombre_producto);
        $stmt->bindParam(':descripcion', $descripcion);
        $stmt->bindParam(':detalles_tecnicos', $detalles_tecnicos);
        $stmt->bindParam(':precio', $precio);
        $stmt->bindParam(':id_estado_producto', $id_estado_producto);
        $stmt->bindParam(':url_imagen_producto', $url_imagen_producto);
        $stmt->bindParam(':proveedor', $proveedor);
        $stmt->bindParam(':creado_por', $creado_por);
        $stmt->execute();
        return $this->conn->lastInsertId();
    }

    public function actualizarProducto($id, $id_categoria, $id_unidad_venta, $codigo_local, $nombre_producto, $descripcion, $detalles_tecnicos, $precio, $precio_oferta, $en_oferta, $id_estado_producto, $url_imagen_producto, $proveedor, $editado_por) {
        $query = "UPDATE productos
                  SET id_categoria = :id_categoria,
                      id_unidad_venta = :id_unidad_venta,
                      codigo_local = :codigo_local,
                      nombre_producto = :nombre_producto,
                      descripcion = :descripcion,
                      detalles_tecnicos = :detalles_tecnicos,
                      precio = :precio,
                      precio_oferta = :precio_oferta,
                      en_oferta = :en_oferta,
                      id_estado_producto = :id_estado_producto,
                      url_imagen_producto = :url_imagen_producto,
                      proveedor = :proveedor,
                      editado_por = :editado_por
                  WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id_categoria', $id_categoria);
        $stmt->bindParam(':id_unidad_venta', $id_unidad_venta);
        $stmt->bindParam(':codigo_local', $codigo_local);
        $stmt->bindParam(':nombre_producto', $nombre_producto);
        $stmt->bindParam(':descripcion', $descripcion);
        $stmt->bindParam(':detalles_tecnicos', $detalles_tecnicos);
        $stmt->bindParam(':precio', $precio);
        $stmt->bindParam(':precio_oferta', $precio_oferta);
        $stmt->bindParam(':en_oferta', $en_oferta, PDO::PARAM_INT);
        $stmt->bindParam(':id_estado_producto', $id_estado_producto);
        $stmt->bindParam(':url_imagen_producto', $url_imagen_producto);
        $stmt->bindParam(':proveedor', $proveedor);
        $stmt->bindParam(':editado_por', $editado_por);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function darDeBaja($id, $dado_de_baja_por) {
        $query = "UPDATE productos SET id_estado_producto = 3, dado_de_baja_por = :dado_de_baja_por WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':dado_de_baja_por', $dado_de_baja_por);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function reactivar($id, $editado_por) {
        $query = "UPDATE productos SET id_estado_producto = 1, editado_por = :editado_por, dado_de_baja_por = NULL WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':editado_por', $editado_por);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function reactivarYActualizarParcial($id, $id_categoria, $id_unidad_venta, $nombre_producto, $descripcion, $detalles_tecnicos, $precio, $id_estado_producto, $url_imagen_producto, $proveedor, $editado_por) {
        $query = "UPDATE productos
                  SET id_categoria = :id_categoria,
                      id_unidad_venta = :id_unidad_venta,
                      nombre_producto = :nombre_producto,
                      descripcion = :descripcion,
                      detalles_tecnicos = :detalles_tecnicos,
                      precio = :precio,
                      precio_oferta = 0,
                      en_oferta = 0,
                      id_estado_producto = :id_estado_producto,
                      url_imagen_producto = :url_imagen_producto,
                      proveedor = :proveedor,
                      editado_por = :editado_por,
                      dado_de_baja_por = NULL
                  WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id_categoria', $id_categoria);
        $stmt->bindParam(':id_unidad_venta', $id_unidad_venta);
        $stmt->bindParam(':nombre_producto', $nombre_producto);
        $stmt->bindParam(':descripcion', $descripcion);
        $stmt->bindParam(':detalles_tecnicos', $detalles_tecnicos);
        $stmt->bindParam(':precio', $precio);
        $stmt->bindParam(':id_estado_producto', $id_estado_producto);
        $stmt->bindParam(':url_imagen_producto', $url_imagen_producto);
        $stmt->bindParam(':proveedor', $proveedor);
        $stmt->bindParam(':editado_por', $editado_por);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function obtenerProductosEnOferta() {
        $query = "SELECT p.*, c.nombre_categoria, uv.nombre_unidad, uv.simbolo_unidad
                  FROM productos p
                  LEFT JOIN categorias c ON p.id_categoria = c.id
                  LEFT JOIN unidades_venta uv ON p.id_unidad_venta = uv.id
                  WHERE p.en_oferta = 1 AND p.id_estado_producto IN (1, 2)";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerProductosPorCategoria($id_categoria) {
        $query = "SELECT p.*, c.nombre_categoria, uv.nombre_unidad, uv.simbolo_unidad
                  FROM productos p
                  LEFT JOIN categorias c ON p.id_categoria = c.id
                  LEFT JOIN unidades_venta uv ON p.id_unidad_venta = uv.id
                  WHERE p.id_categoria = :id_categoria AND p.id_estado_producto IN (1, 2)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id_categoria', $id_categoria);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>

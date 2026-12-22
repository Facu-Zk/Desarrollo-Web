<?php

class DetalleUsuarioModel
{
    private $db;

    public function __construct(PDO $conexionPDO)
    {
        $this->db = $conexionPDO;
        $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    public function obtenerDetallePorIdUsuario(int $id_usuario)
    {
        try {
            $query = "SELECT * FROM detalle_usuarios WHERE id_usuario = :id_usuario";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en DetalleUsuarioModel::obtenerDetallePorIdUsuario -> " . $e->getMessage());
            return null;
        }
    }

    public function obtenerDetallePorEmail(string $email)
    {
        try {
            $query = "SELECT * FROM detalle_usuarios WHERE correo_electronico = :email";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en DetalleUsuarioModel::obtenerDetallePorEmail -> " . $e->getMessage());
            return null;
        }
    }

    public function crearDetalle(int $id_usuario, ?string $nombre, ?string $apellido, ?string $razon_social, string $correo_electronico, ?string $telefono)
    {
        try {
            $query = "INSERT INTO detalle_usuarios (id_usuario, nombre, apellido, razon_social, correo_electronico, telefono)
                      VALUES (:id_usuario, :nombre, :apellido, :razon_social, :correo_electronico, :telefono)";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
            $stmt->bindParam(':nombre', $nombre, PDO::PARAM_STR);
            $stmt->bindParam(':apellido', $apellido, PDO::PARAM_STR);
            $stmt->bindParam(':razon_social', $razon_social, PDO::PARAM_STR);
            $stmt->bindParam(':correo_electronico', $correo_electronico, PDO::PARAM_STR);
            $stmt->bindParam(':telefono', $telefono, PDO::PARAM_STR);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error en DetalleUsuarioModel::crearDetalle -> " . $e->getMessage());
            return false;
        }
    }

    public function actualizarDetalle(int $id_usuario, ?string $nombre, ?string $apellido, ?string $razon_social, string $correo_electronico, ?string $telefono)
    {
        try {
            $query = "UPDATE detalle_usuarios
                      SET nombre = :nombre, apellido = :apellido, razon_social = :razon_social,
                          correo_electronico = :correo_electronico, telefono = :telefono
                      WHERE id_usuario = :id_usuario";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':nombre', $nombre, PDO::PARAM_STR);
            $stmt->bindParam(':apellido', $apellido, PDO::PARAM_STR);
            $stmt->bindParam(':razon_social', $razon_social, PDO::PARAM_STR);
            $stmt->bindParam(':correo_electronico', $correo_electronico, PDO::PARAM_STR);
            $stmt->bindParam(':telefono', $telefono, PDO::PARAM_STR);
            $stmt->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error en DetalleUsuarioModel::actualizarDetalle -> " . $e->getMessage());
            return false;
        }
    }
}

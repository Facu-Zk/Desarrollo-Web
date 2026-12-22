<?php

class UsuarioRolModel
{
    private $db;

    public function __construct(PDO $conexionPDO)
    {
        $this->db = $conexionPDO;
        $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    public function obtenerRolesUsuario(int $id_usuario)
    {
        try {
            $query = "
                SELECT r.id, r.nombre_rol AS nombre 
                FROM usuarios_roles ur
                INNER JOIN roles r ON ur.id_rol = r.id
                WHERE ur.id_usuario = :id_usuario AND ur.id_estado = 1
            ";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en UsuarioRolModel::obtenerRolesUsuario -> " . $e->getMessage());
            return [];
        }
    }

    public function asignarRol(int $id_usuario, int $id_rol, ?int $creado_por = null)
    {
        try {
            $query = "INSERT INTO usuarios_roles (id_usuario, id_rol, id_estado, creado_por) VALUES (:id_usuario, :id_rol, 1, :creado_por)";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
            $stmt->bindParam(':id_rol', $id_rol, PDO::PARAM_INT);
            if ($creado_por === null) {
                $stmt->bindValue(':creado_por', null, PDO::PARAM_NULL);
            } else {
                $stmt->bindParam(':creado_por', $creado_por, PDO::PARAM_INT);
            }
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error en UsuarioRolModel::asignarRol -> " . $e->getMessage());
            return false;
        }
    }

    public function actualizarRol(int $id_usuario, int $id_rol, int $editado_por)
    {
        try {
            $query = "UPDATE usuarios_roles SET id_rol = :id_rol, editado_por = :editado_por WHERE id_usuario = :id_usuario AND id_estado = 1";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':id_rol', $id_rol, PDO::PARAM_INT);
            $stmt->bindParam(':editado_por', $editado_por, PDO::PARAM_INT);
            $stmt->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error en UsuarioRolModel::actualizarRol -> " . $e->getMessage());
            return false;
        }
    }
}
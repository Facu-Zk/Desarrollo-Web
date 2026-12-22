<?php

class UsuarioModel
{
    private $db;

    public function __construct(PDO $conexionPDO)
    {
        $this->db = $conexionPDO;
        $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    public function obtenerUsuarioPorId(int $id)
    {
        try {
            $query = "SELECT id, cuil_cuit, contrasena, id_estado, dado_de_baja_por FROM usuarios WHERE id = :id";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en UsuarioModel::obtenerUsuarioPorId -> " . $e->getMessage());
            return null;
        }
    }

    public function obtenerUsuarioPorCuil(string $cuit_cuil)
    {
        try {
            $query = "
                SELECT
                    u.id,
                    u.cuil_cuit,
                    u.contrasena,
                    u.id_estado,
                    u.dado_de_baja_por,
                    r.nombre_rol
                FROM usuarios u
                LEFT JOIN usuarios_roles ur ON u.id = ur.id_usuario AND ur.id_estado = 1
                LEFT JOIN roles r ON ur.id_rol = r.id
                WHERE u.cuil_cuit = :cuit_cuil
            ";

            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':cuit_cuil', $cuit_cuil, PDO::PARAM_STR);
            $stmt->execute();

            $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if (count($resultados) > 0) {
                $usuario = [
                    'id' => $resultados[0]['id'],
                    'cuil_cuit' => $resultados[0]['cuil_cuit'],
                    'contrasena' => $resultados[0]['contrasena'],
                    'id_estado' => $resultados[0]['id_estado'],
                    'dado_de_baja_por' => $resultados[0]['dado_de_baja_por'],
                    'roles' => []
                ];

                foreach ($resultados as $fila) {
                    if ($fila['nombre_rol']) {
                        $usuario['roles'][] = $fila['nombre_rol'];
                    }
                }

                return $usuario;
            }

            return null;
        } catch (PDOException $e) {
            error_log("Error crítico en UsuarioModel::obtenerUsuarioPorCuil -> " . $e->getMessage());
            return null;
        }
    }

    public function obtenerUsuarios()
    {
        try {
            $query = "
                SELECT
                    u.id,
                    u.cuil_cuit,
                    u.id_estado,
                    eu.nombre_estado,
                    du.nombre,
                    du.apellido,
                    du.razon_social,
                    du.correo_electronico,
                    du.telefono,
                    r.nombre_rol
                FROM usuarios u
                LEFT JOIN detalle_usuarios du ON u.id = du.id_usuario
                LEFT JOIN estados_usuario eu ON u.id_estado = eu.id
                LEFT JOIN usuarios_roles ur ON u.id = ur.id_usuario AND ur.id_estado = 1
                LEFT JOIN roles r ON ur.id_rol = r.id
                ORDER BY u.id DESC
            ";
            $stmt = $this->db->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en UsuarioModel::obtenerUsuarios -> " . $e->getMessage());
            return [];
        }
    }

    public function crearUsuario(string $cuit_cuil, string $contrasena_hash, ?int $creado_por = null)
    {
        try {
            $query = "INSERT INTO usuarios (cuil_cuit, contrasena, id_estado, creado_por) VALUES (:cuil_cuit, :contrasena, 1, :creado_por)";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':cuil_cuit', $cuit_cuil, PDO::PARAM_STR);
            $stmt->bindParam(':contrasena', $contrasena_hash, PDO::PARAM_STR);

            if ($creado_por === null) {
                $stmt->bindValue(':creado_por', null, PDO::PARAM_NULL);
            } else {
                $stmt->bindParam(':creado_por', $creado_por, PDO::PARAM_INT);
            }

            if ($stmt->execute()) {
                return (int)$this->db->lastInsertId();
            }
            return false;
        } catch (PDOException $e) {
            error_log("Error en UsuarioModel::crearUsuario -> " . $e->getMessage());
            return false;
        }
    }

    public function actualizarUsuario(int $id, string $cuit_cuil, int $editado_por)
    {
        try {
            $query = "UPDATE usuarios SET cuil_cuit = :cuil_cuit, editado_por = :editado_por WHERE id = :id";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':cuil_cuit', $cuit_cuil, PDO::PARAM_STR);
            $stmt->bindParam(':editado_por', $editado_por, PDO::PARAM_INT);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error en UsuarioModel::actualizarUsuario -> " . $e->getMessage());
            return false;
        }
    }

    public function actualizarContrasena(int $id, string $contrasena_hash)
    {
        try {
            $query = "UPDATE usuarios SET contrasena = :contrasena WHERE id = :id";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':contrasena', $contrasena_hash, PDO::PARAM_STR);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error en UsuarioModel::actualizarContrasena -> " . $e->getMessage());
            return false;
        }
    }

    public function darDeBaja(int $id, int $dado_de_baja_por)
    {
        try {
            // Asumimos que id_estado = 2 es Inactivo o baja, según la DB
            $query = "UPDATE usuarios SET id_estado = 2, dado_de_baja_por = :dado_de_baja_por WHERE id = :id";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':dado_de_baja_por', $dado_de_baja_por, PDO::PARAM_INT);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error en UsuarioModel::darDeBaja -> " . $e->getMessage());
            return false;
        }
    }

    public function reactivar(int $id, int $editado_por)
    {
        try {
            $query = "UPDATE usuarios SET id_estado = 1, editado_por = :editado_por, dado_de_baja_por = NULL WHERE id = :id";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':editado_por', $editado_por, PDO::PARAM_INT);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error en UsuarioModel::reactivar -> " . $e->getMessage());
            return false;
        }
    }
}

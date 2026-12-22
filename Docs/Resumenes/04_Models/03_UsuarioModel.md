# `App/Models/UsuarioModel.php` — Gestión de Cuentas (`usuarios`)

Encapsula todas las operaciones sobre la tabla `usuarios` (consultas para autenticación, listado administrativo, alta, edición, cambio de contraseña, baja lógica y reactivación).

- **Propiedad**: `private $db;`
- **Constructor**: `__construct(PDO $conexionPDO)` — configura `PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION`.

---

## Métodos

### 1. `obtenerUsuarioPorId(int $id)`
- **Qué hace**: obtiene datos básicos de una cuenta por su `id`.
- **Cómo lo hace**: `SELECT id, cuil_cuit, contrasena, id_estado FROM usuarios WHERE id = :id`. Retorna `array|false` (o `null` si hay `PDOException`). Se usa, por ejemplo, al validar la contraseña actual en cambios de clave o ediciones de staff.

### 2. `obtenerUsuarioPorCuil(string $cuit_cuil)`
- **Qué hace**: busca un usuario por su `cuil_cuit` trayendo también **todos sus roles activos**. Es el método central del login y de la verificación de duplicados/reactivaciones.
- **Cómo lo hace**:
  1. Ejecuta un `SELECT` con `LEFT JOIN` a `usuarios_roles` (filtrando `ur.id_estado = 1`) y `roles`:
     ```sql
     SELECT u.id, u.cuil_cuit, u.contrasena, u.id_estado, u.dado_de_baja_por, r.nombre_rol
     FROM usuarios u
     LEFT JOIN usuarios_roles ur ON u.id = ur.id_usuario AND ur.id_estado = 1
     LEFT JOIN roles r ON ur.id_rol = r.id
     WHERE u.cuil_cuit = :cuit_cuil
     ```
  2. Como un usuario podría tener múltiples filas si tuviera más de un rol activo, usa `fetchAll(PDO::FETCH_ASSOC)`.
  3. Si `count($resultados) > 0`, agrupa los datos escalares del primer registro (`id`, `cuil_cuit`, `contrasena`, `id_estado`, `dado_de_baja_por`) y arma el arreglo `'roles' => [...]` recorriendo las filas. Si no hay filas, devuelve `null`.

### 3. `obtenerUsuarios()`
- **Qué hace**: trae el listado completo de usuarios para el panel de Staff (`StaffAdminController`).
- **Cómo lo hace**: combina `usuarios` mediante `LEFT JOIN` con:
  - `detalle_usuarios` (`nombre`, `apellido`, `razon_social`, `correo_electronico`, `telefono`)
  - `estados_usuario` (`nombre_estado`)
  - `usuarios_roles` (`ur.id_estado = 1`) y `roles` (`nombre_rol`)
  Ordena por `u.id DESC`. Si falla, loguea y devuelve `[]`.

### 4. `crearUsuario(string $cuit_cuil, string $contrasena_hash, ?int $creado_por = null)`
- **Qué hace**: inserta una cuenta nueva con `id_estado = 1` (Activo).
- **Cómo lo hace**:
  - Inserta `cuil_cuit`, `contrasena` (hash) y `creado_por`.
  - Si `$creado_por === null` (autoregistro público), enlaza `PDO::PARAM_NULL`; si lo crea un administrador, enlaza su `id` (`PDO::PARAM_INT`).
  - Devuelve `(int)$this->db->lastInsertId()` si tuvo éxito, o `false`.

### 5. `actualizarUsuario(int $id, string $cuit_cuil, int $editado_por)`
- **Qué hace**: actualiza el `cuil_cuit` y deja rastro de auditoría en `editado_por`.
- **Cómo lo hace**: `UPDATE usuarios SET cuil_cuit = :cuil_cuit, editado_por = :editado_por WHERE id = :id`. Retorna `bool`.

### 6. `actualizarContrasena(int $id, string $contrasena_hash)`
- **Qué hace**: reemplaza el hash de la contraseña de un usuario (usado en perfil propio, recuperación de clave y edición administrativa).
- **Cómo lo hace**: `UPDATE usuarios SET contrasena = :contrasena WHERE id = :id`. Retorna `bool`.

### 7. `darDeBaja(int $id, int $dado_de_baja_por)`
- **Qué hace**: realiza una **baja lógica** marcando `id_estado = 2` (Inactivo) y registrando quién ejecutó la baja (`dado_de_baja_por`).
- **Cómo lo hace**: `UPDATE usuarios SET id_estado = 2, dado_de_baja_por = :dado_de_baja_por WHERE id = :id`.
  - *Clave de negocio*: si el propio usuario se da de baja desde su perfil, `dado_de_baja_por` guarda su mismo `id`, lo que luego le permite autoreactivarse desde `RegistroController`. Si lo dio de baja un Administrador, `dado_de_baja_por != id`, bloqueando la autoreactivación pública.

### 8. `reactivar(int $id, int $editado_por)`
- **Qué hace**: vuelve a habilitar un usuario dado de baja (`id_estado = 1`), limpia `dado_de_baja_por = NULL` y registra quién lo reactivó en `editado_por`.
- **Cómo lo hace**: `UPDATE usuarios SET id_estado = 1, editado_por = :editado_por, dado_de_baja_por = NULL WHERE id = :id`. Retorna `bool`.

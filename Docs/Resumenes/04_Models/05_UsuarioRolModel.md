# `App/Models/UsuarioRolModel.php` — Relación Usuarios y Roles (`usuarios_roles`)

Gestiona la asignación de roles a usuarios en la tabla intermedia `usuarios_roles`.

- **Propiedad**: `private $db;`
- **Constructor**: `__construct(PDO $conexionPDO)` — configura `PDO::ERRMODE_EXCEPTION`.

---

## Métodos

### 1. `obtenerRolesUsuario(int $id_usuario)`
- **Qué hace**: devuelve los roles activos asignados a un usuario.
- **Cómo lo hace**: realiza un `INNER JOIN` entre `usuarios_roles ur` y `roles r` filtrando por `ur.id_usuario = :id_usuario AND ur.id_estado = 1`:
  ```sql
  SELECT r.id, r.nombre_rol AS nombre
  FROM usuarios_roles ur
  INNER JOIN roles r ON ur.id_rol = r.id
  WHERE ur.id_usuario = :id_usuario AND ur.id_estado = 1
  ```
  Retorna `fetchAll(PDO::FETCH_ASSOC)` (o `[]` si hay error).

### 2. `asignarRol(int $id_usuario, int $id_rol, ?int $creado_por = null)`
- **Qué hace**: crea la relación de rol activo (`id_estado = 1`) para un usuario nuevo.
- **Cómo lo hace**: inserta en `usuarios_roles (id_usuario, id_rol, id_estado, creado_por)`. Maneja explícitamente `$creado_por === null` con `PDO::PARAM_NULL` (cuando el usuario se autorregistra) o `PDO::PARAM_INT` (cuando lo crea un administrador).

### 3. `actualizarRol(int $id_usuario, int $id_rol, int $editado_por)`
- **Qué hace**: cambia el `id_rol` del registro de rol activo actual de ese usuario y guarda quién lo editó (`editado_por`).
- **Cómo lo hace**:
  ```sql
  UPDATE usuarios_roles
  SET id_rol = :id_rol, editado_por = :editado_por
  WHERE id_usuario = :id_usuario AND id_estado = 1
  ```
  Retorna `bool`.

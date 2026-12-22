# `App/Models/RecuperacionContrasenaModel.php` — Tokens de Recuperación (`recuperacion_contrasenas`)

Administra los códigos temporales de recuperación de contraseña almacenados en la tabla `recuperacion_contrasenas`.

- **Propiedad**: `private $db;`
- **Constructor**: `__construct(PDO $conexionPDO)` — configura `PDO::ERRMODE_EXCEPTION`.

---

## Métodos

### 1. `obtenerUltimoCodigo(int $id_usuario)`
- **Qué hace**: obtiene el código de recuperación más reciente emitido para un usuario.
- **Cómo lo hace**:
  ```sql
  SELECT * FROM recuperacion_contrasenas
  WHERE id_usuario = :id_usuario
  ORDER BY id DESC LIMIT 1
  ```
  Retorna la fila asociativa (incluyendo `codigo_hash` y `fecha_expiracion`) o `false`.

### 2. `guardarCodigo(int $id_usuario, string $codigo_hash, string $fecha_expiracion)`
- **Qué hace**: guarda de forma atómica un nuevo código temporal para el usuario, invalidando cualquier código previo.
- **Cómo lo hace**:
  1. Inicia una **transacción** (`$this->db->beginTransaction()`).
  2. Ejecuta `DELETE FROM recuperacion_contrasenas WHERE id_usuario = :id_usuario` para eliminar códigos viejos.
  3. Ejecuta `INSERT INTO recuperacion_contrasenas (id_usuario, codigo_hash, fecha_expiracion) VALUES (...)`.
  4. Confirma con `$this->db->commit()` y devuelve `true`.
  5. Si ocurre una `PDOException`, revierte con `$this->db->rollBack()`, registra el error y devuelve `false`.

### 3. `eliminarCodigosUsuario(int $id_usuario)`
- **Qué hace**: borra los registros de recuperación de un usuario una vez que el código fue usado correctamente (o si supera el límite de intentos fallidos).
- **Cómo lo hace**: `DELETE FROM recuperacion_contrasenas WHERE id_usuario = :id_usuario`. Retorna `bool`.

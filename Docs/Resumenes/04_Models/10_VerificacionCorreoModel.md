# `App/Models/VerificacionCorreoModel.php` — Códigos de Verificación de Correo (`verificacion_correos`)

Administra los códigos temporales de verificación de correo electrónico almacenados en la tabla `verificacion_correos`, utilizados tanto en el proceso de **registro de nuevos usuarios** como en la **edición de correo desde el perfil**.

- **Propiedad**: `private $db;`
- **Constructor**: `__construct(PDO $conexionPDO)` — configura `PDO::ERRMODE_EXCEPTION`.

---

## Métodos

### 1. `guardarCodigo(string $correo, string $codigo_hash, string $fecha_expiracion): bool`
- **Qué hace**: guarda un nuevo código de verificación para el correo indicado, eliminando previamente los códigos antiguos.
- **Cómo lo hace**: ejecuta `DELETE FROM verificacion_correos WHERE correo_electronico = :correo` y luego `INSERT INTO verificacion_correos (correo_electronico, codigo_hash, fecha_expiracion, intentos, es_verificado) VALUES (...)`. Retorna `bool`.

### 2. `obtenerUltimoCodigo(string $correo): ?array`
- **Qué hace**: obtiene el registro de código más reciente para una dirección de correo.
- **Cómo lo hace**: `SELECT * FROM verificacion_correos WHERE correo_electronico = :correo ORDER BY id DESC LIMIT 1`. Retorna arreglo asociativo o `null`.

### 3. `incrementarIntentos(int $id): bool`
- **Qué hace**: suma 1 al contador de intentos fallidos de validación.
- **Cómo lo hace**: `UPDATE verificacion_correos SET intentos = intentos + 1 WHERE id = :id`.

### 4. `marcarVerificado(int $id): bool`
- **Qué hace**: actualiza el estado del código como verificado exitosamente.
- **Cómo lo hace**: `UPDATE verificacion_correos SET es_verificado = 1 WHERE id = :id`.

### 5. `estaVerificado(string $correo): bool`
- **Qué hace**: comprueba si existe una verificación activa y no expirada para el correo especificado.
- **Cómo lo hace**: `SELECT id FROM verificacion_correos WHERE correo_electronico = :correo AND es_verificado = 1 AND fecha_expiracion > :ahora ORDER BY id DESC LIMIT 1`.

### 6. `eliminarCodigosCorreo(string $correo): bool`
- **Qué hace**: borra los registros de verificación una vez que la acción final (registro o actualización de perfil) fue completada exitosamente.
- **Cómo lo hace**: `DELETE FROM verificacion_correos WHERE correo_electronico = :correo`.

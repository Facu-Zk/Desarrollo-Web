# `App/Models/DetalleUsuarioModel.php` — Datos de Perfil (`detalle_usuarios`)

Administra la tabla `detalle_usuarios` (relación 1:1 con `usuarios`), que guarda los datos personales o de empresa, correo electrónico y teléfono.

- **Propiedad**: `private $db;`
- **Constructor**: `__construct(PDO $conexionPDO)` — habilita `PDO::ERRMODE_EXCEPTION`.

---

## Métodos

### 1. `obtenerDetallePorIdUsuario(int $id_usuario)`
- **Qué hace**: recupera el detalle completo de un usuario a partir de su `id_usuario`.
- **Cómo lo hace**: `SELECT * FROM detalle_usuarios WHERE id_usuario = :id_usuario`. Retorna `array|false`, o `null` ante error SQL. Se usa al iniciar sesión (para armar `$_SESSION['nombre_usuario']`), en el perfil y en el detalle de pedidos.

### 2. `obtenerDetallePorEmail(string $email)`
- **Qué hace**: busca un registro por `correo_electronico` (que tiene índice `UNIQUE`).
- **Cómo lo hace**: `SELECT * FROM detalle_usuarios WHERE correo_electronico = :email`. Retorna la fila o `null` en error. Se usa tanto para verificar duplicados de correo en registro/edición como en `RecuperacionController` para identificar al usuario dueño del email.

### 3. `crearDetalle(int $id_usuario, ?string $nombre, ?string $apellido, ?string $razon_social, string $correo_electronico, ?string $telefono)`
- **Qué hace**: inserta el perfil asociado a un usuario recién creado.
- **Cómo lo hace**: `INSERT INTO detalle_usuarios (id_usuario, nombre, apellido, razon_social, correo_electronico, telefono) VALUES (...)`.
  - Para cuentas `Persona` o Staff se envían `$nombre` y `$apellido` con `$razon_social = null`; para cuentas `Empresa` se envía `$razon_social` con `$nombre = null` y `$apellido = null`.

### 4. `actualizarDetalle(int $id_usuario, ?string $nombre, ?string $apellido, ?string $razon_social, string $correo_electronico, ?string $telefono)`
- **Qué hace**: actualiza los datos de contacto y perfil de un usuario existente filtrando por `id_usuario`.
- **Cómo lo hace**: `UPDATE detalle_usuarios SET nombre = :nombre, apellido = :apellido, razon_social = :razon_social, correo_electronico = :correo_electronico, telefono = :telefono WHERE id_usuario = :id_usuario`. Retorna `bool`.

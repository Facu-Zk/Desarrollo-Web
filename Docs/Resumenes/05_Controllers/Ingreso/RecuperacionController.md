# `App/Controllers/Ingreso/RecuperacionController.php`

Implementa el flujo completo de recuperación de contraseña mediante un código temporal de 6 dígitos enviado por correo electrónico (vigencia de 15 minutos y máximo 5 intentos). Permite operar de forma dinámica mediante un **modal interactivo** en la vista principal (`recuperacion.php`) con reapertura ante cierres accidentales, manteniendo compatibilidad con la vista secundaria (`codigo.php`).

---

## Dependencias
- Modelos: `ConfiguracionModel`, `UsuarioModel`, `DetalleUsuarioModel`, `RolModel`, `UsuarioRolModel`, `RecuperacionContrasenaModel`.
- Helper: `MailHelper::enviarCodigo()`.
- Vistas: `Views/Usuarios/Ingreso/recuperacion.php` (formulario + modal interactivo de código + alerta de código activo), `codigo.php` (fallback tradicional), `nueva_contrasena.php` (paso final).

---

## Métodos

### 1. `private function verificarAccesoRecuperacion()`
- **Qué hace**: guardia compartido por todo el flujo de recuperación.
- **Cómo lo hace**: inicia sesión; si ya está autenticado redirige a `Catalogo/index`; verifica en `ConfiguracionModel` que `ingreso_abierto === '1'` (sino redirige a `LandingPage/index`) y devuelve la conexión `$db`.

### 2. `private function esUsuarioStaff(int $id_usuario, PDO $db): bool`
- **Qué hace**: determina si un usuario posee alguno de los roles de staff (`Administrador`, `Vendedor`, `Secretario`).
- **Cómo lo hace**: consulta `UsuarioRolModel::obtenerRolesUsuario($id_usuario)` y comprueba si tiene asignado alguno de los roles administrativos.

### 3. `public function index()`
- **Qué hace**: muestra el formulario para solicitar la recuperación en `recuperacion.php`.
- **Cómo lo hace**:
  1. Ejecuta `verificarAccesoRecuperacion()`.
  2. Comprueba en `$_SESSION['correo_recuperacion']` y `$_SESSION['fecha_expiracion_codigo']` si existe un código emitido previamente aún vigente (`tiempo_restante > 0`).
  3. Pasa a la vista `$tiempo_restante_codigo` y `$correo_codigo_activo` para renderizar el banner `#alerta-codigo-activo`, permitiendo reabrir el modal si el usuario refrescó la página o navegó temporalmente.

### 4. `public function enviarCodigo()`
- **Qué hace**: genera y envía el código temporal de 6 dígitos por email (exclusivamente para clientes).
- **Cómo lo hace**:
  1. Detecta si la petición es AJAX (`$isAjax`) o formulario tradicional.
  2. Valida formato de correo (`FILTER_VALIDATE_EMAIL`). Si es inválido y es AJAX, devuelve JSON de error; si es tradicional, redirige al index.
  3. Configura zona horaria `'America/Argentina/Buenos_Aires'` y calcula `$fecha_expiracion = date('Y-m-d H:i:s', strtotime('+15 minutes'))`.
  4. Busca el usuario por correo (`obtenerDetallePorEmail` + `obtenerUsuarioPorId`).
  5. Solo si el correo existe y el usuario está activo (`id_estado === 1`):
     - **Regla de seguridad para Staff**: Si el usuario pertenece al staff (`Administrador`, `Vendedor`, `Secretario`), **NO** genera código, **NO** guarda en BD y **NO** envía email (purga cualquier código previo).
     - **Para clientes regulares (`Persona` / `Empresa`)**:
       - Genera código numérico aleatorio de 6 dígitos (`sprintf("%06d", mt_rand(0, 999999))`).
       - Lo hashea con `password_hash($codigo, PASSWORD_DEFAULT)`.
       - Lo guarda transaccionalmente con `RecuperacionContrasenaModel::guardarCodigo()` (borrando códigos previos para no apilarlos).
       - Lo envía con `MailHelper::enviarCodigo($correo, $codigo)`.
  6. **Seguridad anti-enumeración**: independientemente de si el correo no existía, estaba inactivo o pertenecía al staff, guarda en sesión `correo_recuperacion`, reinicia `intentos_codigo = 0` y guarda `fecha_expiracion_codigo` (timestamp para el contador regresivo).
  7. Si `$isAjax` es true, responde JSON (`success: true`, `expira_en: 900`, `correo`) para que el frontend abra el modal sin recargar; si es tradicional, redirige a `Recuperacion/ingresarCodigo`.

### 5. `public function ingresarCodigo()`
- **Qué hace**: renderiza la vista alternativa `codigo.php` (mantenida por retrocompatibilidad).

### 6. `public function verificarCodigo()`
- **Qué hace**: valida el código ingresado y controla expiración e intentos fallidos, soportando AJAX (modal) y POST tradicional.
- **Cómo lo hace**:
  1. Obtiene el código desde array o string (`implode('', $codigo_input)` o `trim`).
  2. Si no existe correo en sesión ni en POST, responde error o redirige.
  3. Verifica que `$_SESSION['intentos_codigo'] < 5` y que el código tenga exactamente 6 dígitos numéricos.
  4. Si la cuenta existe, está activa y **no es staff**, consulta el último código (`obtenerUltimoCodigo`):
     - Si expiró: borra códigos del usuario e informa error.
     - Si `!password_verify($codigo, $ultimo_codigo['codigo_hash'])`: incrementa `intentos_codigo`. Al 5° fallo consecutivo, purga el código e invalida el flujo.
     - Si coincide: limpia `intentos_codigo`, establece `$_SESSION['codigo_verificado'] = true`, asigna `$_SESSION['id_usuario_recuperacion']` y retorna JSON de éxito con la URL de redirección a `Recuperacion/nuevaContrasena` (o redirige directamente si no es AJAX).
  5. Si el correo no existía, estaba inactivo o **pertenece al staff**, incrementa `intentos_codigo` y responde con el mensaje genérico de error para no revelar la existencia ni el rol de la cuenta.

### 7. `public function nuevaContrasena()`
- **Qué hace**: muestra el paso final (`nueva_contrasena.php`), exigiendo `$_SESSION['codigo_verificado'] === true`.
- **Defensa en profundidad**: si el usuario en sesión es de staff, limpia la sesión y aborta redirigiendo a `LandingPage/index`.

### 8. `public function guardarNuevaContrasena()`
- **Qué hace**: valida y guarda la nueva contraseña.
- **Cómo lo hace**:
  1. Exige `POST` y variables de sesión `codigo_verificado` + `id_usuario_recuperacion`.
  2. Valida coincidencia entre `contrasena` y `rep-contrasena` y política fuerte (>=8 caracteres, mayúscula, minúscula, número, carácter especial).
  3. Revalida en BD que el usuario exista, siga activo (`id_estado === 1`) y que **no sea staff** (`!$this->esUsuarioStaff()`).
  4. Actualiza el hash con `UsuarioModel::actualizarContrasena()`, borra códigos usados (`eliminarCodigosUsuario`), limpia todas las variables de recuperación de `$_SESSION` y redirige a `Login/index?recuperada=1`.

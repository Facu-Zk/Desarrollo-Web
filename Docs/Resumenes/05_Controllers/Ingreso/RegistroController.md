# `App/Controllers/Ingreso/RegistroController.php`

Gestiona el registro público de nuevos clientes (`Persona` o `Empresa`) y la autoreactivación de cuentas que se dieron de baja por iniciativa propia.

---

## Dependencias
- Modelos: `UsuarioModel`, `DetalleUsuarioModel`, `RolModel`, `UsuarioRolModel`, `ConfiguracionModel`, `VerificacionCorreoModel`.
- Vista principal: `App/Views/Usuarios/Ingreso/registro.php`.

---

## Métodos

### 1. `public function index()`
- **Qué hace**: muestra el formulario de registro si el usuario no está logueado y `ingreso_abierto === '1'`.
- **Cómo lo hace**: valida sesión y configuración global, inicializa variables vacías (`$tipo_usuario = 'persona'`, `$correo`, `$cuit_cuil_ingresado`, etc.) y carga `App/Views/Usuarios/Ingreso/registro.php`.

### 2. `public function registrar()`
- **Qué hace**: valida el formulario de registro, exige la previa verificación del correo electrónico vía código temporal, crea cuentas nuevas o reactiva cuentas elegibles.
- **Cómo lo hace**:
  1. Verifica sesión (`Catalogo/index`) e `ingreso_abierto === '1'` (`LandingPage/index`). Si la petición no es `POST`, redirige a `Registro/index`.
  2. Lee y recorta (`trim`) los campos de texto de `$_POST` (las contraseñas **no** llevan `trim`).
  3. **Validaciones de entrada** (encadenadas con `if / elseif`, mismo criterio que `PanelController` y `StaffAdminController`):
     - `correo`: obligatorio y válido con `filter_var(..., FILTER_VALIDATE_EMAIL)`.
     - `cuit_cuil`: obligatorio y exactamente 11 dígitos numéricos (`/^[0-9]{11}$/`).
     - `telefono`: opcional; si se ingresa, solo dígitos, máximo 13 (`/^[0-9]{1,13}$/`).
     - Si `tipo_usuario === 'persona'`: `nombre` y `apellido` se validan de forma independiente (obligatorios, solo letras Unicode y espacios).
     - Si `tipo_usuario === 'empresa'`: `razon_social` obligatoria (letras, números, espacios, `.`, `,`, `&`, `-`).
     - `contrasena` y `rep-contrasena`: obligatorias, política fuerte (mínimo 8 caracteres, 1 mayúscula, 1 minúscula, 1 número y 1 carácter especial) y coincidencia exacta.
  4. **Validación obligatoria de correo verificado**:
     - Consulta `VerificacionCorreoModel::estaVerificado($correo)` (o bandera de sesión verificada). Si el correo no fue verificado mediante el código de 6 dígitos enviado por Brevo, agrega el error y **detiene el registro/reactivación**.
  5. **Lógica de duplicados y reactivación dentro de transacción PDO** (`beginTransaction / commit / rollBack`, reutilizando la conexión `$db`):
     - Busca email existente (`obtenerDetallePorEmail`) y CUIL existente (`obtenerUsuarioPorCuil`).
     - **Caso A — CUIL ya existe en `usuarios`**:
       - Si `id_estado == 1` (activo): informa que ya está registrado y ofrece enlace a `Recuperacion/index`.
       - Si está inactivo (`id_estado != 1`):
         - Verifica `dado_de_baja_por`: si `!== null && dado_de_baja_por != id`, significa que lo dio de baja un **Administrador**, por lo que **bloquea** la reactivación con `'Usuario Dado de Baja'`.
         - Verifica que el correo ingresado no pertenezca a otro `id_usuario`.
         - Si pasó los controles (fue baja propia): dentro de una transacción PDO actualiza contraseña (`password_hash`), reactiva (`reactivar($id, $id)`), actualiza `detalle_usuarios` y su rol (`Persona` o `Empresa`), confirma con `commit()`, elimina el código verificado de `verificacion_correos` y redirige a `Login/index?registro=reactivado`.
     - **Caso B — CUIL nuevo**:
       - Si el correo ya pertenece a otro usuario: error con enlace a `Recuperacion/index`.
       - Si está libre: dentro de una transacción PDO hashea contraseña, llama `crearUsuario($cuit_cuil, $hash, null)`, crea el detalle (`crearDetalle`), busca el `id_rol` con `RolModel::obtenerRolPorNombre()`, asigna el rol (`asignarRol($nuevoId, $rol, null)`), confirma con `commit()`, limpia la verificación de `verificacion_correos` y redirige a `Login/index?registro=exito`. Ante cualquier fallo hace `rollBack()`.
  6. Si hubo errores, recarga `registro.php` conservando los valores ingresados.

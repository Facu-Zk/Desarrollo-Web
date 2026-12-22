# `App/Controllers/Administracion/StaffAdminController.php`

Gestiona la tabla general de usuarios y staff (`lista_usuarios.php`), aplicando una matriz granular de permisos según el rol y protegiendo al **Administrador Principal (ID 1)**.

---

## Dependencias
- Modelos: `UsuarioModel`, `DetalleUsuarioModel`, `RolModel`, `UsuarioRolModel`.
- Helper: `MailHelper::enviarNotificacionCreacion()`.
- Vista: `App/Views/Administracion/lista_usuarios.php`.

---

## Métodos

### 1. `private function verificarAcceso()`
- Inicia sesión de forma segura (`session_status() === PHP_SESSION_NONE`), exige sesión activa con rol `Administrador`, `Vendedor` o `Secretario` mediante `array_intersect()`, y desactiva caché HTTP.

### 2. `public function index()`
- **Qué hace**: obtiene todos los usuarios con detalle, estado y rol (`UsuarioModel::obtenerUsuarios()`), recupera errores flash de `$_SESSION['errores']` y carga `Views/Administracion/lista_usuarios.php`.

### 3. `public function procesar()`
- **Qué hace**: maneja las acciones POST `crear`, `editar`, `baja` y `reactivar` respetando permisos por rol e ID.
- **Cómo lo hace**:
  1. **Restricción para Staff no Administrador (`Vendedor` y `Secretario`)**:
     - Solo pueden ejecutar `action === 'editar'` y exclusivamente cuando `$_POST['id'] === $_SESSION['usuario_id']` (autogestión de su propio perfil, sin poder crear, dar de baja, reactivar o editar a otros).
  2. **Reglas de jerarquía en `crear` y `editar` (Administradores vs ID 1)**:
     - En `crear`: un Administrador secundario (`$sessionUserId != 1`) **no puede** crear cuentas con rol `Administrador`.
     - En `editar`:
       - Un Administrador secundario (`$sessionUserId !== 1`) **no puede editar ningún dato** del Administrador Principal (`id === 1`); la petición es rechazada inmediatamente antes de validar o actualizar registros.
       - No se puede cambiar el rol del Administrador Principal (`id == 1` siempre debe seguir siendo `Administrador`).
       - Un Admin secundario no puede cambiar su propio rol, no puede promover a nadie a `Administrador`, ni degradar a otro `Administrador`.
       - `Vendedor` y `Secretario` no pueden alterar su propio rol.
  3. **Validaciones de datos** (encadenadas con `if / elseif`, mismo criterio que `RegistroController` y `PanelController`):
     - `rol`, `cuit_cuil` (11 dígitos `/^[0-9]{11}$/`) y `email` (`FILTER_VALIDATE_EMAIL`) obligatorios; `telefono` opcional (hasta 13 dígitos `/^[0-9]{1,13}$/`).
     - Formato según `rol === 'Empresa'` (`razon_social`) vs otros roles (`nombre` y `apellido` validados de forma independiente).
  4. **Transacción PDO (`beginTransaction` / `commit` / `rollBack`)**:
     - Verifica unicidad de `cuit_cuil` y `email`.
     - **Reactivación automática en `crear`**: si el `cuit_cuil` ingresado ya existía en estado inactivo (`id_estado == 2`), en lugar de duplicarlo lo reactiva (`reactivar`), restablece la contraseña por defecto a `'123456'`, actualiza datos/rol (impidiendo que un Admin secundario degrade a un Admin inactivo) y conserva su historial.
     - **Alta nueva en `crear`**: genera contraseña inicial `'123456'` hasheada con `password_hash`, crea usuario (`creado_por = $_SESSION['usuario_id']`), crea detalle, asigna rol y envía email de aviso con `MailHelper::enviarNotificacionCreacion($email)`.
     - **Edición (`editar`)**: si se envió cualquiera de los campos de contraseña (`admin_password`, `nueva_password` o `repetir_password`, sin `trim`), exige `admin_password` (verificada con `password_verify()`), exige `nueva_password` y `repetir_password` coincidentes con política fuerte (>=8 chars, mayúscula, minúscula, dígito, carácter especial en mensaje resumido) y actualiza el hash. Luego actualiza `usuarios`, `detalle_usuarios` y `usuarios_roles`. Si el usuario editado es el mismo de la sesión actual, refresca `$_SESSION['cuil_cuit']` y `$_SESSION['nombre_usuario']`.
  5. **Acción `baja`** (solo `Administrador`): impide dar de baja al `id === 1` o a uno mismo (`id === $_SESSION['usuario_id']`), y ejecuta `UsuarioModel::darDeBaja($id, $_SESSION['usuario_id'])`.
  6. **Acción `reactivar`** (solo `Administrador`): ejecuta `UsuarioModel::reactivar($id, $_SESSION['usuario_id'])`.
  7. Guarda cualquier error en `$_SESSION['errores']` y redirige a `StaffAdmin/index`.

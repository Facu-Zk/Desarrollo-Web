# `App/Controllers/Ingreso/LoginController.php`

Gestiona el inicio y cierre de sesión del portal público para clientes (`Persona`, `Empresa`) y también permite al Staff ingresar directamente al catálogo público.

---

## Dependencias
- Modelos: `UsuarioModel`, `ConfiguracionModel`, `DetalleUsuarioModel` (cargado bajo demanda al autenticar).
- Vista principal: `App/Views/Usuarios/Ingreso/login.php`.

---

## Métodos

### 1. `public function index()`
- **Qué hace**: muestra el formulario de login público si el usuario no está autenticado y el ingreso público está habilitado.
- **Cómo lo hace**:
  1. Inicia sesión (`session_start()`). Si ya existe `$_SESSION['usuario_id']`, redirige a `Catalogo/index`.
  2. Conecta a la BD y consulta `ConfiguracionModel::obtenerValor('ingreso_abierto')`. Si es distinto de `'1'`, redirige a `LandingPage/index`.
  3. Lee posibles banderas GET para mostrar mensajes de éxito:
     - `?registro=exito` → `'Usuario creado correctamente.'`
     - `?registro=reactivado` → `'Usuario reactivado exitosamente.'`
     - `?recuperada=1` → `'Contraseña actualizada correctamente.'`
  4. Carga la vista `App/Views/Usuarios/Ingreso/login.php`.

### 2. `public function autenticar()`
- **Qué hace**: procesa el formulario POST de inicio de sesión público.
- **Cómo lo hace**:
  1. Verifica que no haya sesión activa (`Catalogo/index`) y que `ingreso_abierto === '1'` (`LandingPage/index`).
  2. Si no es `POST`, redirige a `Login/index`.
  3. Recorta `$_POST['cuit_cuil']` con `trim()` (el escape HTML se realiza al renderizar en la vista) y toma `$_POST['contrasena']`.
  4. Valida campos no vacíos y formato de 11 dígitos (`/^[0-9]{11}$/`) encadenados con `if / elseif` (mismo criterio que `AdminLoginController`), reutilizando la conexión PDO ya abierta.
  5. Busca al usuario con `UsuarioModel::obtenerUsuarioPorCuil()` dentro de un bloque `try/catch`.
  6. Verifica la contraseña con `password_verify($contrasena, $usuario['contrasena'])` y que `id_estado == 1` (Activo).
  7. Valida mediante `array_intersect()` que tenga al menos un rol en `['Persona', 'Empresa', 'Administrador', 'Vendedor', 'Secretario']`.
  8. Consulta `DetalleUsuarioModel::obtenerDetallePorIdUsuario()` para construir `$_SESSION['nombre_usuario']` (`Nombre Apellido` o `Razón Social`).
  9. Guarda en `$_SESSION`: `usuario_id`, `cuil_cuit`, `roles` y `nombre_usuario`, y redirige a `Catalogo/index`.
  10. Ante cualquier fallo de credenciales/estado/rol, muestra el mensaje genérico `'Credenciales invalidas.'` (evita revelar si el CUIL existe o está inactivo) y recarga `login.php`.

### 3. `public function logout()`
- **Qué hace**: cierra completamente la sesión del usuario.
- **Cómo lo hace**: vacía `$_SESSION = []`, expira la cookie de sesión en el navegador preservando sus parámetros (`path`, `domain`, `secure`, `httponly`, `samesite`), ejecuta `session_destroy()` y redirige a `LandingPage/index`.

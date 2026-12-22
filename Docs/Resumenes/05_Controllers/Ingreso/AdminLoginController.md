# `App/Controllers/Ingreso/AdminLoginController.php`

Gestiona el acceso exclusivo del Staff (`Administrador`, `Vendedor`, `Secretario`) al panel de administración. A diferencia de `LoginController`, **no depende del flag `ingreso_abierto`**, por lo que siempre permanece operativo.

---

## Dependencias
- Modelos: `UsuarioModel`, `DetalleUsuarioModel`.
- Vista principal: `App/Views/Administracion/login.php`.

---

## Métodos

### 1. `public function index()`
- **Qué hace**: muestra el formulario de login administrativo si no hay sesión activa.
- **Cómo lo hace**:
  - Inicia sesión. Si `$_SESSION['usuario_id']` ya existe, revisa `$_SESSION['roles']`: si tiene rol de Staff (`Administrador`, `Vendedor`, `Secretario`) redirige a `StaffAdmin/index`; si es cliente redirige a `Catalogo/index`.
  - Si no hay sesión, carga `App/Views/Administracion/login.php`.

### 2. `public function autenticar()`
- **Qué hace**: valida las credenciales del miembro del Staff.
- **Cómo lo hace**:
  1. Si ya hay sesión activa, redirige según rol igual que `index()`.
  2. Si la petición no es `POST`, redirige a `AdminLogin/index`.
  3. En `POST`, recorta `cuit_cuil` con `trim()` (el escape HTML queda en la vista) y lee `contrasena`.
  4. Valida campos no vacíos y formato de 11 dígitos (`/^[0-9]{11}$/`) encadenados con `if / elseif` (mismo criterio que `LoginController`).
  5. Dentro de un bloque `try/catch`, busca por CUIL (`UsuarioModel::obtenerUsuarioPorCuil()`), verifica hash con `password_verify()` y estado activo (`id_estado == 1`).
  6. Exige estrictamente mediante `array_intersect()` que al menos un rol pertenezca a `['Administrador', 'Vendedor', 'Secretario']` (un cliente con rol `Persona` o `Empresa` recibe `'Credenciales invalidas.'`).
  7. Busca `DetalleUsuarioModel::obtenerDetallePorIdUsuario()` para construir `$_SESSION['nombre_usuario']`, guarda `usuario_id`, `cuil_cuit`, `roles` y `nombre_usuario`, y redirige a `StaffAdmin/index`.
  8. Si hay errores, vuelve a renderizar `Views/Administracion/login.php`.

### 3. `public function logout()`
- **Qué hace**: cierra la sesión administrativa, elimina la cookie de sesión en el navegador, destruye la sesión y redirige a `AdminLogin/index`.

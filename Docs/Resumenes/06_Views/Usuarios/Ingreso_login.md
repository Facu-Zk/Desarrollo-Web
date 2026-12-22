# `App/Views/Usuarios/Ingreso/login.php`

Formulario de inicio de sesión público para clientes (`Persona` / `Empresa`) y acceso al catálogo para Staff, renderizado por `LoginController::index()` y `LoginController::autenticar()`.

---

## Datos que recibe del controlador
- `$cuit_cuil_ingresado` (`string`): valor preservado ante error de envío (escapado con `htmlspecialchars`).
- `$mensaje_exito` (`string`): aviso verde tras registro, reactivación o recuperación exitosa de contraseña.
- `$errores` (`array`): lista de errores de validación/autenticación devueltos por el servidor.

## Estructura y flujo del formulario
- **Action / Method**: `POST` a `BASE_URL . 'Login/autenticar'`.
- **Campos**:
  - `cuit_cuil` (`maxlength="11"`, `inputmode="numeric"`).
  - `contrasena` con botón `.toggle-password` (alterna `type="password"` ↔ `type="text"`).
- **Enlaces inferiores**:
  - `Recuperar Contraseña` → `Recuperacion/index`.
  - `Crear Usuario` → `Registro/index`.

## JavaScript incluido (jQuery `3.7.1`)
1. **Visibilidad de contraseña**: cambia el atributo `type` y el ícono `fa-eye` / `fa-eye-slash`.
2. **Validación en cliente al hacer `submit` (`#user-login-form`)**:
   - Exige que `cuit_cuil` no esté vacío, contenga solo dígitos (`/^[0-9]+$/`) y tenga longitud exacta de `11` caracteres (mismo criterio que `Administracion/login.php`, `registro.php`, `perfil.php` y `lista_usuarios.php`).
   - Exige que `contrasena` no esté vacía.
   - Si falla, cancela el envío (`e.preventDefault()`), marca inputs con clase `is-invalid` y muestra los mensajes en `#error-container`.

# `App/Views/Administracion/login.php`

Formulario de acceso exclusivo para el Staff (`Administrador`, `Vendedor`, `Secretario`), renderizado por `AdminLoginController`.

---

## Datos que recibe del controlador
- `$errores` (`array`): mensajes de error al validar o autenticar.
- `$cuit_cuil_ingresado` (`string`): CUIL conservado tras fallo de envío.

## Estructura y comportamiento
- Tarjeta centrada con logo (`Img/Sistema/logo.png`), título *"Bienvenido Al Panel de Staff"* y alerta `#error-container`.
- Formulario `#admin-login-form` con `POST` a `AdminLogin/autenticar`:
  - `cuit_cuil` (`maxlength="11"`, `inputmode="numeric"`).
  - `contrasena` con botón `.toggle-password` (jQuery).
- **Validación cliente (jQuery)**: antes de enviar verifica que el CUIL no esté vacío, contenga solo dígitos y tenga exactamente 11 números, y que la contraseña no esté vacía.
- **Diferencia con `Usuarios/Ingreso/login.php`**: no incluye enlaces a Registro ni Recuperación de contraseña.

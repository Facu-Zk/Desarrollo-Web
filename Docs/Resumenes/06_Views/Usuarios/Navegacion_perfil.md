# `App/Views/Usuarios/Navegacion/perfil.php`

Vista de autogestión de perfil para clientes (`Persona` o `Empresa`), renderizada por `PanelController::perfil()`.

---

## Datos que recibe del controlador
- `$usuario`: fila de `usuarios` (`cuil_cuit`).
- `$detalleUsuario`: fila de `detalle_usuarios` (`nombre`, `apellido`, `razon_social`, `correo_electronico`, `telefono`).
- `$roles`: `$_SESSION['roles']`.

## Estructura del formulario (`#perfil-form`)
- Contenedor `#alert-container` para mensajes dinámicos de éxito/error recibidos por AJAX.
- Campos:
  - `cuit_cuil` (`maxlength="11"`, `inputmode="numeric"`).
  - Si tiene rol `Persona`: `nombre` y `apellido`.
  - Si tiene rol `Empresa`: `razon_social`.
  - `correo_electronico` y `telefono` (`maxlength="13"`, `inputmode="numeric"`).
  - Sección opcional **Cambiar Contraseña**: `password_actual`, `nueva_password` y `repetir_password`, cada uno con botón `.toggle-password` (`data-target="#id"`).
- Acciones:
  - Botón submit `Guardar Cambios`.
  - Botón rojo `Dar de baja mi cuenta` que abre el modal `#modalBajaCuenta` con confirmación.

## JavaScript (jQuery + AJAX `$.ajax`)
1. **Envío de actualización e Intercepción de Verificación de Correo (`#perfil-form`)**:
   - Intercepta el `submit` (`e.preventDefault()`).
   - Valida en cliente CUIT/CUIL en 3 pasos (requerido → solo dígitos `/^[0-9]+$/` → longitud exacta `11`), correo, teléfono opcional (`/^[0-9]{1,13}$/`), nombre/apellido o razón social (condicional en PHP según `$roles`) y, si se completó cualquiera de los tres campos de contraseña (`password_actual`, `nueva_password` o `repetir_password`, sin `.trim()`), exige los tres, contraseña fuerte (`/(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[\W_]).{8,}/`) y coincidencia exacta.
   - **Detección de Cambio de Correo**:
     - Compara el correo ingresado con el correo original (`correoOriginal`, insensible a mayúsculas).
     - Si el correo cambió y no ha sido verificado (`!window.VerificadorCorreo.correoVerificado`), detiene el envío e invoca `window.VerificadorCorreo.solicitarCodigo(...)` (o `reabrirModal()` si el código ya está activo para ese correo).
     - Si el usuario modifica nuevamente el correo o vuelve al original, invoca `window.VerificadorCorreo.cancelarCodigo()` para detener el temporizador y limpiar el estado previo (mismo criterio que `registro.php`).
     - Si el usuario cierra el modal mientras el código sigue activo, se activa el banner `#alerta-codigo-activo` con el botón *"Ingresar Código"* para reabrirlo sin perder los cambios del formulario.
     - Solo tras completar con éxito la verificación (o si el usuario no modificó su correo), procede con el `$.ajax` `POST` hacia `Panel/actualizarPerfil`.
   - Si `response.success`, muestra alerta verde de éxito y limpia los campos de contraseña; si falla, lista `response.errores`.
2. **Baja lógica voluntaria (`#btn-confirmar-baja`)**:
   - Deshabilita el botón mientras procesa y envía `POST` AJAX a `Panel/darDeBaja`.
   - Si `response.success` es `true`, redirige el navegador a `LandingPage/index`.

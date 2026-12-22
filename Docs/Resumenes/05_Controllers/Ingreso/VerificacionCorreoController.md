# `App/Controllers/Ingreso/VerificacionCorreoController.php`

Controlador que gestiona la verificación en dos pasos de direcciones de correo electrónico mediante códigos de 6 dígitos enviados por Brevo (`MailHelper::enviarCodigoVerificacion()`), asegurando que ningún usuario pueda registrarse o adueñarse de un correo ajeno.

---

## Dependencias
- Modelos: `DetalleUsuarioModel`, `VerificacionCorreoModel`.
- Helper: `MailHelper::enviarCodigoVerificacion()`.
- Vista compartida: `App/Views/Includes/modal_verificacion_correo.php`.

---

## Endpoints AJAX

### 1. `public function enviarCodigo()`
- **Qué hace**: valida el formato y disponibilidad del correo, genera un código de 6 dígitos, lo guarda hasheado en `verificacion_correos` con vigencia de 15 minutos y lo envía al usuario vía Brevo.
- **Contextos**:
  - `registro`: valida que el correo no esté registrado previamente en `detalle_usuarios`.
  - `perfil`: valida que el correo no pertenezca a otro usuario activo.

### 2. `public function verificarCodigo()`
- **Qué hace**: valida el código ingresado por el usuario desde el modal.
- **Reglas**:
  - Control de intentos: máximo 5 intentos fallidos (si se superan, se invalida el código).
  - Control de expiración: 15 minutos.
  - Al validar correctamente: marca `es_verificado = 1` en la base de datos y en variables de sesión.

### 3. `public function estadoCodigo()`
- **Qué hace**: endpoint ligero que permite consultar si hay un código activo no expirado para un correo determinado, sincronizando el temporizador y la opción de reapertura del modal.

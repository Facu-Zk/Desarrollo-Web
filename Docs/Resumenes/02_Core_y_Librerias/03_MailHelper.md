# `App/Core/MailHelper.php` — Envío de Correos (`MailHelper`)

Este archivo encapsula el envío de correos electrónicos transaccionales utilizando **PHPMailer** (`PHPMailer\PHPMailer\PHPMailer` y `PHPMailer\PHPMailer\Exception`) por protocolo **SMTP**.

---

## 1. Métodos de la clase `MailHelper`

Todos los métodos son **estáticos** (`public static function`), por lo que los controladores los invocan directamente sin instanciar la clase:

### A. `enviarNotificacionCreacion(string $correo_destino)`
- **Quién lo usa**: `StaffAdminController` cuando un **Administrador** crea una nueva cuenta de usuario o staff desde el panel.
- **Qué envía**:
  - Asunto: `'Cuenta creada exitosamente'`
  - Cuerpo HTML y texto alternativo (`AltBody`): informa que la cuenta fue creada exitosamente y que su contraseña por defecto es **`123456`**, recomendando cambiarla lo antes posible.

### B. `enviarCodigo(string $correo_destino, string $codigo)`
- **Quién lo usa**: `RecuperacionController` cuando un cliente solicita restablecer su contraseña.
- **Qué envía**:
  - Asunto: `'Código de Recuperación de Cuenta'`
  - Cuerpo HTML y texto alternativo (`AltBody`): envía el código numérico temporal de 6 dígitos (`{$codigo}`) e indica que expira en **15 minutos**.

### C. `enviarCodigoVerificacion(string $correo_destino, string $codigo)`
- **Quién lo usa**: `VerificacionCorreoController` durante el flujo de registro de nuevos clientes (`registro.php`) o al modificar la dirección de correo electrónico en el perfil (`perfil.php`).
- **Qué envía**:
  - Asunto: `'Código de Verificación de Correo Electrónico'`
  - Cuerpo HTML y texto alternativo (`AltBody`): envía el código numérico temporal de 6 dígitos con diseño estilizado, advirtiendo que tiene una validez de **15 minutos** para confirmar la titularidad del correo.

---

## 2. ¿Cómo configura el servidor SMTP?

En ambos métodos el flujo interno con `new PHPMailer(true)` (con excepciones activadas) es el mismo:

1. **Transporte SMTP y credenciales desde `.env`**:
   - `$mail->isSMTP();`
   - `$mail->Host = $_ENV['SMTP_HOST'] ?? 'smtp-relay.brevo.com';`
   - `$mail->SMTPAuth = true;`
   - `$mail->Username = $_ENV['SMTP_USER'] ?? '';`
   - `$mail->Password = $_ENV['SMTP_PASS'] ?? '';`
   - `$mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;`
   - `$mail->Port = (int)($_ENV['SMTP_PORT'] ?? 587);`
2. **Opciones SSL locales (`SMTPOptions`)**:
   - Configura `'verify_peer' => false`, `'verify_peer_name' => false`, `'allow_self_signed' => true`.
   - **Por qué está**: en entornos locales Windows/XAMPP es frecuente que PHP no tenga configurado el certificado raíz `cacert.pem` y falle la verificación TLS al conectar con el servidor SMTP; esta opción evita ese bloqueo en desarrollo (en producción lo recomendable sería activar la verificación de certificados).
3. **Remitente, destinatario y codificación**:
   - `$remitente = $_ENV['SMTP_FROM'] ?? $_ENV['SMTP_USER'] ?? 'no-reply@localhost';`
   - `$mail->setFrom($remitente, 'Soporte - Outlet Virtual');`
   - `$mail->addAddress($correo_destino);`
   - `$mail->isHTML(true);` y `$mail->CharSet = 'UTF-8';`
4. **Retorno y manejo de fallos**:
   - Si `$mail->send()` tiene éxito, devuelve `true`.
   - Si lanza `PHPMailer\PHPMailer\Exception`, registra el detalle en el log del servidor con `error_log("El mensaje no pudo ser enviado. Mailer Error: {$mail->ErrorInfo}")` y devuelve `false` (permitiendo que el controlador maneje o informe el error sin romper la ejecución con una excepción fatal).

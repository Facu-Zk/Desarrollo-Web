<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class MailHelper {
    public static function enviarNotificacionCreacion(string $correo_destino) {
        $mail = new PHPMailer(true);

        try {
            // Configuración del servidor
            $mail->isSMTP();
            $mail->Host       = $_ENV['SMTP_HOST'] ?? 'smtp-relay.brevo.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = $_ENV['SMTP_USER'] ?? ''; // Login @smtp-brevo.com
            $mail->Password   = $_ENV['SMTP_PASS'] ?? ''; // Clave SMTP (no la de la cuenta)
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = (int)($_ENV['SMTP_PORT'] ?? 587);

            // Bypass de verificación SSL para entorno local (XAMPP)
            $mail->SMTPOptions = [
                'ssl' => [
                    'verify_peer'       => false,
                    'verify_peer_name'  => false,
                    'allow_self_signed' => true
                ]
            ];

            // Remitente (debe ser el correo verificado en Brevo) y destinatario
            $remitente = $_ENV['SMTP_FROM'] ?? $_ENV['SMTP_USER'] ?? 'no-reply@localhost';
            $mail->setFrom($remitente, 'Soporte - Outlet Virtual');
            $mail->addAddress($correo_destino);

            // Contenido
            $mail->isHTML(true);
            $mail->CharSet = 'UTF-8';
            $mail->Subject = 'Cuenta creada exitosamente';
            $mail->Body    = "Su cuenta ha sido creada exitosamente.<br>Su contraseña por defecto es: <b>123456</b><br>Por favor, cámbiela lo antes posible.";
            $mail->AltBody = "Su cuenta ha sido creada exitosamente.\nSu contraseña por defecto es: 123456\nPor favor, cámbiela lo antes posible.";

            $mail->send();
            return true;
        } catch (Exception $e) {
            error_log("El mensaje no pudo ser enviado. Mailer Error: {$mail->ErrorInfo}");
            return false;
        }
    }

    public static function enviarCodigo(string $correo_destino, string $codigo) {
        $mail = new PHPMailer(true);

        try {
            // Configuración del servidor
            $mail->isSMTP();
            $mail->Host       = $_ENV['SMTP_HOST'] ?? 'smtp-relay.brevo.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = $_ENV['SMTP_USER'] ?? ''; // Login @smtp-brevo.com
            $mail->Password   = $_ENV['SMTP_PASS'] ?? ''; // Clave SMTP (no la de la cuenta)
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = (int)($_ENV['SMTP_PORT'] ?? 587);

            // Bypass de verificación SSL para entorno local (XAMPP)
            $mail->SMTPOptions = [
                'ssl' => [
                    'verify_peer'       => false,
                    'verify_peer_name'  => false,
                    'allow_self_signed' => true
                ]
            ];

            // Remitente (debe ser el correo verificado en Brevo) y destinatario
            $remitente = $_ENV['SMTP_FROM'] ?? $_ENV['SMTP_USER'] ?? 'no-reply@localhost';
            $mail->setFrom($remitente, 'Soporte - Outlet Virtual');
            $mail->addAddress($correo_destino);

            // Contenido
            $mail->isHTML(true);
            $mail->CharSet = 'UTF-8';
            $mail->Subject = 'Código de Recuperación de Cuenta';
            $mail->Body    = "Su código de recuperación de cuenta es: <b>{$codigo}</b><br>Este código expirará en 15 minutos.";
            $mail->AltBody = "Su código de recuperación de cuenta es: {$codigo}\nEste código expirará en 15 minutos.";

            $mail->send();
            return true;
        } catch (Exception $e) {
            error_log("El mensaje no pudo ser enviado. Mailer Error: {$mail->ErrorInfo}");
            return false;
        }
    }

    public static function enviarCodigoVerificacion(string $correo_destino, string $codigo) {
        $mail = new PHPMailer(true);

        try {
            // Configuración del servidor
            $mail->isSMTP();
            $mail->Host       = $_ENV['SMTP_HOST'] ?? 'smtp-relay.brevo.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = $_ENV['SMTP_USER'] ?? ''; // Login @smtp-brevo.com
            $mail->Password   = $_ENV['SMTP_PASS'] ?? ''; // Clave SMTP (no la de la cuenta)
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = (int)($_ENV['SMTP_PORT'] ?? 587);

            // Bypass de verificación SSL para entorno local (XAMPP)
            $mail->SMTPOptions = [
                'ssl' => [
                    'verify_peer'       => false,
                    'verify_peer_name'  => false,
                    'allow_self_signed' => true
                ]
            ];

            // Remitente y destinatario
            $remitente = $_ENV['SMTP_FROM'] ?? $_ENV['SMTP_USER'] ?? 'no-reply@localhost';
            $mail->setFrom($remitente, 'Soporte - Outlet Virtual');
            $mail->addAddress($correo_destino);

            // Contenido
            $mail->isHTML(true);
            $mail->CharSet = 'UTF-8';
            $mail->Subject = 'Código de Verificación de Correo - Outlet Virtual';
            $mail->Body    = "Su código de verificación de correo electrónico es: <b>{$codigo}</b><br>Este código expirará en 15 minutos.<br>Si usted no solicitó esta acción, ignore este correo.";
            $mail->AltBody = "Su código de verificación de correo electrónico es: {$codigo}\nEste código expirará en 15 minutos.\nSi usted no solicitó esta acción, ignore este correo.";

            $mail->send();
            return true;
        } catch (Exception $e) {
            error_log("El código de verificación no pudo ser enviado a {$correo_destino}. Mailer Error: {$mail->ErrorInfo}");
            return false;
        }
    }
}
<?php

require_once __DIR__ . '/../../Libraries/vendor/autoload.php';

use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__ . '/../../../');
$dotenv->safeLoad();

require_once __DIR__ . '/../../Core/Database.php';
require_once __DIR__ . '/../../Models/ConfiguracionModel.php';
require_once __DIR__ . '/../../Models/UsuarioModel.php';
require_once __DIR__ . '/../../Models/DetalleUsuarioModel.php';
require_once __DIR__ . '/../../Models/VerificacionCorreoModel.php';
require_once __DIR__ . '/../../Core/MailHelper.php';

class VerificacionCorreoController
{
    private function obtenerConexion()
    {
        $database = new Database();
        return $database->getConnection();
    }

    public function enviarCodigo()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        header('Content-Type: application/json; charset=utf-8');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Método no permitido.']);
            return;
        }

        $correo = trim($_POST['correo'] ?? '');
        $contexto = (trim($_POST['contexto'] ?? 'registro') === 'perfil') ? 'perfil' : 'registro';

        if (empty($correo) || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            echo json_encode(['success' => false, 'message' => 'El formato del correo no es válido.']);
            return;
        }

        try {
            $db = $this->obtenerConexion();
            $detalleUsuarioModel = new DetalleUsuarioModel($db);
            $verificacionModel = new VerificacionCorreoModel($db);

            // 1. Validar ingreso público habilitado y unicidad del correo según el contexto
            if ($contexto === 'registro') {
                $configModel = new ConfiguracionModel($db);
                if ($configModel->obtenerValor('ingreso_abierto') !== '1') {
                    echo json_encode([
                        'success' => false,
                        'message' => 'El registro público se encuentra temporalmente deshabilitado.'
                    ]);
                    return;
                }
            }

            $detalleExistente = $detalleUsuarioModel->obtenerDetallePorEmail($correo);

            if ($contexto === 'registro') {
                if ($detalleExistente) {
                    $usuarioModel = new UsuarioModel($db);
                    $usuarioDueno = $usuarioModel->obtenerUsuarioPorId((int)$detalleExistente['id_usuario']);

                    // Permitir verificar el mismo correo solo si pertenece a una cuenta inactiva por auto-baja
                    $esAutoBaja = $usuarioDueno
                        && (int)$usuarioDueno['id_estado'] === 2
                        && $usuarioDueno['dado_de_baja_por'] !== null
                        && (int)$usuarioDueno['dado_de_baja_por'] === (int)$usuarioDueno['id'];

                    if (!$esAutoBaja) {
                        echo json_encode([
                            'success' => false,
                            'message' => 'El correo electrónico ya se encuentra registrado.'
                        ]);
                        return;
                    }
                }
            } elseif ($contexto === 'perfil') {
                if (!isset($_SESSION['usuario_id'])) {
                    echo json_encode(['success' => false, 'message' => 'No autorizado.']);
                    return;
                }
                $usuarioId = (int)$_SESSION['usuario_id'];
                if ($detalleExistente && (int)$detalleExistente['id_usuario'] !== $usuarioId) {
                    echo json_encode([
                        'success' => false,
                        'message' => 'El correo electrónico ya pertenece a otro usuario.'
                    ]);
                    return;
                }
            }

            // 2. Generar código de 6 dígitos
            $codigo = sprintf("%06d", mt_rand(0, 999999));
            $codigo_hash = password_hash($codigo, PASSWORD_DEFAULT);

            date_default_timezone_set('America/Argentina/Buenos_Aires');
            $fecha_expiracion = date('Y-m-d H:i:s', strtotime('+15 minutes'));

            // 3. Guardar código en la BD
            $guardado = $verificacionModel->guardarCodigo($correo, $codigo_hash, $fecha_expiracion);
            if (!$guardado) {
                echo json_encode(['success' => false, 'message' => 'No se pudo generar el código. Intente nuevamente.']);
                return;
            }

            // 4. Enviar correo vía MailHelper / Brevo
            $enviado = MailHelper::enviarCodigoVerificacion($correo, $codigo);
            if (!$enviado) {
                echo json_encode([
                    'success' => false,
                    'message' => 'No se pudo enviar el correo de verificación. Verifique que la dirección sea correcta.'
                ]);
                return;
            }

            $_SESSION['verificacion_correo_pendiente'] = $correo;
            $_SESSION['verificacion_expiracion'] = strtotime($fecha_expiracion);

            echo json_encode([
                'success' => true,
                'message' => 'Se envió un código de 6 dígitos a su correo.',
                'expira_en' => 900 // 15 minutos en segundos
            ]);
        } catch (Exception $e) {
            error_log("Error en VerificacionCorreoController::enviarCodigo -> " . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Ocurrió un error al procesar el envío del código.']);
        }
    }

    public function verificarCodigo()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        header('Content-Type: application/json; charset=utf-8');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Método no permitido.']);
            return;
        }

        $correo = trim($_POST['correo'] ?? '');
        $codigo = trim($_POST['codigo'] ?? '');

        // Si viene como array de inputs individuales
        if (isset($_POST['codigo']) && is_array($_POST['codigo'])) {
            $codigo = implode('', $_POST['codigo']);
        }

        if (empty($correo) || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            echo json_encode(['success' => false, 'message' => 'Correo inválido.']);
            return;
        }

        if (empty($codigo) || strlen($codigo) !== 6 || !ctype_digit($codigo)) {
            echo json_encode(['success' => false, 'message' => 'El código debe contener exactamente 6 números.']);
            return;
        }

        try {
            $db = $this->obtenerConexion();
            $verificacionModel = new VerificacionCorreoModel($db);

            $ultimoCodigo = $verificacionModel->obtenerUltimoCodigo($correo);
            if (!$ultimoCodigo) {
                echo json_encode(['success' => false, 'message' => 'No hay ningún código activo para este correo. Solicite uno nuevo.']);
                return;
            }

            date_default_timezone_set('America/Argentina/Buenos_Aires');
            $ahora = date('Y-m-d H:i:s');

            if ($ahora > $ultimoCodigo['fecha_expiracion']) {
                $verificacionModel->eliminarCodigosCorreo($correo);
                echo json_encode(['success' => false, 'message' => 'El código ha expirado. Por favor solicite uno nuevo.']);
                return;
            }

            if ((int)$ultimoCodigo['intentos'] >= 5) {
                $verificacionModel->eliminarCodigosCorreo($correo);
                echo json_encode(['success' => false, 'message' => 'Ha superado el límite de 5 intentos fallidos. Solicite un nuevo código.']);
                return;
            }

            if (!password_verify($codigo, $ultimoCodigo['codigo_hash'])) {
                $verificacionModel->incrementarIntentos((int)$ultimoCodigo['id']);
                $restantes = 5 - ((int)$ultimoCodigo['intentos'] + 1);
                if ($restantes <= 0) {
                    $verificacionModel->eliminarCodigosCorreo($correo);
                    echo json_encode(['success' => false, 'message' => 'Ha superado el límite de 5 intentos fallidos. Solicite un nuevo código.']);
                } else {
                    echo json_encode([
                        'success' => false,
                        'message' => "El código ingresado es incorrecto. Intentos restantes: {$restantes}."
                    ]);
                }
                return;
            }

            // Código correcto
            $verificacionModel->marcarVerificado((int)$ultimoCodigo['id']);

            // Marcar en sesión
            $_SESSION['correo_verificado_' . md5(strtolower($correo))] = true;
            $_SESSION['correo_verificado_actual'] = strtolower($correo);

            echo json_encode([
                'success' => true,
                'message' => '¡Correo electrónico verificado exitosamente!'
            ]);
        } catch (Exception $e) {
            error_log("Error en VerificacionCorreoController::verificarCodigo -> " . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Ocurrió un error al verificar el código.']);
        }
    }

    public function estadoCodigo()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        header('Content-Type: application/json; charset=utf-8');

        $correo = trim($_POST['correo'] ?? $_GET['correo'] ?? '');
        if (empty($correo) || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            echo json_encode(['activo' => false, 'verificado' => false]);
            return;
        }

        try {
            $db = $this->obtenerConexion();
            $verificacionModel = new VerificacionCorreoModel($db);

            $estaVerificado = $verificacionModel->estaVerificado($correo) ||
                              (!empty($_SESSION['correo_verificado_' . md5(strtolower($correo))]));

            if ($estaVerificado) {
                echo json_encode(['activo' => false, 'verificado' => true]);
                return;
            }

            $ultimoCodigo = $verificacionModel->obtenerUltimoCodigo($correo);
            if (!$ultimoCodigo) {
                echo json_encode(['activo' => false, 'verificado' => false]);
                return;
            }

            date_default_timezone_set('America/Argentina/Buenos_Aires');
            $tiempoRestante = strtotime($ultimoCodigo['fecha_expiracion']) - time();

            if ($tiempoRestante > 0 && (int)$ultimoCodigo['intentos'] < 5 && (int)$ultimoCodigo['es_verificado'] === 0) {
                echo json_encode([
                    'activo' => true,
                    'verificado' => false,
                    'tiempo_restante' => $tiempoRestante
                ]);
            } else {
                echo json_encode(['activo' => false, 'verificado' => false]);
            }
        } catch (Exception $e) {
            echo json_encode(['activo' => false, 'verificado' => false]);
        }
    }
}

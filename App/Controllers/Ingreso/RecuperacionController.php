<?php

require_once __DIR__ . '/../../Libraries/vendor/autoload.php';

use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__ . '/../../../');
$dotenv->safeLoad();

require_once __DIR__ . '/../../Core/Database.php';
require_once __DIR__ . '/../../Models/ConfiguracionModel.php';
require_once __DIR__ . '/../../Models/UsuarioModel.php';
require_once __DIR__ . '/../../Models/DetalleUsuarioModel.php';
require_once __DIR__ . '/../../Models/RolModel.php';
require_once __DIR__ . '/../../Models/UsuarioRolModel.php';
require_once __DIR__ . '/../../Models/RecuperacionContrasenaModel.php';
require_once __DIR__ . '/../../Core/MailHelper.php';

class RecuperacionController {

    private function esUsuarioStaff(int $id_usuario, PDO $db): bool {
        try {
            $usuarioRolModel = new UsuarioRolModel($db);
            $roles = $usuarioRolModel->obtenerRolesUsuario($id_usuario);
            $rolesStaff = ['Administrador', 'Vendedor', 'Secretario'];
            foreach ($roles as $r) {
                if (isset($r['nombre']) && in_array($r['nombre'], $rolesStaff, true)) {
                    return true;
                }
            }
        } catch (Exception $e) {
            error_log("Error en RecuperacionController::esUsuarioStaff -> " . $e->getMessage());
        }
        return false;
    }

    private function verificarAccesoRecuperacion() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (isset($_SESSION['usuario_id'])) {
            header('Location: ' . BASE_URL . 'Catalogo/index');
            exit();
        }

        $database = new Database();
        $db = $database->getConnection();
        $configModel = new ConfiguracionModel($db);

        if ($configModel->obtenerValor('ingreso_abierto') !== '1') {
            header('Location: ' . BASE_URL . 'LandingPage/index');
            exit();
        }

        return $db;
    }

    public function index() {
        $this->verificarAccesoRecuperacion();

        $tiempo_restante_codigo = 0;
        $correo_codigo_activo = '';
        if (isset($_SESSION['correo_recuperacion']) && isset($_SESSION['fecha_expiracion_codigo'])) {
            date_default_timezone_set('America/Argentina/Buenos_Aires');
            $tiempo_restante_codigo = max(0, $_SESSION['fecha_expiracion_codigo'] - time());
            if ($tiempo_restante_codigo > 0) {
                $correo_codigo_activo = $_SESSION['correo_recuperacion'];
            }
        }

        require_once __DIR__ . '/../../Views/Usuarios/Ingreso/recuperacion.php';
    }

    public function enviarCodigo() {
        $db = $this->verificarAccesoRecuperacion();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $isAjax = (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') || isset($_POST['ajax']);
            $correo = isset($_POST['correo']) ? trim($_POST['correo']) : '';

            if (empty($correo) || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
                if ($isAjax) {
                    header('Content-Type: application/json; charset=utf-8');
                    echo json_encode(['success' => false, 'message' => 'El formato del correo electrónico no es válido.']);
                    return;
                }
                header('Location: ' . BASE_URL . 'Recuperacion/index');
                return;
            }

            date_default_timezone_set('America/Argentina/Buenos_Aires');
            $fecha_expiracion = date('Y-m-d H:i:s', strtotime('+15 minutes'));

            try {
                $usuarioModel = new UsuarioModel($db);
                $detalleUsuarioModel = new DetalleUsuarioModel($db);
                $recuperacionModel = new RecuperacionContrasenaModel($db);

                $detalle = $detalleUsuarioModel->obtenerDetallePorEmail($correo);
                $usuario = $detalle ? $usuarioModel->obtenerUsuarioPorId((int)$detalle['id_usuario']) : null;

                if ($detalle && $usuario && (int)$usuario['id_estado'] === 1) {
                    $id_usuario = (int)$detalle['id_usuario'];

                    // Si el correo pertenece a un usuario de staff, NO se genera ni se envía código
                    if ($this->esUsuarioStaff($id_usuario, $db)) {
                        // Por seguridad, se purga cualquier código activo anterior
                        $recuperacionModel->eliminarCodigosUsuario($id_usuario);
                    } else {
                        // Generate 6 digit random code
                        $codigo = sprintf("%06d", mt_rand(0, 999999));

                        // Hash code
                        $codigo_hash = password_hash($codigo, PASSWORD_DEFAULT);

                        // Save to DB
                        $guardado = $recuperacionModel->guardarCodigo($id_usuario, $codigo_hash, $fecha_expiracion);

                        if ($guardado) {
                            // Send email
                            MailHelper::enviarCodigo($correo, $codigo);
                        }
                    }
                }

                // Redirigir siempre a la vista del código, exista o no (o esté inactivo), sin dar error.
                $_SESSION['correo_recuperacion'] = $correo;
                $_SESSION['intentos_codigo'] = 0; // Reiniciar contador de intentos al enviar un código nuevo
                $_SESSION['fecha_expiracion_codigo'] = strtotime($fecha_expiracion);

                if ($isAjax) {
                    header('Content-Type: application/json; charset=utf-8');
                    echo json_encode([
                        'success' => true,
                        'message' => 'Se envió un código temporal de recuperación a su correo.',
                        'correo' => $correo,
                        'expira_en' => 900
                    ]);
                    return;
                }

                header('Location: ' . BASE_URL . 'Recuperacion/ingresarCodigo');
                return;
            } catch (Exception $e) {
                error_log("Error en RecuperacionController::enviarCodigo -> " . $e->getMessage());
                if ($isAjax) {
                    header('Content-Type: application/json; charset=utf-8');
                    echo json_encode(['success' => false, 'message' => 'Ocurrió un error al procesar el envío del código.']);
                    return;
                }
                header('Location: ' . BASE_URL . 'Recuperacion/ingresarCodigo');
                return;
            }
        }

        header('Location: ' . BASE_URL . 'Recuperacion/index');
    }

    public function ingresarCodigo() {
        $this->verificarAccesoRecuperacion();

        require_once __DIR__ . '/../../Views/Usuarios/Ingreso/codigo.php';
    }

    public function verificarCodigo() {
        $db = $this->verificarAccesoRecuperacion();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $isAjax = (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') || isset($_POST['ajax']);

            $codigo_input = $_POST['codigo'] ?? '';
            $codigo = is_array($codigo_input) ? implode('', $codigo_input) : trim($codigo_input);

            $correo = isset($_SESSION['correo_recuperacion']) ? $_SESSION['correo_recuperacion'] : '';
            if (empty($correo) && !empty($_POST['correo'])) {
                $correo = trim($_POST['correo']);
                $_SESSION['correo_recuperacion'] = $correo;
            }

            $errores = [];

            if (empty($correo)) {
                if ($isAjax) {
                    header('Content-Type: application/json; charset=utf-8');
                    echo json_encode(['success' => false, 'message' => 'No hay un correo asociado a la recuperación.']);
                    return;
                }
                header('Location: ' . BASE_URL . 'Recuperacion/index');
                return;
            }

            if (!isset($_SESSION['intentos_codigo'])) {
                $_SESSION['intentos_codigo'] = 0;
            }

            if ($_SESSION['intentos_codigo'] >= 5) {
                $errores[] = 'Ha superado el límite máximo de intentos. Por favor, solicite un nuevo código.';
            } elseif (strlen($codigo) !== 6 || !ctype_digit($codigo)) {
                $errores[] = 'El código debe contener exactamente 6 números.';
            }

            if (empty($errores)) {
                try {
                    $usuarioModel = new UsuarioModel($db);
                    $detalleUsuarioModel = new DetalleUsuarioModel($db);
                    $recuperacionModel = new RecuperacionContrasenaModel($db);

                    $detalle = $detalleUsuarioModel->obtenerDetallePorEmail($correo);
                    $usuario = $detalle ? $usuarioModel->obtenerUsuarioPorId((int)$detalle['id_usuario']) : null;

                    if ($detalle && $usuario && (int)$usuario['id_estado'] === 1) {
                        $id_usuario = (int)$detalle['id_usuario'];

                        // Si es usuario de staff, nunca tiene código válido ni puede avanzar
                        if ($this->esUsuarioStaff($id_usuario, $db)) {
                            $_SESSION['intentos_codigo']++;
                            if ($_SESSION['intentos_codigo'] >= 5) {
                                $_SESSION['fecha_expiracion_codigo'] = 0;
                                $errores[] = 'Ha superado el límite de 5 intentos fallidos. Por seguridad, solicite un código nuevo.';
                            } else {
                                $restantes = 5 - $_SESSION['intentos_codigo'];
                                $errores[] = "El código ingresado es incorrecto. Intentos restantes: {$restantes}.";
                            }
                        } else {
                            date_default_timezone_set('America/Argentina/Buenos_Aires');
                            $ahora = date('Y-m-d H:i:s');

                            $ultimo_codigo = $recuperacionModel->obtenerUltimoCodigo($id_usuario);

                            if ($ultimo_codigo) {
                                if ($ahora > $ultimo_codigo['fecha_expiracion']) {
                                    $recuperacionModel->eliminarCodigosUsuario($id_usuario);
                                    $errores[] = 'El código ha expirado. Solicite uno nuevo.';
                                } else if (!password_verify($codigo, $ultimo_codigo['codigo_hash'])) {
                                    $_SESSION['intentos_codigo']++;

                                    if ($_SESSION['intentos_codigo'] >= 5) {
                                        $recuperacionModel->eliminarCodigosUsuario($id_usuario);
                                        $_SESSION['fecha_expiracion_codigo'] = 0;
                                        $errores[] = 'Ha superado el límite de 5 intentos fallidos. Por seguridad, el código fue invalidado; solicite uno nuevo.';
                                    } else {
                                        $restantes = 5 - $_SESSION['intentos_codigo'];
                                        $errores[] = "El código ingresado es incorrecto. Intentos restantes: {$restantes}.";
                                    }
                                } else {
                                    // Código válido
                                    unset($_SESSION['intentos_codigo']);
                                    $_SESSION['codigo_verificado'] = true;
                                    $_SESSION['id_usuario_recuperacion'] = $id_usuario;

                                    if ($isAjax) {
                                        header('Content-Type: application/json; charset=utf-8');
                                        echo json_encode([
                                            'success' => true,
                                            'message' => 'Código verificado con éxito.',
                                            'redirect' => BASE_URL . 'Recuperacion/nuevaContrasena'
                                        ]);
                                        return;
                                    }

                                    header('Location: ' . BASE_URL . 'Recuperacion/nuevaContrasena');
                                    return;
                                }
                            } else {
                                $_SESSION['intentos_codigo']++;
                                if ($_SESSION['intentos_codigo'] >= 5) {
                                    $_SESSION['fecha_expiracion_codigo'] = 0;
                                    $errores[] = 'Ha superado el límite de 5 intentos fallidos. Por seguridad, solicite un código nuevo.';
                                } else {
                                    $restantes = 5 - $_SESSION['intentos_codigo'];
                                    $errores[] = "El código ingresado es incorrecto. Intentos restantes: {$restantes}.";
                                }
                            }
                        }
                    } else {
                        // Si el correo no existe o la cuenta está inactiva, igual contabilizamos el intento para no revelar estado de cuenta
                        $_SESSION['intentos_codigo']++;
                        if ($_SESSION['intentos_codigo'] >= 5) {
                            $_SESSION['fecha_expiracion_codigo'] = 0;
                            $errores[] = 'Ha superado el límite de 5 intentos fallidos. Por seguridad, solicite un código nuevo.';
                        } else {
                            $restantes = 5 - $_SESSION['intentos_codigo'];
                            $errores[] = "El código ingresado es incorrecto. Intentos restantes: {$restantes}.";
                        }
                    }
                } catch (Exception $e) {
                    error_log("Error en RecuperacionController::verificarCodigo -> " . $e->getMessage());
                    $errores[] = 'Ocurrió un error al verificar el código.';
                }
            }

            if ($isAjax) {
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode([
                    'success' => false,
                    'message' => !empty($errores) ? end($errores) : 'Ocurrió un error al verificar el código.'
                ]);
                return;
            }

            require_once __DIR__ . '/../../Views/Usuarios/Ingreso/codigo.php';
        } else {
            header('Location: ' . BASE_URL . 'Recuperacion/ingresarCodigo');
        }
    }

    public function nuevaContrasena() {
        $db = $this->verificarAccesoRecuperacion();

        if (!isset($_SESSION['codigo_verificado']) || !$_SESSION['codigo_verificado'] || !isset($_SESSION['id_usuario_recuperacion'])) {
            header('Location: ' . BASE_URL . 'Recuperacion/index');
            return;
        }

        // Defensa en profundidad: si el usuario es staff, invalidar sesión y redirigir
        if ($this->esUsuarioStaff((int)$_SESSION['id_usuario_recuperacion'], $db)) {
            unset(
                $_SESSION['codigo_verificado'],
                $_SESSION['id_usuario_recuperacion'],
                $_SESSION['correo_recuperacion'],
                $_SESSION['fecha_expiracion_codigo'],
                $_SESSION['intentos_codigo']
            );
            header('Location: ' . BASE_URL . 'LandingPage/index');
            return;
        }

        require_once __DIR__ . '/../../Views/Usuarios/Ingreso/nueva_contrasena.php';
    }

    public function guardarNuevaContrasena() {
        $db = $this->verificarAccesoRecuperacion();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            if (!isset($_SESSION['codigo_verificado']) || !$_SESSION['codigo_verificado'] || !isset($_SESSION['id_usuario_recuperacion'])) {
                header('Location: ' . BASE_URL . 'Recuperacion/index');
                return;
            }

            $contrasena = isset($_POST['contrasena']) ? $_POST['contrasena'] : '';
            $rep_contrasena = isset($_POST['rep-contrasena']) ? $_POST['rep-contrasena'] : '';
            $id_usuario = (int)$_SESSION['id_usuario_recuperacion'];

            $errores = [];

            if (empty($contrasena)) {
                $errores[] = 'La contraseña es requerida.';
            } elseif (strlen($contrasena) < 8 || !preg_match('/[A-Z]/', $contrasena) || !preg_match('/[a-z]/', $contrasena) || !preg_match('/[0-9]/', $contrasena) || !preg_match('/[^a-zA-Z0-9]/', $contrasena)) {
                $errores[] = 'La contraseña debe tener al menos 8 caracteres, una mayúscula, una minúscula, un número y un carácter especial.';
            }

            if (empty($rep_contrasena)) {
                $errores[] = 'Debe repetir la contraseña.';
            } elseif ($contrasena !== $rep_contrasena) {
                $errores[] = 'Las contraseñas no coinciden.';
            }

            if (empty($errores)) {
                try {
                    $usuarioModel = new UsuarioModel($db);
                    $usuario = $usuarioModel->obtenerUsuarioPorId($id_usuario);

                    if (!$usuario || (int)$usuario['id_estado'] !== 1 || $this->esUsuarioStaff($id_usuario, $db)) {
                        unset(
                            $_SESSION['codigo_verificado'],
                            $_SESSION['id_usuario_recuperacion'],
                            $_SESSION['correo_recuperacion'],
                            $_SESSION['fecha_expiracion_codigo'],
                            $_SESSION['intentos_codigo']
                        );
                        header('Location: ' . BASE_URL . 'LandingPage/index');
                        return;
                    }

                    $contrasena_hash = password_hash($contrasena, PASSWORD_DEFAULT);
                    $actualizado = $usuarioModel->actualizarContrasena($id_usuario, $contrasena_hash);

                    if ($actualizado) {
                        // Eliminar códigos de recuperación
                        $recuperacionModel = new RecuperacionContrasenaModel($db);
                        $recuperacionModel->eliminarCodigosUsuario($id_usuario);

                        // Limpiar sesión
                        unset($_SESSION['codigo_verificado']);
                        unset($_SESSION['id_usuario_recuperacion']);
                        unset($_SESSION['correo_recuperacion']);
                        unset($_SESSION['fecha_expiracion_codigo']);
                        unset($_SESSION['intentos_codigo']);

                        header('Location: ' . BASE_URL . 'Login/index?recuperada=1');
                        return;
                    } else {
                        $errores[] = 'No se pudo actualizar la contraseña. Intente nuevamente.';
                    }
                } catch (Exception $e) {
                    error_log("Error en RecuperacionController::guardarNuevaContrasena -> " . $e->getMessage());
                    $errores[] = 'Ocurrió un error al guardar la contraseña.';
                }
            }

            require_once __DIR__ . '/../../Views/Usuarios/Ingreso/nueva_contrasena.php';
        } else {
            header('Location: ' . BASE_URL . 'Recuperacion/nuevaContrasena');
        }
    }
}
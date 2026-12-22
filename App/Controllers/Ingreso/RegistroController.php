<?php

require_once __DIR__ . '/../../Libraries/vendor/autoload.php';

use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__ . '/../../../');
$dotenv->safeLoad();

require_once __DIR__ . '/../../Core/Database.php';
require_once __DIR__ . '/../../Models/UsuarioModel.php';
require_once __DIR__ . '/../../Models/DetalleUsuarioModel.php';
require_once __DIR__ . '/../../Models/RolModel.php';
require_once __DIR__ . '/../../Models/UsuarioRolModel.php';
require_once __DIR__ . '/../../Models/ConfiguracionModel.php';
require_once __DIR__ . '/../../Models/VerificacionCorreoModel.php';

class RegistroController {

    public function index() {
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

        $errores = [];
        $mensajes = [];

        $tipo_usuario = 'persona';
        $correo = '';
        $cuit_cuil_ingresado = '';
        $telefono = '';
        $nombre = '';
        $apellido = '';
        $razon_social = '';

        require_once __DIR__ . '/../../Views/Usuarios/Ingreso/registro.php';
    }

    public function registrar() {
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

        $errores = [];
        $mensajes = [];

        $tipo_usuario = isset($_POST['tipo_usuario']) ? trim($_POST['tipo_usuario']) : 'persona';
        $correo = isset($_POST['correo']) ? trim($_POST['correo']) : '';
        $cuit_cuil_ingresado = isset($_POST['cuit_cuil']) ? trim($_POST['cuit_cuil']) : '';
        $telefono = isset($_POST['telefono']) ? trim($_POST['telefono']) : '';
        $nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
        $apellido = isset($_POST['apellido']) ? trim($_POST['apellido']) : '';
        $razon_social = isset($_POST['razon_social']) ? trim($_POST['razon_social']) : '';
        $contrasena = isset($_POST['contrasena']) ? $_POST['contrasena'] : '';
        $rep_contrasena = isset($_POST['rep-contrasena']) ? $_POST['rep-contrasena'] : '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            // Validaciones básicas (mismo criterio que PanelController y StaffAdminController)
            if (empty($correo)) {
                $errores[] = 'El correo electrónico es requerido.';
            } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
                $errores[] = 'El formato del correo electrónico no es válido.';
            }

            if (empty($cuit_cuil_ingresado)) {
                $errores[] = 'El CUIT/CUIL es requerido.';
            } elseif (!preg_match('/^[0-9]{11}$/', $cuit_cuil_ingresado)) {
                $errores[] = 'El CUIT/CUIL debe contener exactamente 11 números, sin espacios ni símbolos.';
            }

            if (!empty($telefono) && !preg_match('/^[0-9]{1,13}$/', $telefono)) {
                $errores[] = 'El teléfono debe contener solo números, sin espacios ni símbolos (hasta 13 dígitos).';
            }

            if ($tipo_usuario === 'persona') {
                if (empty($nombre)) {
                    $errores[] = 'El nombre es requerido.';
                } elseif (!preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$/u', $nombre)) {
                    $errores[] = 'El nombre solo puede contener letras y espacios.';
                }

                if (empty($apellido)) {
                    $errores[] = 'El apellido es requerido.';
                } elseif (!preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$/u', $apellido)) {
                    $errores[] = 'El apellido solo puede contener letras y espacios.';
                }
            } elseif ($tipo_usuario === 'empresa') {
                if (empty($razon_social)) {
                    $errores[] = 'La razón social es requerida.';
                } elseif (!preg_match('/^[a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ\s\.,&-]+$/u', $razon_social)) {
                    $errores[] = 'La razón social contiene caracteres inválidos.';
                }
            } else {
                $errores[] = 'Tipo de usuario inválido.';
            }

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
                    $detalleUsuarioModel = new DetalleUsuarioModel($db);
                    $rolModel = new RolModel($db);
                    $usuarioRolModel = new UsuarioRolModel($db);
                    $verificacionModel = new VerificacionCorreoModel($db);

                    // Verificar que el correo haya sido validado previamente mediante código
                    $estaVerificado = $verificacionModel->estaVerificado($correo) ||
                                      (!empty($_SESSION['correo_verificado_' . md5(strtolower($correo))]));

                    if (!$estaVerificado) {
                        $errores[] = 'Debe verificar su correo electrónico mediante el código enviado antes de continuar.';
                    }

                    if (empty($errores)) {
                        // Verificar correo duplicado
                        $detalleExistente = $detalleUsuarioModel->obtenerDetallePorEmail($correo);

                        // Verificar CUIL duplicado
                        $usuarioExistente = $usuarioModel->obtenerUsuarioPorCuil($cuit_cuil_ingresado);

                        if ($usuarioExistente) {
                            if ($usuarioExistente['id_estado'] == 1) {
                                $errores[] = 'CUIL o correo ya registrados, desea intentar <a href="' . BASE_URL . 'Recuperacion/index" class="alert-link">recuperar la contraseña</a>?';
                            } else {
                                // Está inactivo, verificamos por quién fue dado de baja
                                if ($usuarioExistente['dado_de_baja_por'] !== null && $usuarioExistente['dado_de_baja_por'] != $usuarioExistente['id']) {
                                    $errores[] = 'Usuario Dado de Baja';
                                } elseif ($detalleExistente && $detalleExistente['id_usuario'] != $usuarioExistente['id']) {
                                    $errores[] = 'CUIL o correo ya registrados, desea intentar <a href="' . BASE_URL . 'Recuperacion/index" class="alert-link">recuperar la contraseña</a>?';
                                } else {
                                    $db->beginTransaction();

                                    $contrasena_hash = password_hash($contrasena, PASSWORD_DEFAULT);
                                    $usuarioModel->actualizarContrasena($usuarioExistente['id'], $contrasena_hash);
                                    $usuarioModel->reactivar($usuarioExistente['id'], $usuarioExistente['id']); // El mismo usuario se reactiva

                                    $n = $tipo_usuario === 'persona' ? $nombre : null;
                                    $a = $tipo_usuario === 'persona' ? $apellido : null;
                                    $rs = $tipo_usuario === 'empresa' ? $razon_social : null;

                                    $detalleUsuarioModel->actualizarDetalle($usuarioExistente['id'], $n, $a, $rs, $correo, $telefono);

                                    $rolNombre = ucfirst(strtolower($tipo_usuario));
                                    $rol = $rolModel->obtenerRolPorNombre($rolNombre);
                                    if ($rol) {
                                        $usuarioRolModel->actualizarRol($usuarioExistente['id'], $rol, $usuarioExistente['id']);
                                    }

                                    $db->commit();

                                    // Limpiar verificación usada
                                    $verificacionModel->eliminarCodigosCorreo($correo);
                                    unset($_SESSION['correo_verificado_' . md5(strtolower($correo))]);

                                    header('Location: ' . BASE_URL . 'Login/index?registro=reactivado');
                                    exit();
                                }
                            }
                        } else {
                            // Es un usuario completamente nuevo
                            if ($detalleExistente) {
                                $errores[] = 'CUIL o correo ya registrados, desea intentar <a href="' . BASE_URL . 'Recuperacion/index" class="alert-link">recuperar la contraseña</a>?';
                            } else {
                                $db->beginTransaction();

                                $contrasena_hash = password_hash($contrasena, PASSWORD_DEFAULT);
                                $nuevoUsuarioId = $usuarioModel->crearUsuario($cuit_cuil_ingresado, $contrasena_hash, null);

                                if ($nuevoUsuarioId) {
                                    $n = $tipo_usuario === 'persona' ? $nombre : null;
                                    $a = $tipo_usuario === 'persona' ? $apellido : null;
                                    $rs = $tipo_usuario === 'empresa' ? $razon_social : null;

                                    if (!$detalleUsuarioModel->crearDetalle($nuevoUsuarioId, $n, $a, $rs, $correo, $telefono)) {
                                        throw new Exception('No se pudo crear el detalle del usuario.');
                                    }

                                    $rolNombre = ucfirst(strtolower($tipo_usuario));
                                    $rol = $rolModel->obtenerRolPorNombre($rolNombre);
                                    if ($rol && !$usuarioRolModel->asignarRol($nuevoUsuarioId, $rol, null)) {
                                        throw new Exception('No se pudo asignar el rol del usuario.');
                                    }

                                    $db->commit();

                                    // Limpiar verificación usada
                                    $verificacionModel->eliminarCodigosCorreo($correo);
                                    unset($_SESSION['correo_verificado_' . md5(strtolower($correo))]);

                                    header('Location: ' . BASE_URL . 'Login/index?registro=exito');
                                    exit();
                                } else {
                                    $db->rollBack();
                                    $errores[] = 'Ocurrió un error al registrar el usuario.';
                                }
                            }
                        }
                    }

                } catch (Exception $e) {
                    if ($db->inTransaction()) {
                        $db->rollBack();
                    }
                    $errores[] = 'Ocurrió un error inesperado al procesar la solicitud.';
                    error_log('Error en RegistroController: ' . $e->getMessage());
                }
            }
        } else {
            header('Location: ' . BASE_URL . 'Registro/index');
            exit();
        }

        require_once __DIR__ . '/../../Views/Usuarios/Ingreso/registro.php';
    }
}

<?php

require_once __DIR__ . '/../../Libraries/vendor/autoload.php';

use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__ . '/../../../');
$dotenv->safeLoad();

require_once __DIR__ . '/../../Core/Database.php';
require_once __DIR__ . '/../../Models/UsuarioModel.php';
require_once __DIR__ . '/../../Models/ConfiguracionModel.php';

class LoginController {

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
        $cuit_cuil_ingresado = '';

        $mensaje_exito = '';
        if (isset($_GET['registro'])) {
            if ($_GET['registro'] === 'exito') {
                $mensaje_exito = 'Usuario creado correctamente.';
            } elseif ($_GET['registro'] === 'reactivado') {
                $mensaje_exito = 'Usuario reactivado exitosamente.';
            }
        }
        if (isset($_GET['recuperada']) && $_GET['recuperada'] === '1') {
            $mensaje_exito = 'Contraseña actualizada correctamente.';
        }

        // Cargar la vista de login para usuarios
        require_once __DIR__ . '/../../Views/Usuarios/Ingreso/login.php';
    }

    public function autenticar() {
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
        $cuit_cuil_ingresado = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $cuit_cuil_ingresado = isset($_POST['cuit_cuil']) ? trim($_POST['cuit_cuil']) : '';
            $contrasena = isset($_POST['contrasena']) ? $_POST['contrasena'] : '';

            if (empty($cuit_cuil_ingresado) || empty($contrasena)) {
                $errores[] = 'Por favor complete todos los campos.';
            } elseif (!preg_match('/^[0-9]{11}$/', $cuit_cuil_ingresado)) {
                $errores[] = 'El formato del CUIT/CUIL no es válido (debe tener 11 números).';
            } else {
                try {
                    $usuarioModel = new UsuarioModel($db);

                    $usuario = $usuarioModel->obtenerUsuarioPorCuil($cuit_cuil_ingresado);

                    if ($usuario && password_verify($contrasena, $usuario['contrasena'])) {
                        // Validar estado activo
                        if ($usuario['id_estado'] == 1) {
                            // Validar rol (permitir a todos los usuarios, tanto clientes como staff)
                            $roles_permitidos = ['Persona', 'Empresa', 'Administrador', 'Vendedor', 'Secretario'];
                            $tiene_rol_valido = !empty(array_intersect($usuario['roles'], $roles_permitidos));

                            if ($tiene_rol_valido) {
                                // Fetch user details for greeting
                                require_once __DIR__ . '/../../Models/DetalleUsuarioModel.php';
                                $detalleUsuarioModel = new DetalleUsuarioModel($db);
                                $detalle = $detalleUsuarioModel->obtenerDetallePorIdUsuario($usuario['id']);

                                $nombre_usuario = '';
                                if ($detalle) {
                                    if (!empty($detalle['nombre']) && !empty($detalle['apellido'])) {
                                        $nombre_usuario = trim($detalle['nombre']) . ' ' . trim($detalle['apellido']);
                                    } elseif (!empty($detalle['razon_social'])) {
                                        $nombre_usuario = trim($detalle['razon_social']);
                                    }
                                }

                                $_SESSION['usuario_id'] = $usuario['id'];
                                $_SESSION['cuil_cuit'] = $usuario['cuil_cuit'];
                                $_SESSION['roles'] = $usuario['roles'];
                                $_SESSION['nombre_usuario'] = $nombre_usuario;

                                // Redirigir a productos (catálogo)
                                header('Location: ' . BASE_URL . 'Catalogo/index');
                                exit();
                            } else {
                                $errores[] = 'Credenciales invalidas.';
                            }
                        } else {
                            // Usuario inactivo
                            $errores[] = 'Credenciales invalidas.';
                        }
                    } else {
                        $errores[] = 'Credenciales invalidas.';
                    }
                } catch (Exception $e) {
                    error_log('Error en LoginController::autenticar -> ' . $e->getMessage());
                    $errores[] = 'Credenciales invalidas.';
                }
            }

            // Manejo de errores
            if (!empty($errores)) {
                require_once __DIR__ . '/../../Views/Usuarios/Ingreso/login.php';
                return;
            }
        } else {
            // Redirigir al GET si no es POST
            header('Location: ' . BASE_URL . 'Login/index');
            exit();
        }
    }

    public function logout()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Vaciar los datos de la sesión.
        $_SESSION = [];

        // Eliminar la cookie de sesión del navegador.
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                [
                    'expires' => time() - 42000,
                    'path' => $params['path'],
                    'domain' => $params['domain'],
                    'secure' => $params['secure'],
                    'httponly' => $params['httponly'],
                    'samesite' => $params['samesite'] ?? 'Lax'
                ]
            );
        }

        // Destruir la sesión en el servidor.
        session_destroy();

        header('Location: ' . BASE_URL . 'LandingPage/index');
        exit;
    }
}

<?php
require_once __DIR__ . '/../../Libraries/vendor/autoload.php';

use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__ . '/../../../');
$dotenv->safeLoad();

require_once __DIR__ . '/../../Core/Database.php';
require_once __DIR__ . '/../../Models/UsuarioModel.php';

class AdminLoginController
{
    public function index()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (isset($_SESSION['usuario_id'])) {
            $roles = $_SESSION['roles'] ?? [];
            if (!empty(array_intersect($roles, ['Administrador', 'Vendedor', 'Secretario']))) {
                header('Location: ' . BASE_URL . 'StaffAdmin/index');
            } else {
                header('Location: ' . BASE_URL . 'Catalogo/index');
            }
            exit();
        }

        $errores = [];
        $cuit_cuil_ingresado = '';
        require_once __DIR__ . '/../../Views/Administracion/login.php';
    }

    public function autenticar()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (isset($_SESSION['usuario_id'])) {
            $roles = $_SESSION['roles'] ?? [];
            if (!empty(array_intersect($roles, ['Administrador', 'Vendedor', 'Secretario']))) {
                header('Location: ' . BASE_URL . 'StaffAdmin/index');
            } else {
                header('Location: ' . BASE_URL . 'Catalogo/index');
            }
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // 1. Capturar datos básicos
            $cuit_cuil_ingresado = isset($_POST['cuit_cuil']) ? trim($_POST['cuit_cuil']) : '';
            $contrasena = $_POST['contrasena'] ?? '';

            $errores = [];

            // 2. VALIDACIONES DEL SERVIDOR (mismo criterio que LoginController)
            if (empty($cuit_cuil_ingresado) || empty($contrasena)) {
                $errores[] = "Por favor complete todos los campos.";
            } elseif (!preg_match('/^[0-9]{11}$/', $cuit_cuil_ingresado)) {
                $errores[] = "El formato del CUIL no es válido (debe tener 11 números).";
            } else {
                // 3. SI NO HAY ERRORES, BUSCAR USUARIO
                try {
                    $database = new Database();
                    $conexionPDO = $database->getConnection();
                    $modeloUsuario = new UsuarioModel($conexionPDO);

                    $usuario = $modeloUsuario->obtenerUsuarioPorCuil($cuit_cuil_ingresado);

                    // 4. VALIDAR CREDENCIALES CON EL HASH REAL DE LA BD
                    if ($usuario && password_verify($contrasena, $usuario['contrasena'])) {
                        if ($usuario['id_estado'] == 1) {
                            // Validar rol (Admin, Vendedor, Secretario)
                            $roles_permitidos = ['Administrador', 'Vendedor', 'Secretario'];
                            $tiene_rol_valido = !empty(array_intersect($usuario['roles'], $roles_permitidos));

                            if ($tiene_rol_valido) {
                                // Fetch user details for greeting
                                require_once __DIR__ . '/../../Models/DetalleUsuarioModel.php';
                                $detalleUsuarioModel = new DetalleUsuarioModel($conexionPDO);
                                $detalle = $detalleUsuarioModel->obtenerDetallePorIdUsuario($usuario['id']);

                                $nombre_usuario = '';
                                if ($detalle) {
                                    if (!empty($detalle['nombre']) && !empty($detalle['apellido'])) {
                                        $nombre_usuario = trim($detalle['nombre']) . ' ' . trim($detalle['apellido']);
                                    } elseif (!empty($detalle['razon_social'])) {
                                        $nombre_usuario = trim($detalle['razon_social']);
                                    }
                                }

                                // Crear variables de sesión básicas
                                $_SESSION['usuario_id'] = $usuario['id'];
                                $_SESSION['cuil_cuit'] = $usuario['cuil_cuit'];
                                $_SESSION['roles'] = $usuario['roles'];
                                $_SESSION['nombre_usuario'] = $nombre_usuario;

                                // 5. REDIRECCIÓN INTELIGENTE
                                header('Location: ' . BASE_URL . 'StaffAdmin/index');
                                exit();
                            } else {
                                $errores[] = "Credenciales invalidas.";
                            }
                        } else {
                            $errores[] = "Credenciales invalidas.";
                        }
                    } else {
                        // Mensaje genérico por seguridad
                        $errores[] = "Credenciales invalidas.";
                    }
                } catch (Exception $e) {
                    error_log("Error en AdminLoginController::autenticar -> " . $e->getMessage());
                    $errores[] = "Credenciales invalidas.";
                }
            }

            // 6. MANEJO DE ERRORES REAL (Vuelve a cargar la vista inyectando el array de fallas)
            if (!empty($errores)) {
                require_once __DIR__ . '/../../Views/Administracion/login.php';
                return;
            }
        } else {
            header('Location: ' . BASE_URL . 'AdminLogin/index');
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

        header('Location: ' . BASE_URL . 'AdminLogin/index');
        exit;
    }
}

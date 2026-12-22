<?php

require_once __DIR__ . '/../../Libraries/vendor/autoload.php';

use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__ . '/../../../');
$dotenv->safeLoad();

require_once __DIR__ . '/../../Core/Database.php';
require_once __DIR__ . '/../../Models/UsuarioModel.php';
require_once __DIR__ . '/../../Models/DetalleUsuarioModel.php';
require_once __DIR__ . '/../../Models/VerificacionCorreoModel.php';

class PanelController {
    private $db;
    private $usuarioModel;
    private $detalleUsuarioModel;
    private $verificacionModel;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->usuarioModel = new UsuarioModel($this->db);
        $this->detalleUsuarioModel = new DetalleUsuarioModel($this->db);
        $this->verificacionModel = new VerificacionCorreoModel($this->db);
    }

    private function verificarAcceso() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['usuario_id']) || empty($_SESSION['roles'])) {
            header('Location: ' . BASE_URL . 'Login/index');
            exit();
        }

        $roles_permitidos = ['Persona', 'Empresa'];
        $tiene_rol_valido = !empty(array_intersect($_SESSION['roles'], $roles_permitidos));

        if (!$tiene_rol_valido) {
            header('Location: ' . BASE_URL . 'Catalogo/index');
            exit();
        }

        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('Cache-Control: post-check=0, pre-check=0', false);
        header('Pragma: no-cache');
        header('Expires: 0');
    }

    public function perfil() {
        $this->verificarAcceso();

        $usuario_id = $_SESSION['usuario_id'];

        $usuario = $this->usuarioModel->obtenerUsuarioPorId($usuario_id);
        $detalleUsuario = $this->detalleUsuarioModel->obtenerDetallePorIdUsuario($usuario_id);

        $roles = $_SESSION['roles'];

        require_once __DIR__ . '/../../Views/Usuarios/Navegacion/perfil.php';
    }

    public function actualizarPerfil() {
        header('Content-Type: application/json; charset=utf-8');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Método no permitido']);
            return;
        }

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['usuario_id']) || empty(array_intersect($_SESSION['roles'] ?? [], ['Persona', 'Empresa']))) {
            echo json_encode(['success' => false, 'message' => 'No autorizado']);
            return;
        }

        $usuario_id = $_SESSION['usuario_id'];
        $errores = [];

        $cuit_cuil = trim($_POST['cuit_cuil'] ?? '');
        $correo_electronico = trim($_POST['correo_electronico'] ?? '');
        $telefono = trim($_POST['telefono'] ?? '');
        $nombre = null;
        $apellido = null;
        $razon_social = null;

        if (in_array('Persona', $_SESSION['roles'])) {
            $nombre = trim($_POST['nombre'] ?? '');
            $apellido = trim($_POST['apellido'] ?? '');

            if (empty($nombre)) $errores[] = "El nombre es requerido.";
            elseif (!preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$/u', $nombre)) $errores[] = "El nombre solo puede contener letras y espacios.";

            if (empty($apellido)) $errores[] = "El apellido es requerido.";
            elseif (!preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$/u', $apellido)) $errores[] = "El apellido solo puede contener letras y espacios.";
        }

        if (in_array('Empresa', $_SESSION['roles'])) {
            $razon_social = trim($_POST['razon_social'] ?? '');

            if (empty($razon_social)) $errores[] = "La razón social es requerida.";
            elseif (!preg_match('/^[a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ\s\.,&-]+$/u', $razon_social)) $errores[] = "La razón social contiene caracteres inválidos.";
        }

        if (empty($cuit_cuil)) {
            $errores[] = "El CUIT/CUIL es requerido.";
        } elseif (!preg_match('/^[0-9]{11}$/', $cuit_cuil)) {
            $errores[] = "El CUIT/CUIL debe contener exactamente 11 números, sin espacios ni símbolos.";
        }

        if (empty($correo_electronico)) {
            $errores[] = "El correo electrónico es requerido.";
        } elseif (!filter_var($correo_electronico, FILTER_VALIDATE_EMAIL)) {
            $errores[] = "El formato del correo electrónico no es válido.";
        }

        if (!empty($telefono) && !preg_match('/^[0-9]{1,13}$/', $telefono)) {
            $errores[] = "El teléfono debe contener solo números, sin espacios ni símbolos (hasta 13 dígitos).";
        }

        // Check if CUIT/CUIL exists for another user (active or inactive, UNIQUE constraint in DB)
        $usuarioExistenteCuit = $this->usuarioModel->obtenerUsuarioPorCuil($cuit_cuil);
        if ($usuarioExistenteCuit && $usuarioExistenteCuit['id'] != $usuario_id) {
            $errores[] = "El CUIT/CUIL ya está registrado en otro usuario.";
        }

        // Check if Email exists for another user
        $detalleExistenteEmail = $this->detalleUsuarioModel->obtenerDetallePorEmail($correo_electronico);
        if ($detalleExistenteEmail && $detalleExistenteEmail['id_usuario'] != $usuario_id) {
            $errores[] = "El correo electrónico ya está registrado en otro usuario.";
        }

        // Obtener correo actual y validar si fue modificado
        $detalleActual = $this->detalleUsuarioModel->obtenerDetallePorIdUsuario($usuario_id);
        $correoActual = $detalleActual['correo_electronico'] ?? '';
        $correoModificado = (strtolower($correo_electronico) !== strtolower($correoActual));

        if ($correoModificado) {
            $verificado = $this->verificacionModel->estaVerificado($correo_electronico) ||
                          (!empty($_SESSION['correo_verificado_' . md5(strtolower($correo_electronico))]));
            if (!$verificado) {
                $errores[] = "Debe verificar el nuevo correo electrónico mediante el código enviado antes de guardar los cambios.";
            }
        }

        // Password change logic (mismo criterio que StaffAdminController y frontends)
        $pwdActual = $_POST['password_actual'] ?? '';
        $pwdNueva = $_POST['nueva_password'] ?? '';
        $pwdRepetir = $_POST['repetir_password'] ?? '';

        if (!empty($pwdActual) || !empty($pwdNueva) || !empty($pwdRepetir)) {
            if (empty($pwdActual)) {
                $errores[] = "Debe ingresar su contraseña actual para cambiarla.";
            } else {
                $usuario = $this->usuarioModel->obtenerUsuarioPorId($usuario_id);
                if (!$usuario || !password_verify($pwdActual, $usuario['contrasena'])) {
                    $errores[] = "La contraseña actual es incorrecta.";
                }
            }

            if (empty($pwdNueva)) {
                $errores[] = "Debe ingresar la nueva contraseña.";
            } elseif (strlen($pwdNueva) < 8 || !preg_match('/[A-Z]/', $pwdNueva) || !preg_match('/[a-z]/', $pwdNueva) || !preg_match('/[0-9]/', $pwdNueva) || !preg_match('/[^a-zA-Z0-9]/', $pwdNueva)) {
                $errores[] = "La nueva contraseña debe tener al menos 8 caracteres, una mayúscula, una minúscula, un número y un carácter especial.";
            }

            if (empty($pwdRepetir)) {
                $errores[] = "Debe repetir la nueva contraseña.";
            } elseif ($pwdNueva !== $pwdRepetir) {
                $errores[] = "Las contraseñas nuevas no coinciden.";
            }
        }

        if (!empty($errores)) {
            echo json_encode(['success' => false, 'errores' => $errores]);
            return;
        }

        try {
            $this->db->beginTransaction();

            $this->usuarioModel->actualizarUsuario($usuario_id, $cuit_cuil, $usuario_id);
            $this->detalleUsuarioModel->actualizarDetalle($usuario_id, $nombre, $apellido, $razon_social, $correo_electronico, $telefono);

            if (!empty($pwdNueva)) {
                $hash = password_hash($pwdNueva, PASSWORD_DEFAULT);
                $this->usuarioModel->actualizarContrasena($usuario_id, $hash);
            }

            $this->db->commit();

            if ($correoModificado) {
                $this->verificacionModel->eliminarCodigosCorreo($correo_electronico);
                unset($_SESSION['correo_verificado_' . md5(strtolower($correo_electronico))]);
            }

            $_SESSION['cuil_cuit'] = $cuit_cuil;
            $_SESSION['nombre_usuario'] = in_array('Empresa', $_SESSION['roles']) ? $razon_social : trim($nombre . ' ' . $apellido);

            echo json_encode(['success' => true, 'message' => 'Perfil actualizado correctamente.']);
        } catch (Exception $e) {
            $this->db->rollBack();
            error_log("Error actualizando perfil: " . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Error al actualizar el perfil.', 'errores' => ['Error en el servidor.']]);
        }
    }

    public function darDeBaja() {
        header('Content-Type: application/json; charset=utf-8');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Método no permitido']);
            return;
        }

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['usuario_id']) || empty(array_intersect($_SESSION['roles'] ?? [], ['Persona', 'Empresa']))) {
            echo json_encode(['success' => false, 'message' => 'No autorizado']);
            return;
        }

        $usuario_id = (int)$_SESSION['usuario_id'];

        try {
            $exito = $this->usuarioModel->darDeBaja($usuario_id, $usuario_id);
            if ($exito) {
                $_SESSION = [];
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
                session_destroy();
                echo json_encode(['success' => true, 'message' => 'Cuenta dada de baja correctamente.']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Error al dar de baja la cuenta.']);
            }
        } catch (Exception $e) {
            error_log("Error dando de baja cuenta: " . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Error al dar de baja la cuenta.', 'errores' => ['Error en el servidor.']]);
        }
    }
}
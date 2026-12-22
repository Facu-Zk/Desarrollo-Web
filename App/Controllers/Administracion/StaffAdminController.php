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
require_once __DIR__ . '/../../Core/MailHelper.php';

class StaffAdminController {
    private $db;
    private $usuarioModel;
    private $detalleUsuarioModel;
    private $rolModel;
    private $usuarioRolModel;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->usuarioModel = new UsuarioModel($this->db);
        $this->detalleUsuarioModel = new DetalleUsuarioModel($this->db);
        $this->rolModel = new RolModel($this->db);
        $this->usuarioRolModel = new UsuarioRolModel($this->db);
    }

    private function verificarAcceso() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['usuario_id']) || empty($_SESSION['roles'])) {
            header('Location: ' . BASE_URL . 'AdminLogin/index');
            exit();
        }

        $roles_permitidos = ['Administrador', 'Vendedor', 'Secretario'];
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

    public function index() {
        $this->verificarAcceso();

        $usuarios = $this->usuarioModel->obtenerUsuarios();
        $errores = isset($_SESSION['errores']) ? $_SESSION['errores'] : [];
        unset($_SESSION['errores']);

        require_once __DIR__ . '/../../Views/Administracion/lista_usuarios.php';
    }

    public function procesar() {
        $this->verificarAcceso();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            $errores = [];
            $isAdmin = in_array('Administrador', $_SESSION['roles'] ?? []);

            // Authorization checks
            if (!$isAdmin) {
                if ($action !== 'editar') {
                    header('Location: ' . BASE_URL . 'StaffAdmin/index');
                    exit();
                }

                $id_post = isset($_POST['id']) ? (int)$_POST['id'] : null;
                if ($id_post !== (int)$_SESSION['usuario_id']) {
                    header('Location: ' . BASE_URL . 'StaffAdmin/index');
                    exit();
                }
            }

            if ($action === 'crear' || $action === 'editar') {
                $id = isset($_POST['id']) && $_POST['id'] !== '' ? (int)$_POST['id'] : null;
                $rol = trim($_POST['rol'] ?? '');
                $cuit_cuil = trim($_POST['cuit_cuil'] ?? '');
                $email = trim($_POST['email'] ?? '');
                $telefono = trim($_POST['telefono'] ?? '');
                $nombre = trim($_POST['nombre'] ?? '');
                $apellido = trim($_POST['apellido'] ?? '');
                $razon_social = trim($_POST['razon_social'] ?? '');

                // Limpiar los campos que no correspondan al tipo de rol seleccionado
                if ($rol === 'Empresa') {
                    $nombre = null;
                    $apellido = null;
                } else {
                    $razon_social = null;
                }

                $sessionUserId = (int)$_SESSION['usuario_id'];
                $isAdmin = in_array('Administrador', $_SESSION['roles'] ?? []);

                if ($action === 'crear') {
                    if (!$isAdmin) {
                        $errores[] = "No tienes permisos para crear usuarios.";
                    } else if ($sessionUserId !== 1 && $rol === 'Administrador') {
                        $errores[] = "No tienes permisos para crear usuarios con el rol de Administrador.";
                    }
                }

                if ($action === 'editar') {
                    if ($id !== null && (int)$id === 1 && $sessionUserId !== 1) {
                        $_SESSION['errores'] = ["No tienes permisos para editar ningún dato del Administrador Principal."];
                        header('Location: ' . BASE_URL . 'StaffAdmin/index');
                        exit();
                    }

                    if (!$isAdmin && $id != $sessionUserId) {
                        $errores[] = "Solo puedes editar tus propios datos.";
                    }

                    // Obtain current user to check current role
                    $usuarioOriginal = $this->usuarioModel->obtenerUsuarioPorId($id);
                    $rolesOriginales = $this->usuarioRolModel->obtenerRolesUsuario($id);
                    $rolOriginal = !empty($rolesOriginales) ? $rolesOriginales[0]['nombre'] : '';

                    if ($isAdmin) {
                        if ($id == 1 && $rol !== 'Administrador') {
                            $errores[] = "No se puede cambiar el rol del Super Administrador.";
                        }
                        if ($id == $sessionUserId && $sessionUserId != 1 && $rol !== $rolOriginal) {
                            $errores[] = "No puedes cambiar tu propio rol.";
                        }
                        if ($sessionUserId != 1 && $rol === 'Administrador' && $rolOriginal !== 'Administrador') {
                            $errores[] = "No tienes permisos para promover usuarios a Administrador.";
                        }
                        if ($sessionUserId != 1 && $rolOriginal === 'Administrador' && $rol !== 'Administrador') {
                            $errores[] = "No tienes permisos para degradar o cambiar el rol de otro Administrador.";
                        }
                    } else {
                        // Vendedor o Secretario
                        if ($rol !== $rolOriginal) {
                            $errores[] = "No tienes permisos para cambiar tu propio rol.";
                        }
                    }
                }

                // Validaciones (mismo criterio que RegistroController y PanelController)
                if (empty($rol)) {
                    $errores[] = "Debe seleccionar un rol.";
                }

                if (empty($cuit_cuil)) {
                    $errores[] = "El CUIT/CUIL es requerido.";
                } elseif (!preg_match('/^[0-9]{11}$/', $cuit_cuil)) {
                    $errores[] = "El CUIT/CUIL debe contener exactamente 11 números, sin espacios ni símbolos.";
                }

                if (empty($email)) {
                    $errores[] = "El correo electrónico es requerido.";
                } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $errores[] = "El formato del correo electrónico no es válido.";
                }

                if (!empty($telefono) && !preg_match('/^[0-9]{1,13}$/', $telefono)) {
                    $errores[] = "El teléfono debe contener solo números, sin espacios ni símbolos (hasta 13 dígitos).";
                }

                if ($rol === 'Empresa') {
                    if (empty($razon_social)) {
                        $errores[] = "La razón social es requerida.";
                    } elseif (!preg_match('/^[a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ\s\.,&-]+$/u', $razon_social)) {
                        $errores[] = "La razón social contiene caracteres inválidos.";
                    }
                } elseif (!empty($rol)) {
                    if (empty($nombre)) {
                        $errores[] = "El nombre es requerido.";
                    } elseif (!preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$/u', $nombre)) {
                        $errores[] = "El nombre solo puede contener letras y espacios.";
                    }

                    if (empty($apellido)) {
                        $errores[] = "El apellido es requerido.";
                    } elseif (!preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$/u', $apellido)) {
                        $errores[] = "El apellido solo puede contener letras y espacios.";
                    }
                }

                if (empty($errores)) {
                    $this->db->beginTransaction();
                    try {
                        // Verificar si existe el CUIL/CUIT en otro usuario
                        $usuarioExistente = $this->usuarioModel->obtenerUsuarioPorCuil($cuit_cuil);
                        $usuarioReactiva = null;

                        if ($usuarioExistente && ($action === 'crear' || $usuarioExistente['id'] != $id)) {
                            if ($action === 'crear' && $usuarioExistente['id_estado'] == 2) {
                                // Verificar que un admin secundario no degrade a un Admin inactivo al reactivarlo por CUIL
                                $rolesInactivo = $this->usuarioRolModel->obtenerRolesUsuario($usuarioExistente['id']);
                                $rolInactivo = !empty($rolesInactivo) ? $rolesInactivo[0]['nombre'] : '';
                                if ($sessionUserId != 1 && $rolInactivo === 'Administrador' && $rol !== 'Administrador') {
                                    throw new Exception("No tienes permisos para cambiar el rol de un Administrador al reactivarlo.");
                                }
                                $usuarioReactiva = $usuarioExistente['id'];
                            } else {
                                throw new Exception("El CUIL/CUIT ya está registrado.");
                            }
                        }

                        // Verificar si existe el email en otro usuario
                        $detalleExistente = $this->detalleUsuarioModel->obtenerDetallePorEmail($email);
                        if ($detalleExistente && ($action === 'crear' || $detalleExistente['id_usuario'] != $id)) {
                            if ($usuarioReactiva && $detalleExistente['id_usuario'] == $usuarioReactiva) {
                                // Es el mismo usuario que estamos reactivando, no es error
                            } else {
                                throw new Exception("El email ya está registrado.");
                            }
                        }

                        $id_rol = $this->rolModel->obtenerRolPorNombre($rol);
                        if (!$id_rol) {
                            if ($rol === 'Persona') $id_rol = 4;
                            else if ($rol === 'Empresa') $id_rol = 5;
                            else throw new Exception("Rol inválido.");
                        }

                        if ($action === 'crear') {
                            if ($usuarioReactiva) {
                                // Reactivar usuario en lugar de crear uno nuevo
                                $this->usuarioModel->reactivar($usuarioReactiva, $_SESSION['usuario_id']);
                                $hash = password_hash('123456', PASSWORD_DEFAULT);
                                $this->usuarioModel->actualizarContrasena($usuarioReactiva, $hash);
                                $this->usuarioModel->actualizarUsuario($usuarioReactiva, $cuit_cuil, $_SESSION['usuario_id']);
                                $this->detalleUsuarioModel->actualizarDetalle($usuarioReactiva, $nombre, $apellido, $razon_social, $email, $telefono);
                                $this->usuarioRolModel->actualizarRol($usuarioReactiva, $id_rol, $_SESSION['usuario_id']);
                            } else {
                                $hash = password_hash('123456', PASSWORD_DEFAULT);
                                $id_nuevo_usuario = $this->usuarioModel->crearUsuario($cuit_cuil, $hash, $_SESSION['usuario_id']);
                                if (!$id_nuevo_usuario) {
                                    throw new Exception("Error al crear el usuario base.");
                                }

                                $this->detalleUsuarioModel->crearDetalle($id_nuevo_usuario, $nombre, $apellido, $razon_social, $email, $telefono);
                                $this->usuarioRolModel->asignarRol($id_nuevo_usuario, $id_rol, $_SESSION['usuario_id']);
                                MailHelper::enviarNotificacionCreacion($email);
                            }
                        } else {
                            // Validar cambio de contraseña sin trim (mismo criterio que PanelController, RegistroController y RecuperacionController)
                            $nueva_password = $_POST['nueva_password'] ?? '';
                            $repetir_password = $_POST['repetir_password'] ?? '';
                            $admin_password = $_POST['admin_password'] ?? '';

                            if (!empty($admin_password) || !empty($nueva_password) || !empty($repetir_password)) {
                                if ($id == 1 && $_SESSION['usuario_id'] != 1) {
                                    throw new Exception("No puedes modificar la contraseña del administrador principal.");
                                }

                                if (empty($admin_password)) {
                                    throw new Exception("Para cambiar la contraseña, debe ingresar su propia contraseña actual.");
                                }

                                if (empty($nueva_password)) {
                                    throw new Exception("Debe ingresar la nueva contraseña.");
                                }

                                if (empty($repetir_password)) {
                                    throw new Exception("Debe repetir la nueva contraseña.");
                                }

                                if ($nueva_password !== $repetir_password) {
                                    throw new Exception("Las contraseñas nuevas no coinciden.");
                                }

                                if (strlen($nueva_password) < 8 || !preg_match('/[A-Z]/', $nueva_password) || !preg_match('/[a-z]/', $nueva_password) || !preg_match('/[0-9]/', $nueva_password) || !preg_match('/[^a-zA-Z0-9]/', $nueva_password)) {
                                    throw new Exception("La nueva contraseña debe tener al menos 8 caracteres, una mayúscula, una minúscula, un número y un carácter especial.");
                                }

                                // Verificar la contraseña del usuario actual
                                $adminUsuario = $this->usuarioModel->obtenerUsuarioPorId($_SESSION['usuario_id']);
                                if (!$adminUsuario || !password_verify($admin_password, $adminUsuario['contrasena'])) {
                                    throw new Exception("Tu contraseña actual es incorrecta.");
                                }

                                // Si todo está bien, actualizar la contraseña del usuario
                                $hash = password_hash($nueva_password, PASSWORD_DEFAULT);
                                $this->usuarioModel->actualizarContrasena($id, $hash);
                            }

                            $this->usuarioModel->actualizarUsuario($id, $cuit_cuil, $_SESSION['usuario_id']);
                            $this->detalleUsuarioModel->actualizarDetalle($id, $nombre, $apellido, $razon_social, $email, $telefono);
                            $this->usuarioRolModel->actualizarRol($id, $id_rol, $_SESSION['usuario_id']);
                        }

                        $this->db->commit();

                        // Si el usuario editado es el mismo que tiene la sesión activa, actualizamos sus variables de sesión
                        if ($action === 'editar' && $id == $_SESSION['usuario_id']) {
                            $_SESSION['cuil_cuit'] = $cuit_cuil;
                            $_SESSION['nombre_usuario'] = ($rol === 'Empresa') ? $razon_social : trim($nombre . ' ' . $apellido);
                        }

                        header('Location: ' . BASE_URL . 'StaffAdmin/index');
                        exit();
                    } catch (Exception $e) {
                        $this->db->rollBack();
                        $errores[] = $e->getMessage();
                    }
                }
            } else if ($action === 'baja') {
                $isAdmin = in_array('Administrador', $_SESSION['roles'] ?? []);
                if (!$isAdmin) {
                    $errores[] = "No tienes permisos para dar de baja usuarios.";
                } else {
                    $id = isset($_POST['id']) ? (int)$_POST['id'] : null;
                    if ($id) {
                        if ($id === 1) {
                            $errores[] = "No se puede dar de baja al primer administrador del sistema.";
                        } else if ($id === $_SESSION['usuario_id']) {
                            $errores[] = "No puedes darte de baja a ti mismo.";
                        } else {
                            $this->usuarioModel->darDeBaja($id, $_SESSION['usuario_id']);
                        }
                    }
                }
                if (empty($errores)) {
                    header('Location: ' . BASE_URL . 'StaffAdmin/index');
                    exit();
                }
            } else if ($action === 'reactivar') {
                $isAdmin = in_array('Administrador', $_SESSION['roles'] ?? []);
                if (!$isAdmin) {
                    $errores[] = "No tienes permisos para reactivar usuarios.";
                } else {
                    $id = isset($_POST['id']) ? (int)$_POST['id'] : null;
                    if ($id) {
                        if ($id === 1 && (int)$_SESSION['usuario_id'] !== 1) {
                            $errores[] = "No tienes permisos para modificar el estado del Administrador Principal.";
                        } else {
                            $this->usuarioModel->reactivar($id, $_SESSION['usuario_id']);
                        }
                    }
                }
                if (empty($errores)) {
                    header('Location: ' . BASE_URL . 'StaffAdmin/index');
                    exit();
                }
            }

            if (!empty($errores)) {
                $_SESSION['errores'] = $errores;
                header('Location: ' . BASE_URL . 'StaffAdmin/index');
                exit();
            }
        }

        header('Location: ' . BASE_URL . 'StaffAdmin/index');
        exit();
    }
}
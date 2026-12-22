<?php

require_once __DIR__ . '/../../Libraries/vendor/autoload.php';

use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__ . '/../../../');
$dotenv->safeLoad();

require_once __DIR__ . '/../../Core/Database.php';
require_once __DIR__ . '/../../Models/ListaModel.php';
require_once __DIR__ . '/../../Models/DetalleListaModel.php';
require_once __DIR__ . '/../../Models/DetalleUsuarioModel.php';
require_once __DIR__ . '/../../Models/UsuarioModel.php';
require_once __DIR__ . '/../../Models/EstadoListaModel.php';

class PedidosAdminController {
    private $db;
    private $listaModel;
    private $detalleListaModel;
    private $detalleUsuarioModel;
    private $usuarioModel;
    private $estadoListaModel;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->listaModel = new ListaModel($this->db);
        $this->detalleListaModel = new DetalleListaModel($this->db);
        $this->detalleUsuarioModel = new DetalleUsuarioModel($this->db);
        $this->usuarioModel = new UsuarioModel($this->db);
        $this->estadoListaModel = new EstadoListaModel($this->db);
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

        $pedidos = $this->listaModel->obtenerTodasLasListas();

        require_once __DIR__ . '/../../Views/Administracion/lista_pedidos.php';
    }

    public function detalle() {
        $this->verificarAcceso();

        if (!isset($_GET['id'])) {
            header('Location: ' . BASE_URL . 'PedidosAdmin/index');
            exit();
        }

        $id_lista = (int)$_GET['id'];
        $lista = $this->listaModel->obtenerListaPorId($id_lista);

        if (!$lista) {
            header('Location: ' . BASE_URL . 'PedidosAdmin/index');
            exit();
        }

        $detalles_lista = $this->detalleListaModel->obtenerDetallesPorListaId($id_lista);
        $detalle_usuario = $this->detalleUsuarioModel->obtenerDetallePorIdUsuario($lista['id_usuario_cliente']);
        $usuario = $this->usuarioModel->obtenerUsuarioPorId($lista['id_usuario_cliente']);
        $estados = $this->estadoListaModel->obtenerEstadosLista();

        $ultimo_modificador = null;
        if (!empty($lista['editado_por'])) {
            $ultimo_modificador = $this->detalleUsuarioModel->obtenerDetallePorIdUsuario($lista['editado_por']);
        }

        require_once __DIR__ . '/../../Views/Administracion/detalle_lista.php';
    }

    public function actualizar_estado() {
        $this->verificarAcceso();

        $is_admin = in_array('Administrador', $_SESSION['roles']);
        $is_vendedor = in_array('Vendedor', $_SESSION['roles']);

        if (!$is_admin && !$is_vendedor) {
            header('Location: ' . BASE_URL . 'PedidosAdmin/index');
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id_lista = isset($_POST['id_lista']) ? (int)$_POST['id_lista'] : 0;
            $id_estado_nuevo = isset($_POST['id_estado_lista']) ? (int)$_POST['id_estado_lista'] : 0;
            $id_usuario_actual = $_SESSION['usuario_id'];

            if ($id_lista > 0 && $id_estado_nuevo > 0) {
                $lista = $this->listaModel->obtenerListaPorId($id_lista);

                if ($lista) {
                    $estados = $this->estadoListaModel->obtenerEstadosLista();
                    $idsEstadosValidos = array_map('intval', array_column($estados, 'id'));

                    if (!in_array($id_estado_nuevo, $idsEstadosValidos, true)) {
                        $_SESSION['mensaje'] = "El estado seleccionado no es válido.";
                        header('Location: ' . BASE_URL . 'PedidosAdmin/detalle?id=' . $id_lista);
                        exit();
                    }

                    $id_estado_actual = (int)$lista['id_estado_lista'];
                    $responsable_actual = !empty($lista['bloqueado_por_id']) ? $lista['bloqueado_por_id'] : $lista['id_vendedor_final'];

                    if (!$is_admin) {
                        // Regla de Vendedor: si está En Proceso (2) o Finalizada (3) por otro vendedor, no puede modificarla
                        if (($id_estado_actual === 2 || $id_estado_actual === 3) && !empty($responsable_actual) && $responsable_actual != $id_usuario_actual) {
                            $_SESSION['mensaje'] = "No puedes modificar una lista si está en proceso o finalizada por otro vendedor.";
                            header('Location: ' . BASE_URL . 'PedidosAdmin/detalle?id=' . $id_lista . '&error=forbidden_state');
                            exit();
                        }
                    }

                    // Si el estado elegido es el mismo que ya tiene, no sobrescribimos el estado anterior ni el autor
                    if ($id_estado_nuevo === $id_estado_actual) {
                        header('Location: ' . BASE_URL . 'PedidosAdmin/detalle?id=' . $id_lista);
                        exit();
                    }

                    // Guarda el nuevo estado en id_estado_lista y el estado previo en id_estado_anterior
                    $this->listaModel->actualizarEstadoLista($id_lista, $id_estado_nuevo, $id_estado_actual);

                    if ($id_estado_nuevo === 2) { // "En Proceso"
                        $this->listaModel->bloquearLista($id_lista, $id_usuario_actual);
                        $this->listaModel->actualizarVendedorFinal($id_lista, $id_usuario_actual);
                    } else if ($id_estado_nuevo === 3) { // "Finalizada"
                        $this->listaModel->desbloquearLista($id_lista);
                        $this->listaModel->actualizarVendedorFinal($id_lista, $id_usuario_actual);
                    } else if (in_array($id_estado_nuevo, [1, 4])) { // "Pendiente" o "Rechazada" (queda libre para cualquier vendedor)
                        $this->listaModel->desbloquearLista($id_lista);
                        $this->listaModel->actualizarVendedorFinal($id_lista, null);
                    }

                    $this->listaModel->actualizarEditadoPor($id_lista, $id_usuario_actual);

                    $idx_nuevo = array_search($id_estado_nuevo, $idsEstadosValidos, true);
                    $nombre_nuevo = ($idx_nuevo !== false) ? $estados[$idx_nuevo]['nombre_estado'] : '';

                    $_SESSION['mensaje_exito'] = "El estado de la lista ha sido actualizado exitosamente de " . $lista['nombre_estado'] . " a " . $nombre_nuevo . ".";
                }
            }

            header('Location: ' . BASE_URL . 'PedidosAdmin/detalle?id=' . $id_lista);
            exit();
        }

        header('Location: ' . BASE_URL . 'PedidosAdmin/index');
        exit();
    }
}
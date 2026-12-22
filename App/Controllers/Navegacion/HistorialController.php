<?php
require_once __DIR__ . "/../../Libraries/vendor/autoload.php";

use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__ . "/../../../");
$dotenv->safeLoad();

require_once __DIR__ . "/../../Core/Database.php";
require_once __DIR__ . "/../../Models/ListaModel.php";
require_once __DIR__ . "/../../Models/DetalleListaModel.php";

class HistorialController {
    private $db;
    private $listaModel;
    private $detalleListaModel;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->listaModel = new ListaModel($this->db);
        $this->detalleListaModel = new DetalleListaModel($this->db);

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION["usuario_id"])) {
            header("Location: " . BASE_URL . "Login/index");
            exit();
        }

        header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
        header("Cache-Control: post-check=0, pre-check=0", false);
        header("Pragma: no-cache");
        header("Expires: 0");
    }

    public function index() {
        $id_usuario = $_SESSION["usuario_id"];
        $listas = $this->listaModel->obtenerHistorialListasUsuario($id_usuario);

        require_once __DIR__ . "/../../Views/Usuarios/Navegacion/historial.php";
    }

    public function detalle() {
        if (!isset($_GET["id"])) {
            header("Location: " . BASE_URL . "Historial/index");
            exit();
        }

        $id_lista = (int)$_GET["id"];
        $id_usuario = $_SESSION["usuario_id"];

        $lista = $this->listaModel->obtenerListaPorId($id_lista);

        if (!$lista || $lista["id_usuario_cliente"] != $id_usuario) {
            header("Location: " . BASE_URL . "Historial/index");
            exit();
        }

        $detalles = $this->detalleListaModel->obtenerDetallesPorListaId($id_lista);

        require_once __DIR__ . "/../../Views/Usuarios/Navegacion/detalle.php";
    }

    public function reabrir() {
        if (!isset($_GET["id"])) {
            header("Location: " . BASE_URL . "Historial/index");
            exit();
        }

        $id_lista = (int)$_GET["id"];
        $id_usuario = $_SESSION["usuario_id"];

        $lista = $this->listaModel->obtenerListaPorId($id_lista);

        // Solo se pueden reabrir listas Pendientes (estado 1) y que pertenezcan al usuario
        if (!$lista || $lista["id_usuario_cliente"] != $id_usuario || $lista["id_estado_lista"] != 1) {
            header("Location: " . BASE_URL . "Historial/index");
            exit();
        }

        $detalles = $this->detalleListaModel->obtenerDetallesPorListaId($id_lista);

        if (!isset($_SESSION["carrito"])) {
            $_SESSION["carrito"] = [];
        }

        $nuevoCarrito = [];
        $omitidos = 0;

        foreach ($detalles as $detalle) {
            if (isset($detalle["id_estado_producto"]) && (int)$detalle["id_estado_producto"] === 1) {
                $id_producto = (int)$detalle["id_producto"];
                $cantidad = min(100, max(1, (int)$detalle["cantidad"]));
                $nuevoCarrito[$id_producto] = $cantidad;
            } else {
                $omitidos++;
            }
        }

        if (empty($nuevoCarrito)) {
            $_SESSION["lista_reabierta_vacia"] = $id_lista;
            header("Location: " . BASE_URL . "Lista/index");
            exit();
        }

        // Cargamos el carrito sin eliminar la lista original de la BD hasta que el usuario confirme el cierre
        $_SESSION["carrito"] = $nuevoCarrito;
        $_SESSION["id_lista_reabierta"] = $id_lista;
        if ($omitidos > 0) {
            $_SESSION["lista_reabierta_omitidos"] = $omitidos;
        } else {
            unset($_SESSION["lista_reabierta_omitidos"]);
        }

        header("Location: " . BASE_URL . "Lista/index");
        exit();
    }
}
?>
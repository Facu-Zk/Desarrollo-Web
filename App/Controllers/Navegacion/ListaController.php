<?php
require_once __DIR__ . "/../../Libraries/vendor/autoload.php";

use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__ . "/../../../");
$dotenv->safeLoad();

require_once __DIR__ . "/../../Core/Database.php";
require_once __DIR__ . "/../../Models/ListaModel.php";
require_once __DIR__ . "/../../Models/DetalleListaModel.php";
require_once __DIR__ . "/../../Models/ProductoModel.php";

class ListaController {
    private $db;
    private $listaModel;
    private $detalleListaModel;
    private $productoModel;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->listaModel = new ListaModel($this->db);
        $this->detalleListaModel = new DetalleListaModel($this->db);
        $this->productoModel = new ProductoModel($this->db);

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

        if (!isset($_SESSION["carrito"])) {
            $_SESSION["carrito"] = [];
        }
    }

    private function obtenerUrlRedireccionSegura(int $id_producto = 0): string {
        $fallback = BASE_URL . ($id_producto > 0 ? 'Catalogo/detalle?id=' . $id_producto : 'Catalogo/index');
        $rawReferer = $_SERVER["HTTP_REFERER"] ?? '';

        if (empty($rawReferer) || strpbrk($rawReferer, "\r\n") !== false) {
            return $fallback;
        }

        $parsed = parse_url($rawReferer);
        if ($parsed === false || empty($parsed['path'])) {
            return $fallback;
        }

        if (isset($parsed['scheme']) && !in_array(strtolower($parsed['scheme']), ['http', 'https'], true)) {
            return $fallback;
        }

        if (isset($parsed['host'])) {
            $httpHost = $_SERVER['HTTP_HOST'] ?? '';
            $serverParsed = parse_url('http://' . $httpHost);
            $expectedHost = strtolower($serverParsed['host'] ?? '');
            $expectedPort = $serverParsed['port'] ?? null;

            if ($expectedHost === '' || strtolower($parsed['host']) !== $expectedHost) {
                return $fallback;
            }
            if (isset($parsed['port']) && $expectedPort !== null && (int)$parsed['port'] !== (int)$expectedPort) {
                return $fallback;
            }
            if (isset($parsed['port']) && $expectedPort === null && !in_array((int)$parsed['port'], [80, 443], true)) {
                return $fallback;
            }
        }

        $path = $parsed['path'];
        if (strpos($path, '//') === 0 || strpos($path, '\\') !== false || strpos($path, BASE_URL) !== 0) {
            return $fallback;
        }

        $query = isset($parsed['query']) && $parsed['query'] !== '' ? '?' . $parsed['query'] : '';
        return $path . $query;
    }

    public function index() {
        $idListaReabierta = null;
        $avisoListaYaTomada = null;

        if (isset($_SESSION["id_lista_reabierta"]) && (int)$_SESSION["id_lista_reabierta"] > 0) {
            $idCandidata = (int)$_SESSION["id_lista_reabierta"];
            $listaExistente = $this->listaModel->obtenerListaPorId($idCandidata);

            if ($listaExistente && (int)$listaExistente["id_usuario_cliente"] === (int)$_SESSION["usuario_id"] && (int)$listaExistente["id_estado_lista"] === 1) {
                $idListaReabierta = $idCandidata;
            } else {
                unset($_SESSION["id_lista_reabierta"]);
                $avisoListaYaTomada = $idCandidata;
            }
        }

        $omitidosReapertura = isset($_SESSION["lista_reabierta_omitidos"]) ? (int)$_SESSION["lista_reabierta_omitidos"] : 0;
        unset($_SESSION["lista_reabierta_omitidos"]);

        $listaReabiertaVacia = isset($_SESSION["lista_reabierta_vacia"]) ? (int)$_SESSION["lista_reabierta_vacia"] : 0;
        unset($_SESSION["lista_reabierta_vacia"]);

        $carrito = $_SESSION["carrito"];
        $productosEnCarrito = [];
        $total = 0;

        foreach ($carrito as $id_producto => $cantidad) {
            $producto = $this->productoModel->obtenerProductoPorId($id_producto);

            if ($producto && (int)$producto["id_estado_producto"] === 1) {
                $precio = $producto["en_oferta"] == 1 ? $producto["precio_oferta"] : $producto["precio"];
                $subtotal = $precio * $cantidad;
                $total += $subtotal;

                $producto["cantidad_carrito"] = $cantidad;
                $producto["subtotal"] = $subtotal;
                $producto["precio_usado"] = $precio;
                $productosEnCarrito[] = $producto;
            } else {
                unset($_SESSION["carrito"][$id_producto]);
            }
        }

        require_once __DIR__ . "/../../Views/Usuarios/Navegacion/lista.php";
    }

    public function cancelarEdicion() {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $_SESSION["carrito"] = [];
            unset($_SESSION["id_lista_reabierta"], $_SESSION["lista_reabierta_omitidos"], $_SESSION["lista_reabierta_vacia"]);
        }

        header("Location: " . BASE_URL . "Historial/index");
        exit();
    }

    public function agregar() {
        $agregadoExitoso = false;
        $limiteAlcanzado = false;
        $topeAlcanzado = false;
        $cantidadAgregadaReal = 0;
        $id_producto = 0;

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $id_producto = isset($_POST["id_producto"]) ? (int)$_POST["id_producto"] : 0;
            $cantidad = isset($_POST["cantidad"]) ? (int)$_POST["cantidad"] : 1;

            if ($id_producto > 0 && $cantidad > 0) {
                $producto = $this->productoModel->obtenerProductoPorId($id_producto);

                if ($producto && (int)$producto["id_estado_producto"] === 1) {
                    $cantidadActual = isset($_SESSION["carrito"][$id_producto]) ? (int)$_SESSION["carrito"][$id_producto] : 0;
                    $nuevaCantidad = min(100, $cantidadActual + $cantidad);
                    $cantidadAgregadaReal = $nuevaCantidad - $cantidadActual;

                    if ($cantidadAgregadaReal > 0) {
                        $_SESSION["carrito"][$id_producto] = $nuevaCantidad;
                        $agregadoExitoso = true;
                        $topeAlcanzado = ($cantidadActual + $cantidad) > 100;
                    } else {
                        $limiteAlcanzado = true;
                    }
                }
            }
        }

        $referer = $this->obtenerUrlRedireccionSegura($id_producto);

        if (strpos($referer, 'Catalogo/detalle') !== false && ($agregadoExitoso || $limiteAlcanzado)) {
            $parts = parse_url($referer);
            $queryParams = [];
            if (!empty($parts['query'])) {
                parse_str($parts['query'], $queryParams);
            }
            unset($queryParams['agregado'], $queryParams['limite'], $queryParams['tope']);

            if ($agregadoExitoso) {
                $queryParams['agregado'] = $cantidadAgregadaReal;
                if ($topeAlcanzado) {
                    $queryParams['tope'] = 1;
                }
            } else {
                $queryParams['limite'] = 1;
            }

            $referer = $parts['path'] . (!empty($queryParams) ? '?' . http_build_query($queryParams) : '');
        }

        header("Location: " . $referer);
        exit();
    }

    public function actualizar() {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $id_producto = isset($_POST["id_producto"]) ? (int)$_POST["id_producto"] : 0;
            $cantidad = isset($_POST["cantidad"]) ? (int)$_POST["cantidad"] : 1;

            if ($id_producto > 0) {
                $producto = $this->productoModel->obtenerProductoPorId($id_producto);
                if (!$producto || (int)$producto["id_estado_producto"] !== 1 || $cantidad <= 0) {
                    unset($_SESSION["carrito"][$id_producto]);
                } else {
                    if ($cantidad > 100) $cantidad = 100;
                    $_SESSION["carrito"][$id_producto] = $cantidad;
                }
            }
        }

        header("Location: " . BASE_URL . "Lista/index");
        exit();
    }

    public function eliminar() {
        if (isset($_GET["id"])) {
            $id_producto = (int)$_GET["id"];
            if (isset($_SESSION["carrito"][$id_producto])) {
                unset($_SESSION["carrito"][$id_producto]);
            }
        }

        header("Location: " . BASE_URL . "Lista/index");
        exit();
    }

    public function cerrarLista() {
        if (empty($_SESSION["carrito"])) {
            header("Location: " . BASE_URL . "Lista/index");
            exit();
        }

        $itemsValidos = [];
        foreach ($_SESSION["carrito"] as $id_producto => $cantidad) {
            $producto = $this->productoModel->obtenerProductoPorId($id_producto);
            if ($producto && (int)$producto["id_estado_producto"] === 1 && $cantidad > 0) {
                $precio_al_momento = $producto["en_oferta"] == 1 ? $producto["precio_oferta"] : $producto["precio"];
                $itemsValidos[] = [
                    'id_producto' => (int)$id_producto,
                    'cantidad' => min(100, (int)$cantidad),
                    'precio_al_momento' => $precio_al_momento
                ];
            } else {
                unset($_SESSION["carrito"][$id_producto]);
            }
        }

        if (empty($itemsValidos)) {
            header("Location: " . BASE_URL . "Lista/index?error=1");
            exit();
        }

        $id_usuario = (int)$_SESSION["usuario_id"];
        $id_estado_pendiente = 1; // 1 = Pendiente

        try {
            $this->db->beginTransaction();

            $id_lista = null;
            if (isset($_SESSION["id_lista_reabierta"]) && (int)$_SESSION["id_lista_reabierta"] > 0) {
                $idReabierta = (int)$_SESSION["id_lista_reabierta"];
                $listaExistente = $this->listaModel->obtenerListaPorIdParaActualizar($idReabierta);

                // Reutilizamos la lista solo si sigue existiendo, es del usuario y continúa Pendiente
                if ($listaExistente && (int)$listaExistente["id_usuario_cliente"] === $id_usuario && (int)$listaExistente["id_estado_lista"] === 1) {
                    $this->detalleListaModel->eliminarDetallesPorListaId($idReabierta);
                    $this->listaModel->actualizarFechaCreacion($idReabierta);
                    $id_lista = $idReabierta;
                }
            }

            if ($id_lista === null) {
                $id_lista = $this->listaModel->crearLista($id_usuario, $id_estado_pendiente);
            }

            if (!$id_lista) {
                throw new Exception("No se pudo crear o actualizar la cabecera de la lista.");
            }

            foreach ($itemsValidos as $item) {
                $ok = $this->detalleListaModel->agregarDetalleLista(
                    $id_lista,
                    $item['id_producto'],
                    $item['cantidad'],
                    $item['precio_al_momento']
                );
                if (!$ok) {
                    throw new Exception("Error al insertar el detalle de la lista.");
                }
            }

            $this->db->commit();

            $_SESSION["carrito"] = [];
            unset($_SESSION["id_lista_reabierta"], $_SESSION["lista_reabierta_omitidos"], $_SESSION["lista_reabierta_vacia"]);

            header("Location: " . BASE_URL . "Historial/index");
            exit();
        } catch (Exception $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            error_log("Error en ListaController::cerrarLista -> " . $e->getMessage());
            header("Location: " . BASE_URL . "Lista/index?error=1");
            exit();
        }
    }
}
?>
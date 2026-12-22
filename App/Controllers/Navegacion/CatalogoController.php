<?php
require_once __DIR__ . '/../../Libraries/vendor/autoload.php';

use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__ . '/../../../');
$dotenv->safeLoad();

require_once __DIR__ . '/../../Core/Database.php';
require_once __DIR__ . '/../../Models/CategoriaModel.php';
require_once __DIR__ . '/../../Models/ProductoModel.php';

class CatalogoController {
    private $db;
    private $categoriaModel;
    private $productoModel;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->categoriaModel = new CategoriaModel($this->db);
        $this->productoModel = new ProductoModel($this->db);
    }

    private function verificarAcceso() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['usuario_id'])) {
            header('Location: ' . BASE_URL . 'Login/index');
            exit();
        }

        // Prevenir el cacheo de la página para que no se pueda acceder con el botón atrás después de desloguearse
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('Cache-Control: post-check=0, pre-check=0', false);
        header('Pragma: no-cache');
        header('Expires: 0');
    }

    public function index() {
        $this->verificarAcceso();

        // Obtener categorías
        $categorias = $this->categoriaModel->obtenerCategorias();

        // Obtener la categoría seleccionada (si la hay)
        $categoriaSeleccionada = isset($_GET['categoria']) ? $_GET['categoria'] : 'ofertas';

        // Obtener productos según la categoría
        if ($categoriaSeleccionada === 'ofertas') {
            $productos = $this->productoModel->obtenerProductosEnOferta();
        } else {
            $productos = $this->productoModel->obtenerProductosPorCategoria($categoriaSeleccionada);
        }

        // Cargar la vista y pasar los datos
        require_once __DIR__ . '/../../Views/Usuarios/Navegacion/productos.php';
    }

    public function detalle() {
        $this->verificarAcceso();

        if (!isset($_GET['id']) || empty($_GET['id'])) {
            header('Location: ' . BASE_URL . 'Catalogo/index');
            exit();
        }

        $id = (int)$_GET['id'];
        $producto = $this->productoModel->obtenerProductoPorId($id);

        // Si el producto no existe o está Dado de Baja (estado 3), redirigimos al catálogo
        if (!$producto || (int)$producto['id_estado_producto'] === 3) {
            header('Location: ' . BASE_URL . 'Catalogo/index');
            exit();
        }

        require_once __DIR__ . '/../../Views/Usuarios/Navegacion/producto.php';
    }
}
?>
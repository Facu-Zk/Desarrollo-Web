<?php

require_once __DIR__ . '/../../Libraries/vendor/autoload.php';

use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__ . '/../../../');
$dotenv->safeLoad();

require_once __DIR__ . '/../../Core/Database.php';
require_once __DIR__ . '/../../Models/ProductoModel.php';
require_once __DIR__ . '/../../Models/CategoriaModel.php';
require_once __DIR__ . '/../../Models/UnidadVentaModel.php';

class ProductosAdminController {
    private $db;
    private $productoModel;
    private $categoriaModel;
    private $unidadVentaModel;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->productoModel = new ProductoModel($this->db);
        $this->categoriaModel = new CategoriaModel($this->db);
        $this->unidadVentaModel = new UnidadVentaModel($this->db);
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

        $productos = $this->productoModel->obtenerTodos();
        $categorias = $this->categoriaModel->obtenerCategorias();
        $unidades_venta = $this->unidadVentaModel->obtenerUnidadesVenta();
        $errores = isset($_SESSION['errores']) ? $_SESSION['errores'] : [];
        unset($_SESSION['errores']);

        require_once __DIR__ . '/../../Views/Administracion/lista_productos.php';
    }

    private function parsearPrecio(string $precioRaw): float {
        $limpio = preg_replace('/[^\d.,]/', '', trim($precioRaw));
        if ($limpio === '' || $limpio === null) {
            return 0.0;
        }

        if (strpos($limpio, ',') !== false) {
            // Formato con coma decimal (ej: 1.500,50 o 1500,50)
            $limpio = str_replace('.', '', $limpio);
            $limpio = str_replace(',', '.', $limpio);
            return (float)$limpio;
        }

        // Sin coma: distinguir separador de miles (1.500 o 1.250.000) de decimal con punto (1500.50 o 1500.5)
        if (preg_match('/^\d{1,3}(\.\d{3})+$/', $limpio)) {
            $limpio = str_replace('.', '', $limpio);
        } elseif (substr_count($limpio, '.') > 1) {
            $limpio = str_replace('.', '', $limpio);
        }

        return (float)$limpio;
    }

    private function eliminarImagenProducto(?string $rutaRelativa): void {
        if (empty($rutaRelativa) || strpos($rutaRelativa, 'Img/Productos/') !== 0) {
            return;
        }

        $baseDir = realpath(__DIR__ . '/../../../Public/Img/Productos');
        $archivoObjetivo = realpath(__DIR__ . '/../../../Public/' . $rutaRelativa);

        if ($baseDir !== false && $archivoObjetivo !== false && strpos($archivoObjetivo, $baseDir . DIRECTORY_SEPARATOR) === 0 && is_file($archivoObjetivo)) {
            @unlink($archivoObjetivo);
        }
    }

    public function procesar() {
        $this->verificarAcceso();

        // Admin and Secretario can perform these actions. Vendedor cannot.
        $puede_editar = in_array('Administrador', $_SESSION['roles']) || in_array('Secretario', $_SESSION['roles']);
        if (!$puede_editar) {
            header('Location: ' . BASE_URL . 'ProductosAdmin/index');
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            $errores = [];

            if ($action === 'crear' || $action === 'editar') {
                $id = isset($_POST['id']) && $_POST['id'] !== '' ? (int)$_POST['id'] : null;
                $codigo_local = trim($_POST['codigo_local'] ?? '');
                $nombre_producto = trim($_POST['nombre_producto'] ?? '');
                $id_categoria = (int)($_POST['id_categoria'] ?? 0);
                $id_unidad_venta = (int)($_POST['id_unidad_venta'] ?? 0);
                $id_estado_producto = (int)($_POST['id_estado_producto'] ?? 1);
                $precio = $this->parsearPrecio((string)($_POST['precio'] ?? '0'));

                $en_oferta = ($action === 'editar' && isset($_POST['en_oferta'])) ? 1 : 0;
                $porcentaje_oferta_raw = ($action === 'editar' && isset($_POST['porcentaje_oferta'])) ? trim((string)$_POST['porcentaje_oferta']) : '';
                $descripcion = trim($_POST['descripcion'] ?? '');
                $detalles_tecnicos = trim($_POST['detalles_tecnicos'] ?? '');
                $proveedor = trim($_POST['proveedor'] ?? '');

                $productoActual = null;
                $imagenAnterior = '';
                if ($action === 'editar') {
                    if (!$id) {
                        $errores[] = "Producto inválido.";
                    } else {
                        $productoActual = $this->productoModel->obtenerProductoPorId($id);
                        if (!$productoActual) {
                            $errores[] = "El producto que intenta editar no existe.";
                        } else {
                            $imagenAnterior = $productoActual['url_imagen_producto'] ?? '';
                        }
                    }
                }

                // Validaciones
                if (empty($codigo_local) || empty($nombre_producto) || empty($id_categoria) || empty($id_unidad_venta) || $precio <= 0) {
                    $errores[] = "Código local, nombre, categoría, unidad de venta y precio mayor a 0 son obligatorios.";
                }

                if ($action === 'crear' && $id_estado_producto === 3) {
                    $errores[] = "No se puede crear un producto directamente en estado Dado de Baja.";
                }

                $precio_oferta = 0;
                if ($en_oferta) {
                    if (
                        $porcentaje_oferta_raw === '' ||
                        filter_var($porcentaje_oferta_raw, FILTER_VALIDATE_INT) === false ||
                        (int)$porcentaje_oferta_raw <= 0 ||
                        (int)$porcentaje_oferta_raw >= 100
                    ) {
                        $errores[] = "El porcentaje de oferta debe ser un número entero mayor a 0 y menor a 100.";
                    } else {
                        $porcentaje_oferta = (int)$porcentaje_oferta_raw;
                        $precio_oferta = round($precio - ($precio * ($porcentaje_oferta / 100)), 2);
                    }
                }

                // Manejo de la imagen con validación de extensión y tipo MIME real
                $url_imagen_producto = ($action === 'editar') ? $imagenAnterior : '';
                $nuevaImagenRelativa = null;

                if (empty($errores) && isset($_FILES['imagen_producto']) && $_FILES['imagen_producto']['error'] === UPLOAD_ERR_OK) {
                    $fileTmpPath = $_FILES['imagen_producto']['tmp_name'];
                    $fileName = $_FILES['imagen_producto']['name'];
                    $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                    $allowedfileExtensions = ['jpg', 'gif', 'png', 'jpeg', 'webp'];
                    $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

                    $finfo = finfo_open(FILEINFO_MIME_TYPE);
                    $mimeType = finfo_file($finfo, $fileTmpPath);
                    finfo_close($finfo);

                    $imageInfo = @getimagesize($fileTmpPath);

                    if (in_array($fileExtension, $allowedfileExtensions) && in_array($mimeType, $allowedMimeTypes) && $imageInfo !== false) {
                        $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
                        $uploadFileDir = __DIR__ . '/../../../Public/Img/Productos/';

                        if (!is_dir($uploadFileDir)) {
                            mkdir($uploadFileDir, 0755, true);
                        }

                        $dest_path = $uploadFileDir . $newFileName;

                        if (move_uploaded_file($fileTmpPath, $dest_path)) {
                            $url_imagen_producto = 'Img/Productos/' . $newFileName;
                            $nuevaImagenRelativa = $url_imagen_producto;
                        } else {
                            $errores[] = "Ocurrió un error al subir la imagen.";
                        }
                    } else {
                        $errores[] = "El archivo seleccionado no es una imagen válida (formatos permitidos: JPG, PNG, GIF, WEBP).";
                    }
                }

                if (empty($errores)) {
                    try {
                        $productoExistente = $this->productoModel->obtenerProductoPorCodigoLocal($codigo_local);
                        $productoReactiva = null;

                        if ($productoExistente && ($action === 'crear' || $productoExistente['id'] != $id)) {
                            if ($action === 'crear' && $productoExistente['id_estado_producto'] == 3) { // 3 = Dado de Baja
                                $productoReactiva = $productoExistente['id'];
                            } else {
                                throw new Exception("El Código Local ya está registrado para otro producto.");
                            }
                        }

                        if ($action === 'crear') {
                            if ($productoReactiva) {
                                $imagenPreviaReactivacion = $productoExistente['url_imagen_producto'] ?? '';
                                $imagenFinal = !empty($url_imagen_producto) ? $url_imagen_producto : $imagenPreviaReactivacion;
                                $descripcionFinal = ($descripcion !== '') ? $descripcion : ($productoExistente['descripcion'] ?? '');
                                $this->productoModel->reactivarYActualizarParcial($productoReactiva, $id_categoria, $id_unidad_venta, $nombre_producto, $descripcionFinal, $detalles_tecnicos, $precio, $id_estado_producto, $imagenFinal, $proveedor, $_SESSION['usuario_id']);

                                if ($nuevaImagenRelativa !== null && !empty($imagenPreviaReactivacion) && $imagenPreviaReactivacion !== $nuevaImagenRelativa) {
                                    $this->eliminarImagenProducto($imagenPreviaReactivacion);
                                }
                            } else {
                                $this->productoModel->crearProducto($id_categoria, $id_unidad_venta, $codigo_local, $nombre_producto, $descripcion, $detalles_tecnicos, $precio, $id_estado_producto, $url_imagen_producto, $proveedor, $_SESSION['usuario_id']);
                            }
                        } else {
                            $actualizado = $this->productoModel->actualizarProducto($id, $id_categoria, $id_unidad_venta, $codigo_local, $nombre_producto, $descripcion, $detalles_tecnicos, $precio, $precio_oferta, $en_oferta, $id_estado_producto, $url_imagen_producto, $proveedor, $_SESSION['usuario_id']);
                            if ($actualizado && $nuevaImagenRelativa !== null && !empty($imagenAnterior) && $imagenAnterior !== $nuevaImagenRelativa) {
                                $this->eliminarImagenProducto($imagenAnterior);
                            }
                        }
                    } catch (Exception $e) {
                        if ($nuevaImagenRelativa !== null) {
                            $this->eliminarImagenProducto($nuevaImagenRelativa);
                        }
                        $errores[] = $e->getMessage();
                    }
                } elseif ($nuevaImagenRelativa !== null) {
                    $this->eliminarImagenProducto($nuevaImagenRelativa);
                }

            } else if ($action === 'baja') {
                $id = isset($_POST['id']) ? (int)$_POST['id'] : null;
                if ($id) {
                    $this->productoModel->darDeBaja($id, $_SESSION['usuario_id']);
                }
                header('Location: ' . BASE_URL . 'ProductosAdmin/index');
                exit();
            } else if ($action === 'reactivar') {
                $id = isset($_POST['id']) ? (int)$_POST['id'] : null;
                if ($id) {
                    $this->productoModel->reactivar($id, $_SESSION['usuario_id']);
                }
                header('Location: ' . BASE_URL . 'ProductosAdmin/index');
                exit();
            }

            if (!empty($errores)) {
                $_SESSION['errores'] = $errores;
            }

            header('Location: ' . BASE_URL . 'ProductosAdmin/index');
            exit();
        }

        header('Location: ' . BASE_URL . 'ProductosAdmin/index');
        exit();
    }
}
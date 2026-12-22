<?php

require_once __DIR__ . '/../../Libraries/vendor/autoload.php';

use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__ . '/../../../');
$dotenv->safeLoad();

require_once __DIR__ . '/../../Core/Database.php';
require_once __DIR__ . '/../../Models/ConfiguracionModel.php';

class ConfigAdminController {
    private $db;
    private $configuracionModel;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->configuracionModel = new ConfiguracionModel($this->db);
    }

    public function toggle_ingreso() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        header('Content-Type: application/json; charset=utf-8');

        if (!isset($_SESSION['usuario_id']) || empty($_SESSION['roles'])) {
            echo json_encode(['success' => false, 'message' => 'No autorizado']);
            exit();
        }

        if (!in_array('Administrador', $_SESSION['roles'])) {
            echo json_encode(['success' => false, 'message' => 'Solo administradores pueden realizar esta acción']);
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $estado_actual = $this->configuracionModel->obtenerValor('ingreso_abierto');
            $nuevo_estado = ($estado_actual === '1') ? '0' : '1';

            if ($this->configuracionModel->actualizarValor('ingreso_abierto', $nuevo_estado)) {
                echo json_encode(['success' => true, 'nuevo_estado' => $nuevo_estado]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Error al actualizar']);
            }
            exit();
        }

        echo json_encode(['success' => false, 'message' => 'Método no permitido']);
        exit();
    }
}
?>

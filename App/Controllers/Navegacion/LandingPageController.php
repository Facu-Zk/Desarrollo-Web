<?php

require_once __DIR__ . '/../../Libraries/vendor/autoload.php';

use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__ . '/../../../');
$dotenv->safeLoad();

require_once __DIR__ . '/../../Core/Database.php';
require_once __DIR__ . '/../../Models/ConfiguracionModel.php';

class LandingPageController {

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
        $configuracionModel = new ConfiguracionModel($db);

        $ingreso_abierto = $configuracionModel->obtenerValor('ingreso_abierto') === '1';

        require_once __DIR__ . '/../../Views/Usuarios/Landing/index.php';
    }

}

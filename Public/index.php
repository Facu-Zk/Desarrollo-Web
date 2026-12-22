<?php

// ==========================================
// 1. CARGAR COMPOSER Y VARIABLES DE ENTORNO (.env)
// ==========================================

$autoloadPath = __DIR__ . '/../App/Libraries/vendor/autoload.php';

if (!file_exists($autoloadPath)) {
    die('Error crítico: No se encontró App/Libraries/vendor/autoload.php. Ejecutá "composer install --working-dir=App/Libraries".');
}

require_once $autoloadPath;

// Carga el archivo .env ubicado en la raíz del proyecto
if (class_exists('Dotenv\Dotenv')) {
    $dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
    $dotenv->safeLoad();
}

// ==========================================
// 2. DEFINIR BASE_URL DINÁMICAMENTE
// ==========================================

// Normaliza barras invertidas de Windows a barras normales
$scriptName = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));

// Quita '/Public' sin importar si está escrito con mayúscula o minúscula
$baseFolder = str_ireplace('/Public', '', $scriptName);
$baseFolder = rtrim($baseFolder, '/');

define('BASE_URL', $baseFolder . '/');

// ==========================================
// 3. INICIAR ENRUTADOR CENTRAL
// ==========================================

require_once __DIR__ . '/../App/Core/router.php';

$router = new Router();
$router->run();
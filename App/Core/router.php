<?php

// ==========================================
// CLASE ROUTER
// ==========================================

class Router
{
    // ==========================================
    // MÉTODO PRINCIPAL
    // ==========================================

    public function run()
    {
        // Obtiene la URL enviada por .htaccess o server.php
        // Si no existe URL, usa LandingPage/index por defecto
        $url = $_GET['url'] ?? 'LandingPage/index';

        // Elimina barras sobrantes
        $url = trim($url, '/');

        // Divide URL usando /
        $partes = explode('/', $url);

        // ==========================================
        // CONTROLADOR Y MÉTODO
        // ==========================================

        $nombreBase = !empty($partes[0]) ? $partes[0] : 'LandingPage';
        $controlador = ucfirst($nombreBase) . 'Controller';
        $archivoBuscado = $controlador . '.php';

        // Obtiene método (si no existe, usa index)
        $metodo = $partes[1] ?? 'index';

        // ==========================================
        // RUTA DEL ARCHIVO CONTROLLER (Compatible con Linux/Windows)
        // ==========================================

        $directorios = ['Administracion', 'Ingreso', 'Navegacion'];
        $archivoControlador = '';
        $baseControllersDir = __DIR__ . '/../Controllers';

        // 1. Buscar en las subcarpetas ignorando diferencias de mayúsculas/minúsculas
        foreach ($directorios as $dir) {
            $dirPath = $baseControllersDir . '/' . $dir;
            if (is_dir($dirPath)) {
                foreach (scandir($dirPath) as $archivo) {
                    if (strcasecmp($archivo, $archivoBuscado) === 0) {
                        $archivoControlador = $dirPath . '/' . $archivo;
                        // Asegura que el nombre de la clase coincida con el archivo real
                        $controlador = pathinfo($archivo, PATHINFO_FILENAME);
                        break 2;
                    }
                }
            }
        }

        // 2. Si no está en subcarpetas, buscar en la raíz de Controllers
        if (empty($archivoControlador) && is_dir($baseControllersDir)) {
            foreach (scandir($baseControllersDir) as $archivo) {
                $rutaCompleta = $baseControllersDir . '/' . $archivo;
                if (is_file($rutaCompleta) && strcasecmp($archivo, $archivoBuscado) === 0) {
                    $archivoControlador = $rutaCompleta;
                    $controlador = pathinfo($archivo, PATHINFO_FILENAME);
                    break;
                }
            }
        }

        // ==========================================
        // VERIFICAR Y EJECUTAR CONTROLLER
        // ==========================================

        if (!empty($archivoControlador) && file_exists($archivoControlador)) {

            require_once $archivoControlador;

            $objetoControlador = new $controlador();

            if (method_exists($objetoControlador, $metodo)) {
                $objetoControlador->$metodo();
            } else {
                http_response_code(404);
                echo "El método $metodo no existe en el controlador $controlador.";
            }
        } else {
            http_response_code(404);
            echo "El controlador $controlador no existe.";
        }
    }
}
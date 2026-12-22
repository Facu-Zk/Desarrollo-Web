# `App/Core/router.php` — Enrutador Central (`Router`)

Este archivo implementa el enrutador del patrón MVC propio del proyecto. Es invocado desde [`Public/index.php`](../../Public/index.php) mediante:

```php
$router = new Router();
$router->run();
```

---

## 1. Clase `Router` y método `run()`

`Router` tiene un único método público: `run()`. Su función es traducir la URL solicitada (`$_GET['url']`) en la clase controladora y el método que deben ejecutarse.

### Paso 1: Lectura y limpieza de la URL
```php
$url = $_GET['url'] ?? 'LandingPage/index';
$url = trim($url, '/');
$partes = explode('/', $url);
```
- Si no llega el parámetro `url` (por ejemplo al entrar a la raíz del sitio), asume `'LandingPage/index'`.
- Quita barras `/` iniciales y finales con `trim($url, '/')`.
- Divide el string por `/` en el arreglo `$partes`.

### Paso 2: Convención de Controlador y Método
```php
$nombreBase = !empty($partes[0]) ? $partes[0] : 'LandingPage';
$controlador = ucfirst($nombreBase) . 'Controller';
$archivoBuscado = $controlador . '.php';

$metodo = $partes[1] ?? 'index';
```
- **Regla del controlador**: toma `$partes[0]`, pone en mayúscula la primera letra (`ucfirst`) y le agrega el sufijo `Controller`.
  - Ejemplo: `login/autenticar` → `$controlador = 'LoginController'`, `$archivoBuscado = 'LoginController.php'`.
  - Ejemplo: `Catalogo` → `$controlador = 'CatalogoController'`, `$metodo = 'index'`.
- **Regla del método**: toma `$partes[1]`, o `'index'` si no fue especificado.
- **Dato importante**: los segmentos posteriores (`$partes[2]`, `$partes[3]`, etc.) **no se pasan como argumentos** al método del controlador. Por eso toda recepción de IDs, filtros o acciones se realiza vía query string (`$_GET`) o formularios (`$_POST`).

### Paso 3: Búsqueda del archivo en subcarpetas (compatible Windows / Linux)
Los controladores no están planos en `App/Controllers/`, sino organizados en tres subcarpetas funcionales:

```php
$directorios = ['Administracion', 'Ingreso', 'Navegacion'];
$archivoControlador = '';
$baseControllersDir = __DIR__ . '/../Controllers';
```

El enrutador busca en dos fases:
1. **En las subcarpetas declaradas (`Administracion`, `Ingreso`, `Navegacion`)**:
   - Recorre cada directorio con `scandir()`.
   - Compara cada archivo contra `$archivoBuscado` usando `strcasecmp($archivo, $archivoBuscado) === 0` (comparación **insensible a mayúsculas/minúsculas**).
   - **¿Por qué hace esto?** En Windows el sistema de archivos ignora mayúsculas, pero en servidores Linux sí importan (`adminLogin` vs `AdminLoginController.php`). Al encontrar coincidencia real en disco, toma el nombre real con `pathinfo($archivo, PATHINFO_FILENAME)` para asegurar que `new $controlador()` coincida exactamente con el nombre del archivo/clase, y sale de ambos bucles con `break 2`.
2. **Respaldo en la raíz de `App/Controllers/`**:
   - Si no encontró el archivo en las 3 subcarpetas, recorre los archivos directos de `App/Controllers/` con la misma lógica `strcasecmp()`.

### Paso 4: Verificación, instanciación y ejecución (o 404)
```php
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
```
- Si existe el archivo, lo incluye, instancia el controlador sin parámetros en el constructor (`new $controlador()`), verifica `method_exists($objetoControlador, $metodo)` y lo ejecuta.
- Si falla el controlador o el método, envía el código HTTP `404` y muestra un mensaje simple.

---

## 2. Tabla de mapeo URL → Controlador real

| URL (después de `BASE_URL`) | Subcarpeta donde reside | Clase y método ejecutado |
|---|---|---|
| `/` o `LandingPage/index` | `Navegacion/` | `LandingPageController::index()` |
| `Login/index`, `Login/autenticar`, `Login/logout` | `Ingreso/` | `LoginController` |
| `Registro/index`, `Registro/procesar` | `Ingreso/` | `RegistroController` |
| `Recuperacion/...` | `Ingreso/` | `RecuperacionController` |
| `AdminLogin/...` | `Ingreso/` | `AdminLoginController` |
| `Catalogo/...` | `Navegacion/` | `CatalogoController` |
| `Lista/...` | `Navegacion/` | `ListaController` |
| `Historial/...` | `Navegacion/` | `HistorialController` |
| `Panel/...` | `Navegacion/` | `PanelController` |
| `StaffAdmin/...` | `Administracion/` | `StaffAdminController` |
| `ProductosAdmin/...` | `Administracion/` | `ProductosAdminController` |
| `PedidosAdmin/...` | `Administracion/` | `PedidosAdminController` |
| `ConfigAdmin/...` | `Administracion/` | `ConfigAdminController` |

---

## 3. Puntos de análisis para examen
- **Ventaja del diseño**: permite organizar los controladores en subcarpetas temáticas (`Administracion`, `Ingreso`, `Navegacion`) manteniendo URLs cortas y limpias (`/Login/index` en lugar de `/Ingreso/Login/index`).
- **Limitaciones / observaciones técnicas**:
  - No distingue método HTTP (`GET` vs `POST`) en el router; esa validación se delega dentro de cada controlador (`$_SERVER['REQUEST_METHOD'] === 'POST'`).
  - `method_exists()` devuelve `true` también para métodos `private` o `protected`; si un método privado coincidiera con `$partes[1]`, PHP lanzaría un error de visibilidad al intentar invocarlo (aunque en los controladores actuales los helpers internos usan nombres descriptivos distintos).
  - La lista `$directorios` está hardcodeada; si se agregara una cuarta carpeta bajo `Controllers/`, habría que añadirla al arreglo.

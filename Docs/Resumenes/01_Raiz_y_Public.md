# Día 1: Raíz del Proyecto y Carpeta `Public/`

Este documento resume la estructura de primer nivel del proyecto **Outlet Virtual** y explica en detalle qué hay en la **raíz** y dentro de **`Public/`**, que es donde comienza el ciclo de vida de cada petición HTTP.

---

## 1. Mapa de la Raíz del Proyecto (`FINAL-DESARROLLO-WEB/`)

Al abrir la carpeta raíz del proyecto encontramos **4 carpetas funcionales** (más `.git/`) y **2 archivos de configuración ocultos**:

```text
FINAL-DESARROLLO-WEB/
├── .env                  # Variables de entorno sensibles (BD y correo SMTP)
├── .htaccess             # Regla Apache raíz: redirige todo hacia Public/
├── App/                  # Código privado de la aplicación (MVC + librerías)
├── Database/             # Scripts SQL de estructura, datos iniciales y DER
├── Docs/                 # Documentación, casos de uso, mockups y resúmenes
└── Public/               # Única carpeta expuesta al navegador (Front Controller + imágenes)
```

### ¿Qué contiene cada carpeta de primer nivel?
- **`Public/`**: Es la puerta de entrada pública de la web. Contiene el archivo de arranque (`index.php`), la configuración de reescritura de URLs para Apache (`.htaccess`), un script de soporte para el servidor embebido de PHP (`server.php`) y los recursos multimedia públicos (`Img/`).
- **`App/`**: Contiene toda la lógica privada del sistema organizada en arquitectura **MVC** (`Controllers/`, `Models/`, `Views/`), el núcleo técnico (`Core/` con `router.php`, `Database.php` y `MailHelper.php`) y las dependencias de Composer (`Libraries/`).
- **`Database/`**: Almacena el esquema SQL completo (`final_desarrollo_web.sql`), el script de creación del usuario administrador inicial (`seed_admin.sql`) y el Diagrama Entidad-Relación (`DER.png`).
- **`Docs/`**: Documentación funcional (`CasosDeUso.md`), diseños de pantallas (`Mockups/`) y esta carpeta de estudio (`Resumenes/`).

---

## 2. Archivos de la Raíz

### A. `.htaccess` (Raíz)
Contenido completo del archivo:
```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteRule ^(.*)$ Public/$1 [L]
</IfModule>
```

#### ¿Qué hace y por qué existe?
En entornos como **XAMPP**, la URL suele apuntar directamente a la carpeta del proyecto (`http://localhost/FINAL-DESARROLLO-WEB/`). Sin este archivo, Apache mostraría el listado de carpetas (`App/`, `Database/`, `.env`, etc.) o exigiría escribir `/Public/` en la URL.

- `<IfModule mod_rewrite.c>`: Verifica que el módulo de reescritura de Apache esté habilitado antes de aplicar las reglas (evita error 500 si no lo está).
- `RewriteEngine On`: Activa el motor de reescritura de URLs.
- `RewriteRule ^(.*)$ Public/$1 [L]`: Captura cualquier ruta pedida (`^(.*)$`) y la reescribe **internamente** (el usuario no ve cambio en la barra de direcciones) agregando `Public/` delante (`Public/$1`). La bandera `[L]` (*Last*) indica que Apache debe detener la evaluación de más reglas en este nivel y pasar la petición ya reescrita a `Public/`.

> **Detalle de seguridad importante:** Como toda petición pasa a buscarse dentro de `Public/`, si alguien intenta entrar a `/.env` o `/App/Core/Database.php`, Apache buscará `Public/.env` o `Public/App/...`, no los encontrará como archivos reales y los enviará al enrutador MVC, devolviendo un **404**.  
> Sin embargo, vale notar dos cosas para una defensa técnica:
> 1. `App/.htaccess` actualmente está vacío (si `AllowOverride` o `mod_rewrite` fallaran, `App/` quedaría expuesto si no se apunta el *DocumentRoot* de Apache directamente a `Public/`).
> 2. En la raíz no hay un archivo `.gitignore` para excluir `.env` o `vendor/` en caso de subir a un repositorio público (conviene siempre verificar que `.env` no se versione).

---

### B. `.env` (Variables de Entorno)
Es un archivo de configuración clave-valor ubicado en la raíz para separar los datos sensibles y específicos del entorno (local vs producción) del código PHP.

Las claves definidas en `.env` son:
- **Base de datos** (leídas en `App/Core/Database.php`):
  - `DB_HOST` (host de MySQL, fallback `'127.0.0.1'`)
  - `DB_PORT` (puerto, fallback `'3306'`)
  - `DB_NAME` (nombre de la BD, fallback `'final_desarrollo_web'`)
  - `DB_USER` (usuario de BD, fallback `'root'`)
  - `DB_PASS` (contraseña de BD, fallback `''`)
- **Envío de correos SMTP** (leídas en `App/Core/MailHelper.php`):
  - `SMTP_HOST` (servidor SMTP, por defecto `'smtp-relay.brevo.com'`)
  - `SMTP_PORT` (puerto STARTTLS, por defecto `587`)
  - `SMTP_USER` (usuario SMTP)
  - `SMTP_PASS` (clave SMTP)
  - `SMTP_FROM` (dirección remitente verificada)

Estas variables se cargan en memoria mediante la librería **`vlucas/phpdotenv`**, quedando disponibles en la superglobal `$_ENV`.

---

## 3. La Carpeta `Public/`

La carpeta `Public/` implementa el patrón **Public Directory + Front Controller**: todo el tráfico web entra por aquí y cualquier petición lógica pasa por un único punto de entrada (`index.php`).

```text
Public/
├── .htaccess             # Enruta peticiones que no sean archivos/carpetas hacia index.php
├── index.php             # Front Controller: autoload, .env, BASE_URL y Router
├── server.php            # Script router alternativo para el servidor embebido de PHP
└── Img/                  # Archivos estáticos accesibles por URL
    ├── Productos/        # Imágenes subidas para los productos del catálogo
    └── Sistema/          # Imágenes fijas de la interfaz (logo.png, landing_bg.jpg)
```

---

### A. `Public/.htaccess`
Contenido completo del archivo:
```apache
<IfModule mod_rewrite.c>
    RewriteEngine On

    # Si la petición es para un archivo o directorio existente, no reescribir
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteCond %{REQUEST_FILENAME} !-d

    # Redirigir todo lo demás a index.php pasando la ruta original en "url"
    RewriteRule ^(.*)$ index.php?url=$1 [QSA,L]
</IfModule>
```

#### Análisis línea por línea:
1. `RewriteCond %{REQUEST_FILENAME} !-f`: Se cumple solo si la ruta solicitada **NO** corresponde a un archivo físico existente en `Public/` (por ejemplo, `Public/Img/Sistema/logo.png`).
2. `RewriteCond %{REQUEST_FILENAME} !-d`: Se cumple solo si la ruta solicitada **NO** corresponde a una carpeta física existente en `Public/`.
3. `RewriteRule ^(.*)$ index.php?url=$1 [QSA,L]`: Si ambas condiciones se cumplen (es una ruta virtual como `Login/index` o `Catalogo/index`), redirige internamente hacia `index.php` pasando la ruta en el query param `url`.
   - **`QSA`** (*Query String Append*): Conserva cualquier parámetro GET que ya trajera la URL original (por ejemplo, si el usuario entra a `Login/index?registro=exito`, PHP recibirá tanto `$_GET['url'] = 'Login/index'` como `$_GET['registro'] = 'exito'`).
   - **`L`** (*Last*): Detiene la evaluación de reglas en ese paso.

---

### B. `Public/index.php` (El Front Controller)
Es el archivo PHP que inicia absolutamente toda la aplicación web. Se divide en **3 bloques claros**:

#### Bloque 1: Carga de Composer y variables de entorno (`.env`)
```php
$autoloadPath = __DIR__ . '/../App/Libraries/vendor/autoload.php';

if (!file_exists($autoloadPath)) {
    die('Error crítico: No se encontró App/Libraries/vendor/autoload.php. Ejecutá "composer install --working-dir=App/Libraries".');
}

require_once $autoloadPath;

if (class_exists('Dotenv\Dotenv')) {
    $dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
    $dotenv->safeLoad();
}
```
- Valida que exista el autoloader de Composer en `App/Libraries/vendor/autoload.php` (si falta, corta la ejecución con un mensaje claro de qué comando ejecutar).
- Usa `Dotenv::createImmutable(__DIR__ . '/..')` apuntando a la raíz del proyecto para localizar `.env`.
- Llama a **`safeLoad()`** en lugar de `load()`: si el archivo `.env` no existiera en algún entorno, no lanza una excepción fatal; en su lugar permite que operen los valores de respaldo (`??`) definidos en `Database.php` y `MailHelper.php`. *(Nota: algunos controladores como `LandingPageController` o `LoginController` vuelven a llamar a `autoload.php` y `$dotenv->load()` al principio de sus archivos de forma redundante).*

#### Bloque 2: Definición dinámica de `BASE_URL`
```php
$scriptName = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));

$baseFolder = str_ireplace('/Public', '', $scriptName);
$baseFolder = rtrim($baseFolder, '/');

define('BASE_URL', $baseFolder . '/');
```
- **¿Por qué se calcula dinámicamente?** Para que el proyecto funcione sin editar configuraciones tanto en una subcarpeta de XAMPP como en la raíz de un servidor:
  - En XAMPP (`http://localhost/FINAL-DESARROLLO-WEB/`): `$_SERVER['SCRIPT_NAME']` es `/FINAL-DESARROLLO-WEB/Public/index.php` → `dirname(...)` es `/FINAL-DESARROLLO-WEB/Public` → al quitar `/Public` queda `BASE_URL = '/FINAL-DESARROLLO-WEB/'`.
  - En servidor embebido o VirtualHost apuntando a `Public/`: `$_SERVER['SCRIPT_NAME']` es `/index.php` → `dirname(...)` es `/` (o `\` en Windows, por eso `str_replace('\\', '/', ...)`) → `rtrim` lo deja vacío `''` → `BASE_URL = '/'`.
- Luego, en todas las vistas y redirecciones (`header('Location: ' . BASE_URL . '...')`), se usa `BASE_URL` para construir rutas absolutas desde la raíz del host sin romper enlaces cuando la URL tiene varios segmentos (como `/Catalogo/detalle`).

#### Bloque 3: Inicio del Enrutador Central
```php
require_once __DIR__ . '/../App/Core/router.php';

$router = new Router();
$router->run();
```
- Carga la clase `Router` desde `App/Core/router.php`, la instancia y llama a `$router->run()`.
- A partir de ese punto, `Router` lee `$_GET['url']` (por defecto `'LandingPage/index'`), busca el controlador en `App/Controllers/{Administracion,Ingreso,Navegacion}/` y ejecuta el método solicitado.

---

### C. `Public/server.php` (Soporte para servidor embebido de PHP)
El servidor integrado de PHP (`php -S`) **no lee archivos `.htaccess`**. Por eso existe `Public/server.php`:
```php
$uri = urldecode(
    parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)
);

if ($uri !== '/' && file_exists(__DIR__ . $uri)) {
    return false;
}

$_GET['url'] = ltrim($uri, '/');
if (empty($_GET['url'])) {
    $_GET['url'] = 'LandingPage/index';
}

require_once __DIR__ . '/index.php';
```
- **Cómo funciona**:
  1. Extrae solo el *path* de la URL (sin query string) y lo decodifica.
  2. Si no es `'/'` y el archivo existe físicamente dentro de `Public/` (por ejemplo `/Img/Sistema/logo.png`), retorna `false`, indicando al servidor integrado de PHP que sirva el archivo estático directamente.
  3. Si no existe como archivo, limpia la `/` inicial y la coloca en `$_GET['url']`. Si queda vacía (petición a `/`), asigna `'LandingPage/index'`.
  4. Finalmente incluye `Public/index.php`, replicando exactamente el comportamiento de `Public/.htaccess`.
- **Uso típico desde la terminal**:
  ```bash
  php -S localhost:8000 -t Public Public/server.php
  ```

---

### D. `Public/Img/` (Recursos Estáticos)
Es la única carpeta de activos servida directamente al navegador:

1. **`Public/Img/Sistema/`**:
   - `logo.png`: logotipo de Outlet Virtual usado en el landing, vistas de login/registro y cabeceras (`header.php`, `header_admin.php`, `footer.php`).
   - `landing_bg.jpg`: imagen de fondo de la pantalla principal (`App/Views/Usuarios/Landing/index.php`).
2. **`Public/Img/Productos/`**:
   - Guarda las fotos de los productos subidas desde el panel de administración (`ProductosAdminController::procesar()`).
   - Al subir una imagen válida (`JPG`, `PNG`, `GIF` o `WEBP`), el controlador genera un nombre único con `md5(time() . $fileName) . '.' . $extension`, mueve el archivo a `Public/Img/Productos/` y guarda en la base de datos la ruta relativa `Img/Productos/<archivo>` para renderizarla luego con `BASE_URL . $url_imagen_producto`.

---

## 4. Traza completa: dos ejemplos paso a paso

### Caso 1: El usuario entra a la URL principal (`http://localhost/FINAL-DESARROLLO-WEB/`)
1. Apache lee `.htaccess` (raíz) y reescribe `/` → `Public/`.
2. Apache lee `Public/.htaccess`. Como la raíz corresponde al directorio `Public/` (`-d`), en Apache el `DirectoryIndex` carga `Public/index.php` (sin `?url=...`).
3. `Public/index.php` carga Composer, carga `.env` con `safeLoad()`, define `BASE_URL = '/FINAL-DESARROLLO-WEB/'` y ejecuta `$router->run()`.
4. `Router::run()` ve que `$_GET['url']` no está definido, toma el valor por defecto `'LandingPage/index'`, carga `App/Controllers/Navegacion/LandingPageController.php` y ejecuta `index()`.

### Caso 2: El navegador pide una imagen (`http://localhost/FINAL-DESARROLLO-WEB/Img/Sistema/logo.png`)
1. Apache lee `.htaccess` (raíz) y reescribe `Img/Sistema/logo.png` → `Public/Img/Sistema/logo.png`.
2. Apache lee `Public/.htaccess`: evalúa `RewriteCond %{REQUEST_FILENAME} !-f`. Como `Public/Img/Sistema/logo.png` **sí existe** en disco, la condición es falsa.
3. No se aplica la redirección a `index.php`; Apache sirve directamente la imagen sin ejecutar PHP ni abrir conexión a la base de datos.

---

## 5. Preguntas típicas de estudio / examen sobre esta parte

1. **¿Qué patrón de entrada utiliza el proyecto?**  
   Usa un **Front Controller** (`Public/index.php`) combinado con reescritura de URLs (`mod_rewrite` en `.htaccess`).
2. **¿Por qué no se pone `index.php` directamente en la raíz del proyecto?**  
   Para aislar la carpeta pública (`Public/`) del código fuente privado (`App/`, `Database/`, `.env`), evitando que el servidor web sirva archivos PHP internos, librerías o credenciales como recursos públicos.
3. **¿Qué hace la bandera `[QSA,L]` en `Public/.htaccess`?**  
   `QSA` (*Query String Append*) preserva parámetros GET adicionales al reescribir hacia `index.php?url=$1` (como `?registro=exito` o `?categoria=1`), y `L` (*Last*) detiene el procesamiento de más reglas en esa etapa.
4. **¿Por qué existe `Public/server.php` si ya hay `.htaccess`?**  
   Porque Apache usa `.htaccess`, pero el servidor integrado de PHP (`php -S`) lo ignora; `server.php` emula esa misma lógica de despacho estático vs enrutamiento a `index.php`.
5. **¿Cómo logra la app funcionar tanto en `localhost/FINAL-DESARROLLO-WEB/` como en `localhost:8000/` sin cambiar código?**  
   Calculando `BASE_URL` dinámicamente en `Public/index.php` a partir de `$_SERVER['SCRIPT_NAME']`, eliminando `/Public` y normalizando las barras de Windows.

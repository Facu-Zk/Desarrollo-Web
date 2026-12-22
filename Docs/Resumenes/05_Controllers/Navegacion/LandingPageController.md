# `App/Controllers/Navegacion/LandingPageController.php`

Es el **controlador por defecto** de la aplicación (ejecutado por `Router` cuando se accede a `/` o `LandingPage/index`).

---

## Dependencias
- Modelo: `ConfiguracionModel`.
- Vista: `App/Views/Usuarios/Landing/index.php`.

---

## Métodos

### `public function index()`
- **Qué hace**: decide si enviar al usuario directo al catálogo o mostrar la pantalla de bienvenida pública.
- **Cómo lo hace**:
  1. Inicia/reanuda sesión PHP (`session_start()`).
  2. Si ya hay un usuario autenticado (`isset($_SESSION['usuario_id'])`), lo redirige inmediatamente a `Catalogo/index`.
  3. Si no está autenticado, obtiene la conexión PDO con `Database::getConnection()` y consulta `ConfiguracionModel::obtenerValor('ingreso_abierto')`.
  4. Define la variable booleana `$ingreso_abierto = ($valor === '1')` y renderiza `App/Views/Usuarios/Landing/index.php`, donde según ese booleano se habilitan o deshabilitan los accesos a `Login/index` y `Registro/index`.

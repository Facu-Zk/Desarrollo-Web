# `App/Controllers/Navegacion/CatalogoController.php`

Controla la navegación del catálogo de productos para usuarios autenticados (clientes y staff que navega la tienda) y la vista de detalle de cada artículo.

---

## Dependencias
- Modelos: `CategoriaModel`, `ProductoModel` (instanciados en `__construct()`).
- Vistas: `App/Views/Usuarios/Navegacion/productos.php` y `producto.php`.

---

## Métodos

### 1. `public function __construct()`
- Abre la conexión PDO e instancia `$this->categoriaModel` y `$this->productoModel`.

### 2. `private function verificarAcceso()`
- **Qué hace**: guardia compartido por `index()` y `detalle()`.
- **Cómo lo hace**: inicia sesión de forma segura (`session_status() === PHP_SESSION_NONE`), verifica `$_SESSION['usuario_id']` (sino redirige a `Login/index`) y envía cabeceras HTTP `Cache-Control: no-store, no-cache...` para evitar que al cerrar sesión y presionar "Atrás" el navegador muestre contenido cacheado.

### 3. `public function index()`
- **Qué hace**: muestra el catálogo filtrado por **Ofertas** o por una **Categoría** específica.
- **Cómo lo hace**:
  1. Ejecuta `verificarAcceso()`.
  2. Obtiene todas las categorías (`CategoriaModel::obtenerCategorias()`).
  3. Lee `$_GET['categoria']` (por defecto `'ofertas'`).
  4. Si `$categoriaSeleccionada === 'ofertas'`, llama a `ProductoModel::obtenerProductosEnOferta()`; de lo contrario llama a `ProductoModel::obtenerProductosPorCategoria($categoriaSeleccionada)`. (Ambos métodos excluyen automáticamente productos con estado `3` = *Dado de Baja*).
  5. Carga la vista `App/Views/Usuarios/Navegacion/productos.php`.

### 4. `public function detalle()`
- **Qué hace**: muestra la ficha detallada de un producto y permite agregarlo a la Lista Actual.
- **Cómo lo hace**:
  1. Ejecuta `verificarAcceso()` (sesión + cabeceras anti-caché).
  2. Verifica que llegue `$_GET['id']` no vacío; si falta, redirige a `Catalogo/index`.
  3. Castea `$id = (int)$_GET['id']` y consulta `ProductoModel::obtenerProductoPorId($id)`.
  4. **Seguridad de catálogo**: si el producto no existe o tiene `id_estado_producto === 3` (*Dado de Baja*), redirige a `Catalogo/index` (un cliente nunca puede ver un producto dado de baja ni forzando el ID en la URL).
  5. Carga la vista `App/Views/Usuarios/Navegacion/producto.php`.

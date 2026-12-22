# `App/Controllers/Administracion/ProductosAdminController.php`

Gestiona el catálogo interno en el panel de Staff: listado completo (incluyendo productos dados de baja), alta, edición, ofertas, baja lógica, reactivación y subida/reemplazo seguro de imágenes.

---

## Dependencias
- Modelos: `ProductoModel`, `CategoriaModel`.
- Vista: `App/Views/Administracion/lista_productos.php`.

---

## Métodos

### 1. `private function verificarAcceso()`
- Inicia sesión de forma segura (`session_status() === PHP_SESSION_NONE`), exige sesión activa con rol `Administrador`, `Vendedor` o `Secretario` mediante `array_intersect()` (redirige a `AdminLogin/index` o `Catalogo/index` si no cumple) y desactiva caché del navegador.

### 2. `public function index()`
- **Qué hace**: carga todos los productos (`ProductoModel::obtenerTodos()`) y categorías (`CategoriaModel::obtenerCategorias()`), recupera errores flash de `$_SESSION['errores']` y renderiza `Views/Administracion/lista_productos.php`. *(Los tres roles de Staff pueden ver y exportar el listado).*

### 3. `private function parsearPrecio(string $precioRaw): float`
- **Qué hace**: normaliza precios ingresados en formatos argentinos o internacionales antes de convertirlos a `float`.
- **Cómo lo hace**: elimina símbolos no numéricos (como `$`), y si detecta coma decimal (`1.500,50`) quita los puntos de miles y reemplaza `,` por `.`; si no hay coma pero detecta patrón de separador de miles con puntos (`1.500` o `1.250.000`), elimina los puntos antes de castear a `(float)`.

### 4. `private function eliminarImagenProducto(?string $rutaRelativa): void`
- **Qué hace**: borra físicamente del disco una imagen anterior cuando es reemplazada o si falla una operación tras subir la nueva, evitando **Path Traversal**.
- **Cómo lo hace**: verifica que `$rutaRelativa` empiece exactamente con `'Img/Productos/'`, resuelve `realpath()` tanto del directorio base `Public/Img/Productos` como del archivo objetivo y confirma que el archivo esté estrictamente dentro del directorio permitido antes de ejecutar `@unlink()`.

### 5. `public function procesar()`
- **Qué hace**: procesa las acciones POST `crear`, `editar`, `baja` y `reactivar`.
- **Cómo lo hace**:
  1. **Control de rol de escritura**: solo `Administrador` y `Secretario` pueden ejecutar `procesar()` (`Vendedor` es redirigido a `ProductosAdmin/index`).
  2. **Acciones `crear` / `editar`**:
     - Sanitiza entradas, parsea `precio` con `parsearPrecio()`.
     - Solo en `editar` procesa `en_oferta` y `porcentaje_oferta` (`> 0` y `< 100`), calculando `$precio_oferta = round($precio - ($precio * ($porcentaje_oferta / 100)), 2)`.
     - En `crear` prohíbe crear un producto directamente con estado `3` (*Dado de Baja*).
     - **Subida segura de imagen** (`$_FILES['imagen_producto']`):
       - Verifica extensión (`jpg`, `gif`, `png`, `jpeg`, `webp`), MIME real del contenido con `finfo_file()` (`FILEINFO_MIME_TYPE`) y dimensiones reales de imagen con `@getimagesize()`.
       - Renombra el archivo con `md5(time() . $fileName) . '.' . $fileExtension` y lo mueve a `Public/Img/Productos/`.
     - **Unicidad de `codigo_local` y reactivación automática**:
       - Busca si ya existe el `codigo_local` (`obtenerProductoPorCodigoLocal`).
       - Si en `crear` el `codigo_local` pertenece a un producto existente con estado `3` (*Dado de Baja*), en lugar de dar error llama a `reactivarYActualizarParcial()` (reseteando ofertas, manteniendo descripción/imagen previa si no se enviaron nuevas y limpiando la imagen vieja en disco si se subió una nueva).
       - Si el `codigo_local` está activo o pertenece a otro producto al editar, lanza excepción, limpia la imagen recién subida si la hubo, y guarda el error en `$_SESSION['errores']`.
  3. **Acción `baja`**: llama a `ProductoModel::darDeBaja($id, $_SESSION['usuario_id'])` (estado `3`).
  4. **Acción `reactivar`**: llama a `ProductoModel::reactivar($id, $_SESSION['usuario_id'])` (estado `1`).
  5. Redirige siempre a `ProductosAdmin/index` (patrón *Post/Redirect/Get*).

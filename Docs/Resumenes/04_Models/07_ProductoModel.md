# `App/Models/ProductoModel.php` — Gestión del Catálogo (`productos`)

Encapsula todas las consultas y mutaciones sobre la tabla `productos`, diferenciando las vistas administrativas (que muestran todos los productos, incluso dados de baja) de las vistas públicas del catálogo (solo estados `1` En Stock y `2` Sin Stock).

- **Propiedad**: `private $conn;`
- **Constructor**: `__construct($db)`

---

## Métodos

### 1. Lectura individual y por clave de negocio
- **`obtenerProductoPorId($id)`**:
  - Hace `LEFT JOIN` con `categorias` (`nombre_categoria`) y `estados_producto` (`nombre_estado`) filtrando `WHERE p.id = :id LIMIT 1`. Devuelve una fila (`fetch`) o `false`.
- **`obtenerProductoPorCodigoLocal($codigo_local)`**:
  - Consulta `SELECT * FROM productos WHERE codigo_local = :codigo_local LIMIT 1`. Se usa en `ProductosAdminController` para validar unicidad de `codigo_local` al crear/editar y para detectar si un código pertenece a un producto `Dado de Baja` (estado `3`) y reactivarlo.

### 2. Lectura para Panel de Administración vs Catálogo de Clientes
- **`obtenerTodos()`**:
  - Usado por Staff (`ProductosAdminController`). Trae todos los productos sin filtrar estado (incluye `Dado de Baja`), con nombre de categoría y estado, ordenados por `p.id DESC`.
- **`obtenerProductosEnOferta()`**:
  - Usado por clientes (`CatalogoController`). Filtra `WHERE p.en_oferta = 1 AND p.id_estado_producto IN (1, 2)` (excluye los dados de baja `3`).
- **`obtenerProductosPorCategoria($id_categoria)`**:
  - Usado por clientes (`CatalogoController`). Filtra `WHERE p.id_categoria = :id_categoria AND p.id_estado_producto IN (1, 2)` (excluye los dados de baja `3`).

### 3. Creación y edición
- **`crearProducto($id_categoria, $codigo_local, $nombre_producto, $descripcion, $detalles_tecnicos, $precio, $id_estado_producto, $url_imagen_producto, $proveedor, $creado_por)`**:
  - Inserta el nuevo producto dejando `precio_oferta` y `en_oferta` con su valor por defecto en BD (`0.00` / `0`) y registrando `creado_por`. Devuelve `$this->conn->lastInsertId()`.
- **`actualizarProducto($id, $id_categoria, $codigo_local, $nombre_producto, $descripcion, $detalles_tecnicos, $precio, $precio_oferta, $en_oferta, $id_estado_producto, $url_imagen_producto, $proveedor, $editado_por)`**:
  - Actualiza todos los campos editables incluyendo `precio_oferta`, `en_oferta` (`PDO::PARAM_INT`), nueva ruta de imagen si cambió, y `editado_por`. Retorna `bool`.

### 4. Baja lógica y reactivación
- **`darDeBaja($id, $dado_de_baja_por)`**:
  - Marca `id_estado_producto = 3` (*Dado de Baja*) y guarda quién realizó la baja en `dado_de_baja_por`.
- **`reactivar($id, $editado_por)`**:
  - Vuelve `id_estado_producto = 1` (*En Stock*), actualiza `editado_por` y limpia `dado_de_baja_por = NULL`.
- **`reactivarYActualizarParcial($id, $id_categoria, $nombre_producto, $descripcion, $detalles_tecnicos, $precio, $id_estado_producto, $url_imagen_producto, $proveedor, $editado_por)`**:
  - Se ejecuta cuando un Secretario o Administrador intenta crear un producto usando un `codigo_local` que ya existía en estado `Dado de Baja` (`3`). En lugar de fallar por clave duplicada, reactiva el registro existente actualizando sus datos, **resetea la oferta** (`precio_oferta = 0, en_oferta = 0`) y limpia `dado_de_baja_por = NULL`.

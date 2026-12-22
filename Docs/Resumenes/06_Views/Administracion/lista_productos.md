# `App/Views/Administracion/lista_productos.php`

Panel de gestión del catálogo completo de productos (incluyendo dados de baja), renderizado por `ProductosAdminController::index()`.

---

## Datos que recibe del controlador
- `$productos` (`array`): lista completa de `ProductoModel::obtenerTodos()`.
- `$categorias` (`array`): categorías para el filtro y el modal.
- `$errores` (`array`): errores flash provenientes de `ProductosAdminController::procesar()`.

## Control de permisos en la UI
- `$puede_editar = in_array('Administrador', $_SESSION['roles']) || in_array('Secretario', $_SESSION['roles'])`.
- Si `!$puede_editar` (`Vendedor`), se ocultan el botón **Nuevo Producto** y la columna de acciones (editar / dar de baja / reactivar), dejando la tabla en modo solo consulta + exportación.

## Tabla, Filtros y DataTables
- **Filtros combinados**:
  - `#filtroCategoria`: busca coincidencia exacta `^valor$` en columna `4`.
  - `#filtroOferta`: en columna `6` busca `'%'` (`en_oferta`) o `^No$` (`sin_oferta`).
  - `#filtroEstado`: busca coincidencia exacta en columna `7` (`En Stock`, `Sin Stock`, `Dado de Baja`).
- **Exportación DataTables**: botones **Excel** (`lista_productos_<timestamp>`) e **Imprimir**, exportando columnas `[0, 1, 3, 4, 5, 6, 7, 8]` (omite columna `2` Imagen y columna `9` Acciones).
- **Acciones por fila**:
  - Botón **Editar** que pasa todos los datos del producto en atributos `data-*` a `abrirModalEditar(this)`.
  - Formulario inline `POST` a `ProductosAdmin/procesar` con `action=baja` (si estado `!= 3`) o `action=reactivar` (si estado `== 3`), ambos con `confirm(...)`.

## Modal `#modalProducto` y JavaScript
Formulario `POST` a `ProductosAdmin/procesar` con `enctype="multipart/form-data"` (para subir `imagen_producto`).

### Funciones JS principales
1. **`abrirModalCrear()`**:
   - Resetea el formulario, fija `action='crear'`, oculta la sección de oferta (`#contenedor_oferta`), oculta/deshabilita la opción `3` (*Dado de Baja*) en estado y selecciona `1` (*En Stock*) por defecto.
2. **`abrirModalEditar(btn)`**:
   - Precarga todos los `data-*` del botón, formatea el precio con separador de miles `.` y coma decimal `,`, habilita el bloque `#contenedor_oferta` y habilita la opción `Dado de Baja`.
   - Si `data-oferta === '1'`, calcula inversamente el porcentaje de descuento `((precio - precioOferta) / precio) * 100` para mostrarlo en `#producto_precio_oferta`.
3. **`togglePrecioOferta()`**: habilita o deshabilita y limpia el input numérico de porcentaje según el switch `#producto_en_oferta`.
4. **Auto-formateo de precio en vivo (`#producto_precio`)**:
   - Intercepta la tecla `.` en `keypress` para insertarla como `,` decimal.
   - En `input`, formatea automáticamente los miles con `.` y limita la parte decimal a 2 dígitos.
5. **Validación en cliente (`#formProducto` `submit`)**:
   - Valida `codigo_local`, `nombre_producto`, `id_categoria`, `id_estado_producto`, precio numérico `> 0` (convirtiendo `1.500,50` → `1500.50`) y, si está en oferta, porcentaje estrictamente entre `0` y `100`.

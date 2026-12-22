# `App/Views/Usuarios/Navegacion/producto.php`

Ficha detallada de un producto individual, renderizada por `CatalogoController::detalle()`.

---

## Datos que recibe del controlador
- `$producto` (`array`): fila del producto con `nombre_categoria` y `nombre_estado` (si por alguna razón faltara `$producto`, redirige a `Catalogo/index`).

## Estructura y funcionamiento
1. **Breadcrumb** (`Catálogo > Nombre del producto`) y **alertas de feedback al agregar** (leídas desde query params agregados por `ListaController::agregar()`):
   - `?limite=1`: advierte que ya se alcanzó el tope de 100 unidades de ese producto en la lista actual.
   - `?agregado=N` (y opcional `&tope=1`): confirma cuántas unidades se agregaron y avisa si se tocó el máximo de 100.
2. **Columna izquierda (Imagen y estado)**:
   - Muestra `¡Oferta Especial!` si `en_oferta == 1 && id_estado_producto == 1`.
   - Muestra badge de estado (`Disponible`, `Sin Stock` o `Dado de Baja`) e imagen principal.
3. **Columna derecha (Información y compra)**:
   - Categoría, título, `codigo_local`, `proveedor`.
   - Bloque de precio adaptable a pantallas pequeñas (`flex-wrap`, tipografía fluida `clamp()`) con unidad dinámica (`simbolo_unidad`: `un`, `m²`, `ml`) en `#precio_original_display`, `#precio_oferta_display` o `#precio_normal_display`.
   - Descripción y Detalles Técnicos (si no están vacíos).
   - **Formulario agregar al carrito** (`POST` a `Lista/agregar` con `id_producto` y `cantidad`):
     - Si el producto no está *En Stock* (`$noComprable = ($producto['id_estado_producto'] != 1)`), deshabilita los controles `+`/`-`, el input numérico y el botón de envío (`Sin Stock` / `No disponible`), bloqueando también el `submit`.
     - Si está disponible, permite seleccionar de `1` a `100` m².

## JavaScript incluido (Vanilla JS)
- **Cálculo dinámico estimado (`updatePrices()`)**: multiplica `precioBase` (y `precioOfertaBase` si está en oferta y en stock) por la cantidad elegida usando formato argentino (`toLocaleString('es-AR')`) y actualiza también la etiqueta de unidad: muestra `/ <unidad>` cuando `cantidad === 1` y `x <cantidad>/<unidad>` (ej. `x 50/un`, `x 100/m²`, `x 10/ml`) cuando `cantidad >= 2`.
- **Botones `-` y `+`** (`#btn-minus`, `#btn-plus`): ajustan la cantidad respetando límites `1..100` y ocultan las flechas nativas de `<input type="number">` vía CSS inyectado.

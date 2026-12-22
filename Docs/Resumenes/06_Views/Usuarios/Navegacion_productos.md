# `App/Views/Usuarios/Navegacion/productos.php`

Vista principal del catálogo para usuarios autenticados, renderizada por `CatalogoController::index()`.

---

## Datos que recibe del controlador
- `$categorias` (`array`): listado de categorías de `CategoriaModel`.
- `$productos` (`array`): productos en oferta o de la categoría seleccionada (excluidos los dados de baja).
- `$categoriaSeleccionada` (`string|int`): `'ofertas'` por defecto o el `id` de categoría recibido por `?categoria=`.

## Estructura y funcionamiento
1. Inicializa defaults defensivos (`$categorias = []`, `$productos = []`, `$categoriaSeleccionada = 'ofertas'`) e incluye `Includes/header.php`.
2. **Hero banner**: título de bienvenida a Outlet Virtual.
3. **Barra de categorías (pills responsivas)**:
   - Pestaña fija **Ofertas** (`?categoria=ofertas`), marcada como `active` cuando `$categoriaSeleccionada === 'ofertas'`.
   - Pestañas dinámicas por cada categoría (`?categoria=<id>`).
4. **Grilla de productos (`row-cols-1 row-cols-md-3 row-cols-lg-4`)**:
   - Si no hay productos, muestra un aviso informativo.
   - Por cada producto renderiza una tarjeta (`.card.transition-hover`):
     - **Badges superpuestos**:
       - Arriba a la derecha: `¡Oferta!` si `en_oferta == 1` y no está *Sin Stock* (`id_estado_producto != 2`).
       - Arriba a la izquierda: `Sin Stock` (rojo) si `id_estado_producto == 2`, o `Disponible` (verde) si está *En Stock*.
     - **Imagen**: `BASE_URL . $producto['url_imagen_producto']` o ícono fallback.
     - **Precio**: si está en oferta y en stock muestra el precio original tachado + precio de oferta en verde por `m²`; de lo contrario muestra el precio normal.
     - **Acción**: botón `Ver Detalles` apuntando a `Catalogo/detalle?id=<id>`.
5. Incluye `Includes/footer.php`.

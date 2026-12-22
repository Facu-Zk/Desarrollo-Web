# `App/Views/Usuarios/Navegacion/lista.php`

Vista de la **Lista Actual** (carrito en sesión), renderizada por `ListaController::index()`.

---

## Datos que recibe del controlador
- `$productosEnCarrito` (`array`): ítems válidos *En Stock* enriquecidos con `cantidad_carrito`, `subtotal` y `precio_usado`.
- `$total` (`float`): suma estimada de los subtotales.
- `$idListaReabierta` (`int|null`): ID de la lista `Pendiente` que está siendo editada.
- `$avisoListaYaTomada` (`int|null`): alerta si una lista reabierta dejó de estar `Pendiente`.
- `$omitidosReapertura` (`int`): cantidad de ítems sin stock omitidos al reabrir.
- `$listaReabiertaVacia` (`int`): ID de la lista reabierta si todos sus productos estaban sin stock.

## Estructura y funcionamiento
1. **Alertas informativas y de edición**:
   - `?error=1`, `$listaReabiertaVacia`, `$avisoListaYaTomada`, `$omitidosReapertura`.
   - Si `$idListaReabierta` está activo, muestra un banner azul con botón **Cancelar edición** (`POST` a `Lista/cancelarEdicion`) que descarta los cambios sin modificar la lista original en BD.
2. **Estado vacío vs Tabla de productos**:
   - Si `$productosEnCarrito` está vacío, muestra invitación con enlace a `Catalogo/index`.
   - Si tiene ítems, muestra tabla con imagen, enlace al detalle (`Catalogo/detalle?id=...`), `codigo_local`, precio unitario vigente (tachado + verde si aplica oferta), input de cantidad con auto-envío (`POST` a `Lista/actualizar` al cambiar valor acotando el rango entre `1` y `100` en `onchange`, mismo criterio que `producto.php`, evitando eliminar productos accidentalmente al ingresar `0` o un valor vacío), subtotal y enlace eliminar (`Lista/eliminar?id=...`).
3. **Panel lateral de Resumen**:
   - Total de unidades (`array_sum(array_column(..., "cantidad_carrito"))`), Total Estimado y botón principal hacia `Lista/cerrarLista` cuya etiqueta cambia dinámicamente a **`Guardar Cambios`** (si es reapertura) o **`Cerrar Lista`** (si es nueva).

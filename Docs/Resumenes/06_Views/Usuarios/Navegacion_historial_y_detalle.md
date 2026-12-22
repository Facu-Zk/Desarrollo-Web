# Vistas de Historial (`historial.php` y `detalle.php`)

Vistas ubicadas en `App/Views/Usuarios/Navegacion/`, renderizadas por `HistorialController`.

---

## 1. `historial.php` (`HistorialController::index()`)
- **Datos recibidos**: `$listas` (listas cerradas del usuario actual ordenadas por fecha descendente).
- **Qué muestra**:
  - Botón superior para ir a `Lista/index` (*Ver Lista Actual*).
  - Si está vacío: mensaje invitando a explorar el catálogo.
  - Si hay listas: tarjetas (`row-cols-1 row-cols-md-2 row-cols-lg-3`) con badge de color por estado:
    - `1` (`Pendiente`): amarillo (`bg-warning text-dark`)
    - `2` (`En Proceso`): celeste (`bg-info`)
    - `3` (`Finalizada`): verde (`bg-success`)
    - `4` (`Rechazada`): rojo (`bg-danger`)
  - Fecha y hora de creación, botón `Ver Detalles` (`Historial/detalle?id=...`) y, **solo cuando `id_estado_lista == 1` (`Pendiente`)**, botón verde de reapertura (`Historial/reabrir?id=...`).

---

## 2. `detalle.php` (`HistorialController::detalle()`)
- **Datos recibidos**: `$lista` (cabecera con `nombre_estado` y `fecha_creacion`) y `$detalles` (renglones de `detalle_listas` unidos a `productos`).
- **Qué muestra**:
  - Botón `Volver al Historial` (`Historial/index`).
  - Tabla con cada producto (enlace a `Catalogo/detalle?id=...`, `codigo_local`), **Precio al Momento** (comparado contra `precio_original` si `precio_al_momento == precio_oferta` y el producto está en oferta), **Cantidad (`m²`)** y **Subtotal**.
  - Pie de tabla con el **Total de la Lista** calculado en PHP.
  - Al final, si `$lista["id_estado_lista"] == 1` (`Pendiente`), muestra el botón grande **`Reabrir Lista`** (`Historial/reabrir?id=...`) aclarando que cargará esos ítems en la Lista Actual.

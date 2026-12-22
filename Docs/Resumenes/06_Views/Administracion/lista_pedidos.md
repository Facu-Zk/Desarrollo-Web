# `App/Views/Administracion/lista_pedidos.php`

Listado general de listas/pedidos de todos los clientes para el Staff, renderizado por `PedidosAdminController::index()`.

---

## Datos que recibe del controlador
- `$pedidos` (`array`): filas devueltas por `ListaModel::obtenerTodasLasListas()` (`id`, `cliente`, `fecha_creacion`, `total_estimado`, `nombre_estado`).

## Estructura y funcionamiento
1. Incluye `Includes/header_admin.php`.
2. **Barra de filtros y controles**:
   - Selector `#filtroEstado` (`Pendiente`, `En Proceso`, `Finalizada`, `Rechazada`).
   - Contenedor `#controls-container` donde DataTables inyecta el buscador y botones de exportación.
3. **Tabla `#tablaPedidos`**:
   - Columnas: `Nº Lista` (`#00001` con `str_pad`), `Cliente`, `Fecha Solicitud`, `Total Est.`, `Estado` (badge de color) y `Acciones` (botón ojo hacia `PedidosAdmin/detalle?id=<id>`).
4. **DataTables (`1.13.7`) + Buttons (`2.4.2`) + JSZip (`3.10.1`)**:
   - Traducción al español (`es-ES.json`).
   - Deshabilita ordenamiento en la columna `Acciones` (`targets: [5]`).
   - Botones de exportación **Excel (`excelHtml5`)** (con timestamp dinámico en el nombre de archivo `lista_pedidos_YYYY-MM-DD_HH-MM-SS`) e **Imprimir (`print`)**, excluyendo la última columna de acciones (`columns: ':not(:last-child)'`).
   - En `initComplete` construye un input de búsqueda personalizado y mueve `.dt-buttons` al `#controls-container`.
   - `#filtroEstado` filtra exactamente sobre la columna `4` usando expresión regular `^valor$`.

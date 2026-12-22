# `App/Views/Administracion/detalle_lista.php`

Vista de detalle completo de un pedido en el panel de Staff, renderizada por `PedidosAdminController::detalle()`.

---

## Datos que recibe del controlador
- `$lista`: cabecera de la lista (`id`, `fecha_creacion`, `id_estado_lista`, `nombre_estado`, `nombre_estado_anterior`, `bloqueado_por_id`, `id_vendedor_final`).
- `$detalles_lista`: ítems de `detalle_listas` unidos a `productos`.
- `$detalle_usuario` y `$usuario`: datos de contacto y `cuil_cuit` del cliente.
- `$estados`: catálogo de `estados_lista`.
- `$ultimo_modificador`: datos de `detalle_usuarios` del último usuario que editó el estado (si existe).

## Lógica de permisos en la UI
Calcula `$disabled` para el formulario de cambio de estado:
- Si el usuario actual **no** es `Administrador` ni `Vendedor` (es decir, es `Secretario`): `$disabled = 'disabled'`.
- Si es `Vendedor` (no `Administrador`), la lista está en estado `2` (`En Proceso`) o `3` (`Finalizada`) y `$responsable_actual != $_SESSION['usuario_id']`: `$disabled = 'disabled'` (bloqueo visual coherente con la validación del servidor en `PedidosAdminController::actualizar_estado()`).

## Estructura y JavaScript
1. **Alertas flash**: muestra `$_SESSION['mensaje']` (error) y `$_SESSION['mensaje_exito']` (éxito) y luego los limpia (`unset`).
2. **Tarjetas superiores**:
   - **Información de la Lista**: formulario `POST` a `PedidosAdmin/actualizar_estado` con selector de estado + auditoría de última modificación (`nombre_estado_anterior` → `nombre_estado`).
   - **Cliente Asignado**: Razón Social o Nombre/Apellido, CUIT/CUIL, Email y Teléfono.
3. **Tabla `#tablaDetalle`**: lista `codigo_local`, `nombre_producto`, `cantidad`, precio unitario congelado (`precio_al_momento`), subtotal y pie con total.
4. **DataTables**: configurado sin paginación ni buscador (`paging: false`, `searching: false`, `info: false`), con botones **Exportar a Excel** (`detalle_lista_<id>_<fecha>`) e **Imprimir**, ocultos al imprimir (`d-print-none`).

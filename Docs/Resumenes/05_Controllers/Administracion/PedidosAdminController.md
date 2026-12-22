# `App/Controllers/Administracion/PedidosAdminController.php`

Gestiona la consulta de todas las listas de pedidos desde el panel de Staff, la visualización de su detalle completo y los cambios de estado con regla de bloqueo por vendedor.

---

## Dependencias
- Modelos: `ListaModel`, `DetalleListaModel`, `DetalleUsuarioModel`, `UsuarioModel`, `EstadoListaModel`.
- Vistas: `App/Views/Administracion/lista_pedidos.php` y `detalle_lista.php`.

---

## Métodos

### 1. `private function verificarAcceso()`
- **Qué hace**: guardia de acceso del módulo.
- **Cómo lo hace**: inicia sesión de forma segura (`session_status() === PHP_SESSION_NONE`); si falta sesión redirige a `AdminLogin/index`; exige al menos un rol en `['Administrador', 'Vendedor', 'Secretario']` mediante `array_intersect()` (si es cliente redirige a `Catalogo/index`) y envía cabeceras HTTP `Cache-Control: no-store...` anti-caché.

### 2. `public function index()`
- **Qué hace**: muestra el listado general de pedidos para todo el Staff.
- **Cómo lo hace**: valida acceso, obtiene todas las listas con cliente y total estimado mediante `ListaModel::obtenerTodasLasListas()` y carga `Views/Administracion/lista_pedidos.php`.

### 3. `public function detalle()`
- **Qué hace**: muestra la ficha completa de un pedido.
- **Cómo lo hace**:
  1. Valida acceso y que exista `$_GET['id']`.
  2. Obtiene cabecera de la lista (`obtenerListaPorId`), los ítems con precios al momento (`obtenerDetallesPorListaId`), datos del cliente (`obtenerDetallePorIdUsuario` y `obtenerUsuarioPorId`) y catálogo de estados (`obtenerEstadosLista`).
  3. Si `lista['editado_por']` no está vacío, consulta también los datos del último usuario que modificó la lista (`$ultimo_modificador`).
  4. Renderiza `Views/Administracion/detalle_lista.php`.

### 4. `public function actualizar_estado()`
- **Qué hace**: cambia el estado de una lista (`Pendiente`, `En Proceso`, `Finalizada`, `Rechazada`), aplicando reglas de permisos y asignación de vendedor.
- **Cómo lo hace**:
  1. Verifica acceso y exige rol `Administrador` o `Vendedor` (`Secretario` solo tiene permiso de lectura sobre pedidos).
  2. En `POST`, lee `id_lista` e `id_estado_lista`, obtiene la lista en BD y valida que el nuevo ID exista en `estados_lista`.
  3. **Regla de bloqueo de Vendedor**:
     - Determina `$responsable_actual = !empty($lista['bloqueado_por_id']) ? $lista['bloqueado_por_id'] : $lista['id_vendedor_final']`.
     - Si el usuario **no es Administrador** (es decir, es `Vendedor`), la lista está actualmente `En Proceso` (`2`) o `Finalizada` (`3`) y tiene un responsable distinto al usuario actual, bloquea el cambio y redirige con `?error=forbidden_state`.
     - Un **Administrador** puede intervenir y cambiar el estado sin restricciones.
  4. Si el nuevo estado es igual al actual, redirige sin sobrescribir `id_estado_anterior` ni `editado_por`.
  5. Guarda el nuevo estado junto con el anterior (`actualizarEstadoLista($id_lista, $id_estado_nuevo, $id_estado_actual)`).
  6. Según el nuevo estado:
     - **`2` (`En Proceso`)**: llama `bloquearLista($id_lista, $id_usuario_actual)` y `actualizarVendedorFinal($id_lista, $id_usuario_actual)`.
     - **`3` (`Finalizada`)**: llama `desbloquearLista($id_lista)` y mantiene/fija `actualizarVendedorFinal($id_lista, $id_usuario_actual)`.
     - **`1` (`Pendiente`) o `4` (`Rechazada`)**: llama `desbloquearLista($id_lista)` y libera al vendedor con `actualizarVendedorFinal($id_lista, null)`.
  7. Registra `actualizarEditadoPor($id_lista, $id_usuario_actual)`, guarda `$_SESSION['mensaje_exito']` y redirige a `PedidosAdmin/detalle?id=...`.

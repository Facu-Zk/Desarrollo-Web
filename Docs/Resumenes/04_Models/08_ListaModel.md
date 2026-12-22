# `App/Models/ListaModel.php` — Gestión de Pedidos / Listas (`listas`)

Administra la cabecera de las listas de pedidos en la tabla `listas`, incluyendo creación, transiciones de estado, bloqueo concurrente para edición, asignación de vendedor y consultas para cliente y administración.

- **Propiedad**: `private $db;`
- **Constructor**: `__construct(PDO $db)`

---

## Métodos

### 1. Creación y eliminación
- **`crearLista($id_usuario_cliente, $id_estado_lista, $id_lista_forzado = null)`**:
  - Inserta una lista con `fecha_creacion = NOW()`.
  - Si `$id_lista_forzado` es `null` (caso normal), deja que MySQL asigne `AUTO_INCREMENT` y devuelve `$this->db->lastInsertId()`.
  - Si `$id_lista_forzado !== null`, fuerza ese `id` explícito en el `INSERT` y lo retorna (útil si se recreara una lista conservando su ID).
- **`eliminarLista($id_lista)`**:
  - Ejecuta `DELETE FROM listas WHERE id = :id_lista` (por `ON DELETE CASCADE` en la BD también elimina sus `detalle_listas`).

### 2. Consultas
- **`obtenerTodasLasListas()`**:
  - Usado por Staff (`PedidosAdminController`). Hace `JOIN` con `estados_lista` y `detalle_usuarios` (calculando el nombre del cliente con `COALESCE(du.razon_social, CONCAT(du.nombre, ' ', du.apellido))`) y una subconsulta para calcular `total_estimado` (`SUM(dl.cantidad * dl.precio_al_momento)`). Ordena por `l.fecha_creacion DESC`.
- **`obtenerHistorialListasUsuario($id_usuario_cliente)`**:
  - Usado por clientes (`HistorialController`). Trae las listas de un cliente concreto con su `nombre_estado`, ordenadas de más reciente a más antigua.
- **`obtenerListaPorId($id_lista)`**:
  - Trae una lista por ID con `JOIN` a `estados_lista` (`nombre_estado`) y `LEFT JOIN` a `estados_lista` nuevamente (`nombre_estado_anterior`).
- **`obtenerListaPorIdParaActualizar(int $id_lista)`**:
  - Ejecuta `SELECT * FROM listas WHERE id = :id_lista FOR UPDATE`.
  - **Importante**: dentro de una transacción InnoDB bloquea la fila a nivel de base de datos para evitar condiciones de carrera (por ejemplo, si un cliente intenta reabrir/editar una lista al mismo instante en que un vendedor la está pasando a `En Proceso`).

### 3. Actualización de estado, auditoría y asignación de vendedor
- **`actualizarEstadoLista($id_lista, $id_estado_lista, $id_estado_anterior = null)`**:
  - Cambia `id_estado_lista` y guarda `id_estado_anterior` (o `NULL`).
- **`actualizarEditadoPor($id_lista, $id_usuario)`**:
  - Registra el último usuario (cliente o staff) que modificó la lista, aceptando `null`.
- **`actualizarVendedorFinal($id_lista, $id_vendedor)`**:
  - Asigna o libera (`null`) el campo `id_vendedor_final` para controlar qué vendedor tomó el pedido en `En Proceso` / `Finalizada`.
- **`actualizarFechaCreacion(int $id_lista)`**:
  - Actualiza `fecha_creacion = NOW()` (usado al guardar cambios de una lista reabierta).

### 4. Bloqueo de edición (`bloqueado_por_id`)
- **`bloquearLista($id_lista, $id_usuario)`**:
  - Marca `bloqueado_por_id = :id_usuario, fecha_bloqueo = NOW()` cuando un cliente reabre una lista `Pendiente` para editarla en su Lista Actual.
- **`desbloquearLista($id_lista)`**:
  - Limpia `bloqueado_por_id = NULL, fecha_bloqueo = NULL` cuando el cliente confirma los cambios o cancela la edición.

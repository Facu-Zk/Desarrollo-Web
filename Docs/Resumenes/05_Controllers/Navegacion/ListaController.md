# `App/Controllers/Navegacion/ListaController.php`

Gestiona la **Lista Actual** (carrito en `$_SESSION['carrito']`) del usuario autenticado: visualizar ítems, agregar productos, actualizar cantidades, eliminar ítems, confirmar/enviar la lista como pedido `Pendiente` y gestionar la edición de listas reabiertas.

---

## Dependencias
- Modelos: `ListaModel`, `DetalleListaModel`, `ProductoModel`.
- Vista principal: `App/Views/Usuarios/Navegacion/lista.php`.

---

## Métodos

### 1. `public function __construct()`
- Inicializa los modelos, inicia sesión de forma segura, valida `$_SESSION['usuario_id']` (redirige a `Login/index` si falta), envía cabeceras HTTP `Cache-Control: no-store...` anti-caché e inicializa `$_SESSION['carrito'] = []` si no existe.

### 2. `private function obtenerUrlRedireccionSegura(int $id_producto = 0): string`
- **Qué hace**: valida `$_SERVER['HTTP_REFERER']` para prevenir vulnerabilidades de **Open Redirect** o **CRLF Injection** al volver a la página desde donde el usuario agregó un producto.
- **Cómo lo hace**:
  - Define un `$fallback` seguro (`Catalogo/detalle?id=...` o `Catalogo/index`).
  - Rechaza referers vacíos o con saltos de línea `\r\n`.
  - Parsea la URL con `parse_url()`, exige esquema `http`/`https`, compara host y puerto contra `$_SERVER['HTTP_HOST']`, verifica que el `path` empiece exactamente con `BASE_URL` y no contenga `//` ni `\`. Si todo es válido, devuelve `$path . $query`; si no, retorna `$fallback`.

### 3. `public function index()`
- **Qué hace**: prepara y renderiza la Lista Actual del usuario.
- **Cómo lo hace**:
  1. Si existe `$_SESSION['id_lista_reabierta']`, revalida en BD que la lista siga perteneciendo al usuario y siga en estado `1` (`Pendiente`). Si un vendedor ya la tomó mientras tanto, limpia `id_lista_reabierta` y activa `$avisoListaYaTomada`.
  2. Recupera y limpia avisos flash de reapertura (`lista_reabierta_omitidos`, `lista_reabierta_vacia`).
  3. Recorre `$_SESSION['carrito']` consultando el estado y precio **actualizado** de cada producto en BD:
     - Solo conserva ítems con `id_estado_producto === 1` (*En Stock*); si alguno dejó de estar en stock, lo remueve del carrito.
     - Calcula el precio unitario vigente (`precio_oferta` si `en_oferta == 1`, si no `precio`), `subtotal` y `$total`.
  4. Renderiza `App/Views/Usuarios/Navegacion/lista.php`.

### 4. `public function cancelarEdicion()`
- **Qué hace**: en `POST`, descarta el modo de edición de una lista reabierta vaciando `$_SESSION['carrito']` y limpiando `id_lista_reabierta` sin tocar la lista original en BD; luego redirige a `Historial/index`.

### 5. `public function agregar()`
- **Qué hace**: agrega unidades de un producto *En Stock* a `$_SESSION['carrito']` respetando el **tope máximo de 100 unidades por producto**.
- **Cómo lo hace**:
  1. En `POST`, toma `id_producto` y `cantidad` (> 0).
  2. Verifica en BD que el producto exista y esté *En Stock* (`id_estado_producto === 1`).
  3. Suma sobre la cantidad actual en sesión usando `min(100, $cantidadActual + $cantidad)`. Calcula `$cantidadAgregadaReal`, `$topeAlcanzado` y `$limiteAlcanzado`.
  4. Usa `obtenerUrlRedireccionSegura()` para volver al origen; si venía de `Catalogo/detalle`, inyecta query params de feedback (`agregado`, `tope`, `limite`) para mostrar alertas en la ficha del producto.

### 6. `public function actualizar()`
- **Qué hace**: en `POST`, actualiza directamente la cantidad de un producto desde la vista `lista.php`. Si la cantidad es `<= 0` o el producto ya no está *En Stock*, lo elimina del carrito; si supera 100, lo limita a `100`. Redirige a `Lista/index`.

### 7. `public function eliminar()`
- **Qué hace**: elimina un producto del carrito (`$_GET['id']`) mediante `unset($_SESSION['carrito'][$id_producto])` y redirige a `Lista/index`.

### 8. `public function cerrarLista()`
- **Qué hace**: confirma el envío de la Lista Actual para persistirla en BD como pedido `Pendiente` (congelando los precios) o actualizar una lista reabierta.
- **Cómo lo hace**:
  1. Verifica que el carrito no esté vacío; revalida cada producto contra BD (solo estado `1` En Stock, tope 100) y captura su `precio_al_momento` (oferta o regular).
  2. Inicia una **transacción PDO** (`$this->db->beginTransaction()`):
     - **Si venía de una reapertura** (`$_SESSION['id_lista_reabierta']`): bloquea la fila con `ListaModel::obtenerListaPorIdParaActualizar()` (`SELECT ... FOR UPDATE`). Si la lista sigue siendo del usuario y sigue en estado `1` (*Pendiente*), elimina sus ítems previos (`DetalleListaModel::eliminarDetallesPorListaId()`), actualiza `fecha_creacion = NOW()` (`actualizarFechaCreacion`) y reutiliza ese mismo `$id_lista`. *(Si entre tanto pasó a otro estado, crea una lista nueva para no perder el pedido).*
     - **Si es lista nueva**: llama a `ListaModel::crearLista($id_usuario, 1)`.
     - Inserta cada ítem validado con `DetalleListaModel::agregarDetalleLista()`.
  3. Confirma con `commit()`, vacía `$_SESSION['carrito']` y variables de reapertura, y redirige a `Historial/index`.
  4. Ante cualquier excepción hace `rollBack()`, registra el error y redirige a `Lista/index?error=1`.

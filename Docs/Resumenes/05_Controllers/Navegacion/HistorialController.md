# `App/Controllers/Navegacion/HistorialController.php`

Permite al usuario autenticado consultar su historial de listas enviadas, ver el detalle congelado de cada una y **reabrir** una lista `Pendiente` para editarla en `ListaController`.

---

## Dependencias
- Modelos: `ListaModel`, `DetalleListaModel`.
- Vistas: `App/Views/Usuarios/Navegacion/historial.php` y `detalle.php`.

---

## Métodos

### 1. `public function __construct()`
- Abre conexión PDO, instancia `ListaModel` y `DetalleListaModel`, inicia sesión de forma segura, exige `$_SESSION['usuario_id']` (si no existe, redirige a `Login/index`) y envía cabeceras HTTP `Cache-Control: no-store...` anti-caché.

### 2. `public function index()`
- **Qué hace**: lista todas las listas cerradas del usuario ordenadas de la más reciente a la más antigua.
- **Cómo lo hace**: llama a `ListaModel::obtenerHistorialListasUsuario($_SESSION['usuario_id'])` y renderiza `App/Views/Usuarios/Navegacion/historial.php`.

### 3. `public function detalle()`
- **Qué hace**: muestra el detalle de una lista específica del historial del usuario.
- **Cómo lo hace**:
  1. Valida `$_GET['id']`; si falta redirige a `Historial/index`.
  2. Obtiene la cabecera con `ListaModel::obtenerListaPorId($id_lista)`.
  3. **Control de propiedad (IDOR)**: verifica `$lista && $lista['id_usuario_cliente'] == $_SESSION['usuario_id']`; si la lista no existe o pertenece a otro cliente, redirige a `Historial/index`.
  4. Consulta `DetalleListaModel::obtenerDetallesPorListaId($id_lista)` y renderiza `App/Views/Usuarios/Navegacion/detalle.php`.

### 4. `public function reabrir()`
- **Qué hace**: carga los productos vigentes de una lista `Pendiente` en `$_SESSION['carrito']` para editarla sin borrar la original hasta confirmar.
- **Cómo lo hace**:
  1. Verifica `$_GET['id']`, obtiene la lista y valida tres condiciones: existe, pertenece al usuario actual (`id_usuario_cliente == $id_usuario`) y su estado sigue siendo `1` (*Pendiente*).
  2. Obtiene sus ítems (`obtenerDetallesPorListaId($id_lista)`).
  3. Filtra solo los productos que actualmente sigan *En Stock* (`id_estado_producto === 1`), acotando cantidad entre `1` y `100`; cuenta los productos no disponibles en `$omitidos`.
  4. Si ningún producto de la lista sigue en stock (`empty($nuevoCarrito)`), guarda `$_SESSION['lista_reabierta_vacia'] = $id_lista` y redirige a `Lista/index` sin pisar la lista original.
  5. Si hay ítems válidos, reemplaza `$_SESSION['carrito'] = $nuevoCarrito`, guarda `$_SESSION['id_lista_reabierta'] = $id_lista` y `$_SESSION['lista_reabierta_omitidos']` (si `$omitidos > 0`), y redirige a `Lista/index`.

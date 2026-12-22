# `App/Models/DetalleListaModel.php` — Ítems de Listas (`detalle_listas`)

Administra los renglones (productos, cantidades y precios congelados) pertenecientes a cada lista en la tabla `detalle_listas`.

- **Propiedad**: `private $db;`
- **Constructor**: `__construct(PDO $db)`

---

## Métodos

### 1. `agregarDetalleLista($id_lista, $id_producto, $cantidad, $precio_al_momento)`
- **Qué hace**: inserta un ítem dentro de una lista guardando la `cantidad` y el `precio_al_momento`.
- **Cómo lo hace**:
  ```sql
  INSERT INTO detalle_listas (id_lista, id_producto, cantidad, precio_al_momento)
  VALUES (:id_lista, :id_producto, :cantidad, :precio_al_momento)
  ```
  Retorna `bool` (`$stmt->execute()`).

### 2. `obtenerDetallesPorListaId($id_lista)`
- **Qué hace**: recupera todos los productos de una lista dada, combinando el snapshot guardado en `detalle_listas` con los datos actuales del producto en `productos`.
- **Cómo lo hace**: ejecuta un `JOIN` con `productos`:
  ```sql
  SELECT dl.*, p.nombre_producto, p.codigo_local, p.url_imagen_producto,
         p.precio as precio_original, p.precio_oferta, p.en_oferta, p.id_estado_producto
  FROM detalle_listas dl
  JOIN productos p ON dl.id_producto = p.id
  WHERE dl.id_lista = :id_lista
  ```
  Traer tanto `dl.precio_al_momento` como `p.precio` / `p.precio_oferta` / `p.id_estado_producto` permite mostrar el precio histórico congelado en el historial/administración y también validar stock/precios actuales si el cliente reabre una lista `Pendiente`.

### 3. `eliminarDetallesPorListaId($id_lista)`
- **Qué hace**: elimina todos los ítems de una lista (se utiliza al guardar una lista reabierta y reemplazada con los nuevos ítems antes de reinsertar el detalle actualizado).
- **Cómo lo hace**: `DELETE FROM detalle_listas WHERE id_lista = :id_lista`. Retorna `bool`.

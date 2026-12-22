# Modelos Lookup: `CategoriaModel`, `EstadoListaModel` y `RolModel`

Estos tres modelos encapsulan consultas de solo lectura sobre tablas catálogo (`categorias`, `estados_lista` y `roles`).

---

## 1. `App/Models/CategoriaModel.php`

- **Propiedad**: `private $conn;`
- **Constructor**: `__construct($db)` (asigna la conexión PDO a `$this->conn`).

### Métodos
- **`obtenerCategorias()`**
  - **Qué hace**: devuelve todas las categorías ordenadas alfabéticamente para llenar menús desplegables de catálogo o formularios de producto.
  - **Cómo lo hace**: ejecuta la consulta preparada:
    ```sql
    SELECT id, nombre_categoria FROM categorias ORDER BY nombre_categoria ASC
    ```
    y retorna `fetchAll(PDO::FETCH_ASSOC)`.

---

## 2. `App/Models/EstadoListaModel.php`

- **Propiedad**: `private $db;`
- **Constructor**: `__construct(PDO $db)`

### Métodos
- **`obtenerEstadosLista()`**
  - **Qué hace**: recupera todos los estados posibles de una lista de pedido (`Pendiente`, `En Proceso`, `Finalizada`, `Rechazada`).
  - **Cómo lo hace**: prepara y ejecuta `SELECT * FROM estados_lista` y devuelve `fetchAll(PDO::FETCH_ASSOC)`.

---

## 3. `App/Models/RolModel.php`

- **Propiedad**: `private $db;`
- **Constructor**: `__construct(PDO $conexionPDO)` — además de asignar `$this->db`, fuerza `$this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION)`.

### Métodos
- **`obtenerRolPorNombre(string $nombre_rol)`**
  - **Qué hace**: traduce el nombre legible de un rol (`'Persona'`, `'Empresa'`, `'Vendedor'`, `'Secretario'`, `'Administrador'`) a su `id` numérico en la tabla `roles`.
  - **Cómo lo hace**:
    1. Prepara `SELECT id FROM roles WHERE nombre_rol = :nombre_rol` con `bindParam(..., PDO::PARAM_STR)`.
    2. Obtiene la fila con `fetch(PDO::FETCH_ASSOC)`.
    3. Devuelve `$resultado['id']` si existe, o `null` si no encuentra coincidencia.
    4. Ante una `PDOException`, registra el error en `error_log(...)` y retorna `null`.

# `App/Models/ConfiguracionModel.php` — Configuración del Sistema

Gestiona pares clave-valor de configuración global en la tabla `configuraciones` (específicamente el flag `ingreso_abierto` que controla si clientes pueden iniciar sesión, registrarse o recuperar contraseña).

- **Propiedad**: `private $db;`
- **Constructor**: `__construct(PDO $db)`

---

## Métodos

### 1. `private function verificarYCreaTabla()`
- **Qué hace**: método interno de **auto-reparación / bootstrap defensivo**. Garantiza que exista la tabla `configuraciones` y que contenga la clave `'ingreso_abierto'`.
- **Cómo lo hace**:
  1. Ejecuta `CREATE TABLE IF NOT EXISTS configuraciones (...)` con `$this->db->exec()`.
  2. Consulta `SELECT COUNT(*) FROM configuraciones WHERE clave = 'ingreso_abierto'`.
  3. Si el conteo es `0`, inserta `('ingreso_abierto', '1')` (habilitado por defecto).

### 2. `public function obtenerValor(string $clave)`
- **Qué hace**: obtiene el `valor` asociado a una `clave` (por ejemplo `'ingreso_abierto'`).
- **Cómo lo hace**:
  1. Ejecuta `SELECT valor FROM configuraciones WHERE clave = :clave` con parámetro vinculado (`PDO::PARAM_STR`).
  2. Devuelve `$resultado['valor']` si existe, o `null`.
  3. **Recuperación ante tabla inexistente**: si captura una `PDOException` cuyo código o mensaje indique tabla no encontrada (`'42S02'` o `'not found'`), llama a `$this->verificarYCreaTabla()` y se **reintenta recursivamente** `return $this->obtenerValor($clave);`. Cualquier otro error SQL se relanza con `throw $e`.

### 3. `public function actualizarValor(string $clave, string $valor)`
- **Qué hace**: actualiza el valor de una configuración existente (usado por `ConfigAdminController` para cambiar `ingreso_abierto` entre `'1'` y `'0'`).
- **Cómo lo hace**:
  1. Ejecuta `UPDATE configuraciones SET valor = :valor WHERE clave = :clave`.
  2. Retorna `bool` (`$stmt->execute()`).
  3. Incluye el mismo `catch (PDOException $e)` con código `'42S02'`: si falta la tabla, la crea con `verificarYCreaTabla()` y reintenta la actualización.

> **Nota para estudio:** Este patrón evita caídas si alguien importa la base de datos desde una versión vieja sin la tabla `configuraciones`, aunque en `final_desarrollo_web.sql` la tabla ya viene creada e inicializada.

# `App/Core/Database.php` — Conexión a Base de Datos (`Database`)

Este archivo centraliza la creación de la conexión **PDO** (*PHP Data Objects*) hacia MySQL / MariaDB.

---

## 1. Estructura de la clase `Database`

### Propiedades
- `private $host;`
- `private $db_name;`
- `private $username;`
- `private $password;`
- `private $charset = "utf8mb4";`
- `public $conn;`

---

## 2. Método `getConnection()`

```php
public function getConnection()
```

### Cómo funciona paso a paso:
1. Reinicia `$this->conn = null;`.
2. Lee la configuración desde `$_ENV` (cargada previamente desde `.env` mediante `vlucas/phpdotenv`), usando operador de fusión de null (`??`) con valores por defecto locales:
   - `$this->host = $_ENV['DB_HOST'] ?? '127.0.0.1';`
   - `$port = $_ENV['DB_PORT'] ?? '3306';`
   - `$this->db_name = $_ENV['DB_NAME'] ?? 'final_desarrollo_web';`
   - `$this->username = $_ENV['DB_USER'] ?? 'root';`
   - `$this->password = $_ENV['DB_PASS'] ?? '';`
3. Construye el **DSN** (*Data Source Name*):
   ```php
   $dsn = "mysql:host={$this->host};port={$port};dbname={$this->db_name};charset={$this->charset}";
   ```
   El `charset=utf8mb4` garantiza soporte completo para tildes, eñes (`ñ`) y caracteres Unicode sin corromper acentos.
4. Configura tres opciones clave de **PDO**:
   - `PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION`: hace que cualquier error SQL lance una `PDOException` en lugar de fallar silenciosamente, permitiendo manejar errores con `try/catch` y transacciones seguras (`beginTransaction()` / `rollBack()`).
   - `PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC`: por defecto cada fila se devuelve como arreglo asociativo (`['columna' => valor]`), evitando duplicar datos por índice numérico.
   - `PDO::ATTR_EMULATE_PREPARES => false`: desactiva la emulación de consultas preparadas en PHP para que **MySQL/MariaDB prepare y compile las sentencias de forma nativa**, reforzando la protección contra **inyección SQL** y preservando los tipos de datos reales.
5. Intenta instanciar `new PDO($dsn, $this->username, $this->password, $options)`.
6. Si ocurre un `PDOException`, lo captura y lanza una `Exception` genérica:
   ```php
   throw new Exception("Error crítico de conexión: " . $exception->getMessage());
   ```
7. Retorna `$this->conn` (el objeto `PDO`).

---

## 3. Cómo la usan los Controladores y Modelos

El proyecto aplica **inyección de dependencias manual por constructor** en los modelos:
- El controlador crea `$database = new Database(); $db = $database->getConnection();`.
- Luego pasa esa instancia `$db` a cada modelo que necesite (`new UsuarioModel($db)`, `new ListaModel($db)`, etc.).
- Esto permite que varios modelos compartan **una misma conexión y una misma transacción PDO** cuando una operación involucra múltiples tablas (por ejemplo, crear usuario + detalle + rol, o guardar una lista y sus ítems en `detalle_listas`).

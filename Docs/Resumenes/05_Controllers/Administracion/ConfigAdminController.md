# `App/Controllers/Administracion/ConfigAdminController.php`

Controla configuraciones globales del sistema desde el panel de administración. Actualmente expone el endpoint JSON para abrir o cerrar el **ingreso público** del sitio web.

---

## Dependencias
- Modelo: `ConfiguracionModel`.

---

## Métodos

### 1. `public function __construct()`
- Abre conexión PDO e instancia `$this->configuracionModel`.

### 2. `public function toggle_ingreso()` *(Endpoint JSON)*
- **Qué hace**: invierte el valor de la clave `'ingreso_abierto'` en la tabla `configuraciones` (`'1'` → `'0'` o `'0'` → `'1'`).
- **Cómo lo hace**:
  1. Inicia sesión si es necesario y fija cabecera `Content-Type: application/json; charset=utf-8`.
  2. Verifica que haya sesión activa (`$_SESSION['usuario_id']` y `$_SESSION['roles']`).
  3. **Autorización estricta**: solo permite continuar si `in_array('Administrador', $_SESSION['roles'])` (ni `Vendedor` ni `Secretario` ni clientes pueden usar este endpoint).
  4. En `POST`, lee el valor actual (`obtenerValor('ingreso_abierto')`), calcula `$nuevo_estado = ($estado_actual === '1') ? '0' : '1'`, actualiza con `actualizarValor()` y retorna `['success' => true, 'nuevo_estado' => $nuevo_estado]`.
  5. Si el método no es `POST`, responde `['success' => false, 'message' => 'Método no permitido']`.

> **Efecto en el sistema:** cuando `ingreso_abierto` queda en `'0'`, `LandingPageController` muestra el aviso *"Ingreso Cerrado Temporalmente"* y bloquea `LoginController`, `RegistroController` y `RecuperacionController`, mientras que `AdminLoginController` permanece operativo para el Staff.

# Vistas Compartidas: `App/Views/Includes/`

Las vistas parciales de `Includes/` proveen la cabecera HTML (`<!DOCTYPE html>`, Bootstrap 5.3.3, Font Awesome 6.5.1), la barra de navegación y el pie de página común.

---

## 1. `App/Views/Includes/header.php` (Portal de Clientes / Outlet)

Utilizada por las vistas autenticadas del área pública (`productos.php`, `producto.php`, `lista.php`, `historial.php`, `detalle.php`, `perfil.php`).

### Qué incluye y cómo funciona:
- **Head**: carga Bootstrap `5.3.3` y Font Awesome `6.5.1` desde CDN; título `'Outlet Virtual'`.
- **Barra de navegación (`navbar-expand-xl navbar-dark bg-primary`)**:
  - Logo (`BASE_URL . 'Img/Sistema/logo.png'`) y marca apuntando a `Catalogo/index`.
  - Saludo personalizado (`Hola, <nombre_usuario>`) leyendo `$_SESSION['nombre_usuario']` escapado con `htmlspecialchars()`.
  - **Visibilidad condicional según roles en `$_SESSION['roles']`**:
    - `$es_cliente`: tiene `'Persona'` o `'Empresa'`.
    - `$es_staff`: tiene `'Administrador'`, `'Vendedor'` o `'Secretario'`.
  - **Enlaces visibles**:
    - Siempre: `Productos` (`Catalogo/index`), `Lista Actual` (`Lista/index`), `Historial` (`Historial/index`), `Cerrar sesión` (`Login/logout`).
    - Solo si `$es_cliente`: `Perfil` (`Panel/perfil`). *(Así un miembro del Staff que entra a navegar el outlet no ve el perfil de cliente).*
    - Solo si `$es_staff`: botón amarillo `Panel Staff` (`StaffAdmin/index`) para volver al panel administrativo.

---

## 2. `App/Views/Includes/header_admin.php` (Panel de Staff)

Utilizada por las vistas internas de administración (`lista_usuarios.php`, `lista_productos.php`, `lista_pedidos.php`, `detalle_lista.php`).

### Qué incluye y cómo funciona:
- **Head**: además de Bootstrap `5.3.3` y Font Awesome `6.5.1`, carga el CSS de **DataTables para Bootstrap 5** (`1.13.7`).
- **Barra de navegación (`navbar-expand-xxl navbar-dark bg-primary`)**:
  - Marca `Panel de Staff` apuntando a `StaffAdmin/index` y saludo con `$_SESSION['nombre_usuario']`.
  - Muestra el badge de rol actual (`implode(', ', $_SESSION['roles'])`).
  - Enlaces comunes para todo el Staff: `Usuarios` (`StaffAdmin/index`), `Productos` (`ProductosAdmin/index`), `Pedidos` (`PedidosAdmin/index`) y botón amarillo `Ir al Outlet` (`Catalogo/index`).
  - Botón rojo `Salir del Panel` (`AdminLogin/logout`).
- **Control del ingreso público (exclusivo de `Administrador`)**:
  - Incluye `ConfiguracionModel.php` directamente, reutiliza `$db_connection_header` o crea una nueva conexión `(new Database())->getConnection()` y lee `obtenerValor('ingreso_abierto')`.
  - Si `$is_admin` es verdadero, renderiza el botón `#btnControlIngreso` (`Ingreso Abierto` en verde `btn-success` o `Ingreso Cerrado` en gris `btn-secondary`).
  - **JavaScript (`fetch` POST)**: al hacer clic, dispara una petición `POST` a `BASE_URL . 'ConfigAdmin/toggle_ingreso'`. Si `data.success` es `true`, actualiza dinámicamente la clase del botón (`btn-success` ↔ `btn-secondary`), el ícono (`fa-door-open` ↔ `fa-door-closed`) y el texto sin recargar la página.

---

## 3. `App/Views/Includes/footer.php`

Utilizada en las vistas de clientes de `Usuarios/Navegacion/`. *(Las vistas de administración no incluyen `footer.php`, sino sus propios scripts al final).*

### Qué incluye:
- Pie de página `bg-primary text-white` de 3 columnas:
  1. Marca **Outlet Virtual** + logo (`BASE_URL . 'Img/Sistema/logo.png'`).
  2. Enlaces a redes sociales (Facebook, Instagram, WhatsApp, `mailto:info@outletvirtual.com.ar`).
  3. Datos de contacto (teléfono, correo, dirección) y barra inferior de copyright (`© 2026 Outlet Virtual` / `innovative bytes`).
- Carga al final el bundle JS de **Bootstrap `5.3.3`** (`bootstrap.bundle.min.js`) y cierra `</body></html>`.

---

## 4. `App/Views/Includes/modal_verificacion_correo.php` (Componente Reutilizable de Validación)

Componente visual y script que se incluye en las vistas que requieren validar la posesión de un correo electrónico en tiempo real (`registro.php` y `perfil.php`).

### Componentes y Funcionalidades:
- **Modal Bootstrap `#modalVerificacionCorreo`**:
  - Encabezado con ícono de seguridad y botón de cierre.
  - Indicador visual del correo destino al que se envió el código.
  - Temporizador regresivo en vivo (15 minutos / 900 s) con formato `MM:SS`.
  - 6 casillas numéricas independientes (`.code-input-modal`, `inputmode="numeric"`) con auto-avance al siguiente input al tipear, salto atrás al presionar `Backspace`, e intercepción de pegado (`paste`) restringida a `/^[0-9]{6}$/`.
  - Botón "Verificar Código" (`#btn-confirmar-codigo-modal`, que valida `/^[0-9]{6}$/` en cliente antes de consultar al servidor) y botón "Reenviar Código" (`#btn-reenviar-codigo-modal`).
  - Alerta dinámica de error (`#alerta-modal-verif`) para intentos fallidos e indicación de intentos restantes.
- **API JavaScript Global `window.VerificadorCorreo`**:
  - `init({ contexto, onVerificado })`: inicializa la instancia de Bootstrap Modal, los listeners de las 6 casillas y el callback de confirmación.
  - `solicitarCodigo(correo, onEnviado, onError)`: solicita la generación del código vía AJAX a `VerificacionCorreo/enviarCodigo`, arranca el temporizador de 15 minutos y abre el modal.
  - `verificarCodigo(onExito, onError)`: valida `/^[0-9]{6}$/` y envía el código vía AJAX a `VerificacionCorreo/verificarCodigo`; en caso de éxito ejecuta `onVerificado`.
  - `reabrirModal()`: vuelve a abrir el modal con el temporizador y correo activos si el usuario cerró el modal por error.
  - `cancelarCodigo()`: detiene el temporizador (`clearInterval`), limpia las casillas y resetea el estado y banners asociados cuando el correo cambia o vuelve al original.

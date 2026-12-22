# `App/Views/Usuarios/Landing/index.php`

Pantalla inicial pública del sitio, renderizada por `LandingPageController::index()`.

---

## Datos que recibe del controlador
- `$ingreso_abierto` (`bool`): indica si el flag global `ingreso_abierto` en BD vale `'1'`.

## Estructura visual y comportamiento
1. Contenedor a pantalla completa (`vh-100`) con clase `.landing-bg`, que aplica un degradado oscuro superpuesto a la imagen `BASE_URL . 'Img/Sistema/landing_bg.jpg'`.
2. Tarjeta centrada (`max-width: 600px`) con:
   - Logo (`BASE_URL . 'Img/Sistema/logo.png'`).
   - Título de bienvenida y descripción comercial de **Outlet Virtual — Revestimientos**.
3. **Bloque condicional según `$ingreso_abierto`**:
   - **Si `!$ingreso_abierto`**: muestra una alerta roja (`Ingreso Cerrado Temporalmente`) y renderiza dos botones `<button disabled>` inertes para **Iniciar Sesión** y **Registrarse**.
   - **Si `$ingreso_abierto` es `true`**: muestra dos enlaces activos hacia `Login/index` (*Iniciar Sesión*) y `Registro/index` (*Registrarse*).

# `App/Views/Usuarios/Ingreso/registro.php`

Formulario público de alta y autoreactivación de clientes (`Persona` o `Empresa`), renderizado por `RegistroController`.

---

## Persistencia de valores ante recarga
Al inicio de la vista lee `$_POST` (`tipo_usuario`, `correo`, `cuit_cuil`, `telefono`, `nombre`, `apellido`, `razon_social`) escapados con `htmlspecialchars()` para conservar los datos ingresados si PHP devuelve errores (excepto contraseñas, que nunca se repueblan).

> **Nota de detalle:** En el bloque `#error-list`, los mensajes PHP se imprimen sin `htmlspecialchars()` (`echo $err;`) a propósito porque `RegistroController` puede incluir enlaces HTML (`<a href="...Recuperacion/index">recuperar la contraseña</a>`).

---

## Comportamiento dinámico y JavaScript

### 1. Selector `Persona` vs `Empresa` (`cambiarTipoUsuario()`)
- Un `<select id="tipo_usuario">` (`persona` / `empresa`) actualiza el campo oculto `#tipo_usuario_enviado` (`name="tipo_usuario"`).
- Si es **`empresa`**:
  - Oculta y limpia `nombre` y `apellido`.
  - Muestra `#campo_razon_social`.
  - Cambia la etiqueta de identificación a `CUIT:`.
- Si es **`persona`**:
  - Muestra `nombre` y `apellido`, oculta y limpia `razon_social`.
  - Cambia la etiqueta a `CUIL:`.
- Se ejecuta tanto al cambiar el `<select>` como al cargar la página para mantener coherencia tras un POST fallido.

### 2. Validación en cliente e Intercepción de Verificación de Correo
Antes de enviar el formulario a `Registro/registrar`:
1. Valida los campos en cliente:
   - `correo`: no vacío y regex de formato email.
   - `cuit_cuil`: solo números y longitud exacta `11`.
   - Condicional: `razon_social` (si `empresa`) o `nombre` + `apellido` (si `persona`, solo letras Unicode y espacios).
   - `telefono`: opcional; si se completa, solo dígitos hasta 13 caracteres (`/^[0-9]{1,13}$/`, mismo criterio que el backend, `perfil.php` y `lista_usuarios.php`).
   - `contrasena` y `rep-contrasena`: sin `.trim()`, coincidencia y regex fuerte `/(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[\W_]).{8,}/` (mínimo 8 caracteres, mayúscula, minúscula, número y especial).
   - Selector `.toggle-password` (`data-target="#id"`) para alternar visibilidad de las claves.

2. **Intercepción del Envío con Modal de Verificación**:
   - Si las validaciones sintácticas pasan, comprueba si el correo ingresado ya fue verificado (`window.VerificadorCorreo.correoVerificado`).
   - Si no está verificado, **cancela el envío del formulario** (`e.preventDefault()`) e invoca `window.VerificadorCorreo.solicitarCodigo(...)` (o `reabrirModal()` si hay un código activo sin modificaciones en el formulario).
   - Se despliega el modal que envía un código de 6 dígitos mediante Brevo. Una vez que el usuario ingresa el código correcto, el callback `onVerificado` somete automáticamente el formulario para completar el alta o reactivación.

3. **Banner de Reapertura (`#alerta-codigo-activo`)**:
   - Si el usuario cierra el modal por error (haciendo clic fuera o en la cruz) mientras el código sigue activo (menos de 15 minutos), aparece sobre el formulario un banner de alerta con el tiempo restante y el botón *"Ingresar Código"*.
   - Al hacer clic en dicho botón, se vuelve a abrir el modal inmediatamente sin reiniciar el tiempo ni perder los datos completados.
   - Si el usuario modifica el campo del correo en el formulario (comparación insensible a mayúsculas), llama a `window.VerificadorCorreo.cancelarCodigo()` para detener el temporizador y limpiar el estado anterior.

# Vistas de Recuperación de Contraseña (`recuperacion.php`, `codigo.php`, `nueva_contrasena.php`)

Estas vistas en `App/Views/Usuarios/Ingreso/` conforman el flujo de restablecimiento de contraseña de `RecuperacionController`.

---

## 1. `recuperacion.php` (Solicitud y Modal Interactivo de Código)
- **Formulario principal**:
  - Campo `correo` (`#correo`) con validación de formato antes del envío.
  - Al pulsar "Enviar Código", emite una petición AJAX a `Recuperacion/enviarCodigo`.
- **Modal Integrado `#modalRecuperacionCodigo`**:
  - Evita la navegación hacia una página intermedia; se abre directamente sobre la pantalla principal.
  - Despliega 6 casillas numéricas (`inputmode="numeric"`) con UX avanzado: auto-avance al escribir, borrado con retroceso y distribución automática al pegar (`paste`, aceptando únicamente `/^[0-9]{6}$/`).
  - Temporizador dinámico regresivo sincronizado con los 15 minutos de vigencia (`#temporizador-modal-recup`).
  - Botón "Verificar Código" que valida `/^[0-9]{6}$/` en cliente antes de emitir la petición AJAX a `Recuperacion/verificarCodigo`. En caso de éxito, redirige a `nuevaContrasena`; en caso de error, muestra los intentos restantes dentro del modal.
  - Opción de reenvío de código (`#btn-reenviar-codigo-modal`).
- **Banner de Reapertura (`#alerta-codigo-activo`)**:
  - Si el usuario cierra el modal por error (haciendo clic fuera o en la cruz) o recarga la página mientras el código sigue activo (calculado por `index()` mediante `$tiempo_restante_codigo > 0`), se muestra un banner amarillo de aviso con el reloj y el botón **"Ingresar Código"**.
  - Al hacer clic, reabre instantáneamente el modal en el mismo segundo en que quedó el temporizador.
- **Enlaces**: `Ir al Login` (`Login/index`) e `Ir al Registro` (`Registro/index`).

---

## 2. `codigo.php` (Paso 2 Tradicional / Fallback de Código)
- Mantenido por retrocompatibilidad para accesos directos o navegadores sin JavaScript moderno habilitado.
- Recibe `$codigo_ingresado`, `$tiempo_restante` y `$errores` desde el controlador.
- Formulario `POST` clásico con las 6 casillas `.code-input` (`inputmode="numeric"`), pegado restringido a `/^[0-9]{6}$/` (mismo criterio que `recuperacion.php` y `modal_verificacion_correo.php`), temporizador y validación de 6 dígitos numéricos.

---

## 3. `nueva_contrasena.php` (Paso Final: Establecer nueva clave)
- **Formulario**: `POST` a `Recuperacion/guardarNuevaContrasena`.
- **Campos**: `contrasena` (`#contrasena`) y `rep-contrasena` (`#rep-contrasena`), ambos con botón `.toggle-password` (`data-target="#id"`).
- **JS (jQuery)**: lee las contraseñas **sin `.trim()`** (mismo criterio que el backend, `registro.php`, `perfil.php` y `lista_usuarios.php`), valida que ambos estén completos, cumplan el regex fuerte `/(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[\W_]).{8,}/` y coincidan exactamente antes de enviar.

# `App/Controllers/Navegacion/PanelController.php`

Gestiona el **perfil** y la **autogestión de cuenta** exclusiva para clientes (`Persona` y `Empresa`). Las operaciones de guardado y baja responden en formato **JSON** (consumidas vía `fetch` / AJAX desde `perfil.php`).

---

## Dependencias
- Modelos: `UsuarioModel`, `DetalleUsuarioModel`, `VerificacionCorreoModel`.
- Vista: `App/Views/Usuarios/Navegacion/perfil.php`.

---

## Métodos

### 1. `private function verificarAcceso()`
- **Qué hace**: valida que exista sesión activa y que el usuario tenga rol `Persona` o `Empresa` mediante `array_intersect()` (si es Staff sin rol cliente redirige a `Catalogo/index`; si no está logueado, a `Login/index`), y envía cabeceras HTTP `Cache-Control: no-store...` anti-caché.

### 2. `public function perfil()`
- **Qué hace**: carga los datos actuales del usuario y su detalle (`obtenerUsuarioPorId`, `obtenerDetallePorIdUsuario`) y renderiza `App/Views/Usuarios/Navegacion/perfil.php`.

### 3. `public function actualizarPerfil()` *(Endpoint JSON)*
- **Qué hace**: actualiza datos de perfil, CUIL/CUIT, correo, teléfono y opcionalmente la contraseña del cliente autenticado.
- **Cómo lo hace**:
  1. Fija cabecera `Content-Type: application/json; charset=utf-8`, exige `POST` y sesión válida con rol `Persona` o `Empresa` (si falla, responde `json_encode(['success' => false, ...])`).
  2. Valida campos específicos según rol en sesión:
     - `Persona`: `nombre` y `apellido` obligatorios de forma independiente (solo letras Unicode y espacios).
     - `Empresa`: `razon_social` obligatoria (caracteres permitidos).
  3. Valida `cuit_cuil` (11 dígitos `/^[0-9]{11}$/`), `correo_electronico` (`FILTER_VALIDATE_EMAIL`) y `telefono` opcional (hasta 13 dígitos).
  4. **Validación obligatoria si el correo cambia**:
     - Si el correo enviado difiere del correo actual del usuario (comparación insensible a mayúsculas):
       - Consulta `VerificacionCorreoModel::estaVerificado($correo)` (o bandera de sesión verificada).
       - Si no está verificado, rechaza la actualización retornando error en `errores`.
  5. **Unicidad**:
     - CUIL/CUIT: verifica que no pertenezca a **ningún otro usuario** (activo o inactivo, acorde al índice `UNIQUE` de `usuarios` y al criterio de `StaffAdminController`).
     - Correo: verifica que no pertenezca a **otro usuario** (`obtenerDetallePorEmail`).
  6. **Cambio opcional de contraseña**: si se envió cualquiera de los tres campos (`password_actual`, `nueva_password` o `repetir_password`, sin `trim`), exige `password_actual` y la verifica contra el hash en BD (`password_verify`), exige `nueva_password` con política fuerte (>=8 chars, mayúscula, minúscula, dígito, carácter especial en un mensaje resumido) y exige `repetir_password` coincidente.
  7. Si no hay errores, abre una **transacción PDO**, actualiza `usuarios` (`actualizarUsuario`), `detalle_usuarios` (`actualizarDetalle`) y si corresponde `contrasena` (`actualizarContrasena`), limpia la verificación en `verificacion_correos` si el correo cambió, confirma con `commit()` y actualiza `$_SESSION['cuil_cuit']` y `$_SESSION['nombre_usuario']`. Responde JSON `success: true`.

### 4. `public function darDeBaja()` *(Endpoint JSON)*
- **Qué hace**: ejecuta la baja lógica voluntaria del cliente y cierra su sesión.
- **Cómo lo hace**:
  1. Fija cabecera `Content-Type: application/json; charset=utf-8`, exige `POST` y sesión con rol `Persona` o `Empresa`.
  2. Llama a `UsuarioModel::darDeBaja($usuario_id, $usuario_id)` — al quedar `dado_de_baja_por = $usuario_id`, el sistema distingue que fue una **baja propia** y permitirá su eventual reactivación futura desde `RegistroController`.
  3. Si tuvo éxito, limpia `$_SESSION`, expira la cookie de sesión, llama a `session_destroy()` y responde JSON `['success' => true, ...]`.

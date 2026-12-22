# `App/Views/Administracion/lista_usuarios.php`

Panel de consulta y administración de usuarios (clientes y staff), renderizado por `StaffAdminController::index()`.

---

## Datos que recibe del controlador
- `$usuarios` (`array`): filas de `UsuarioModel::obtenerUsuarios()` (ID, rol, CUIL/CUIT, nombre/apellido o razón social, email, teléfono, estado).
- `$errores` (`array`): errores flash provenientes de `StaffAdminController::procesar()`.

## Matriz de permisos reflejada en la UI
- **Botón `Nuevo Usuario`**: visible solo para `Administrador`.
- **Por cada fila (`$u`)**:
  - `$isAdmin = in_array('Administrador', $_SESSION['roles'])`
  - `$isSelf = ($u['id'] == $_SESSION['usuario_id'])`
  - `$isSuperAdmin = ($u['id'] == 1)`
  - **`$canEdit = $isSuperAdmin ? $isSelf : ($isAdmin || $isSelf)`**: `Vendedor` y `Secretario` solo ven el botón de editar en su **propia** fila; un `Administrador` secundario (`id != 1`) puede editar a cualquier usuario **excepto** al Administrador Principal (`id = 1`), cuya fila solo es editable por el propio `id = 1`.
  - **`$canDelete = $isAdmin && !$isSuperAdmin && !$isSelf`**: solo un `Administrador` puede dar de baja / reactivar, nunca al ID 1 ni a sí mismo.
- Pasa el objeto `$u` serializado con `json_encode($u)` (escapado con `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`) a `abrirModalUsuarioEditar(u)`.

## Tabla, Filtros y DataTables
- Filtros `#filtroRol` (columna `1`) y `#filtroEstado` (columna `6`) con búsqueda regex exacta `^valor$`.
- DataTables con buscador personalizado, exportación **Excel** (`lista_usuarios_<timestamp>`) e **Imprimir**, excluyendo la columna de acciones (`:not(:last-child)`).

## Modal `#modalUsuario` y JavaScript
Formulario `POST` a `StaffAdmin/procesar`.

### Funciones JS principales
1. **`cambiarTipoUsuarioModal()`**:
   - Si el rol seleccionado es `'Empresa'`, oculta `nombre`/`apellido`, muestra `razon_social` y cambia la etiqueta a `CUIT`.
   - Para cualquier otro rol (`Persona`, `Administrador`, `Vendedor`, `Secretario`), muestra `nombre`/`apellido`, oculta `razon_social` y usa etiqueta `CUIL`.
2. **`abrirModalUsuarioCrear()`**:
   - Muestra el aviso informativo de que la contraseña inicial por defecto será **`123456`** y oculta la sección de cambio de contraseña.
   - Si `sessionUserId != 1`, deshabilita la opción `Administrador` en el `<select id="usuario_rol">` (solo el Admin Principal ID 1 puede crear administradores).
3. **`abrirModalUsuarioEditar(u)`**:
   - Aplica reglas estrictas de bloqueo sobre `#usuario_rol`:
     - Lo deshabilita para `Vendedor`/`Secretario`, para el usuario `id == 1`, y para administradores secundarios editándose a sí mismos o editando a otro `Administrador`.
     - Crea/habilita un `<input type="hidden" id="hidden_usuario_rol" name="rol">` cuando el `<select>` queda `disabled` (porque los campos `disabled` no se envían en el `POST`).
     - Incluye bloqueo defensivo inicial que impide abrir el modal si `u.id == 1 && sessionUserId != 1`.
4. **Validación en cliente (`#formUsuario` `submit`)**:
   - Valida rol, CUIL/CUIT (11 dígitos numéricos), email, teléfono opcional (hasta 13 dígitos), razón social o nombre/apellido.
   - En modo edición (`action === 'editar'`), si se toca cualquiera de los campos de contraseña (`admin_password`, `nueva_password`, `repetir_password`), exige `admin_password`, contraseña fuerte (`/(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[\W_]).{8,}/`) y coincidencia exacta.

# `Database/seed_admin.sql` — Carga del Administrador Principal

Este script crea el usuario inicial del sistema (**Administrador Principal**, con `id = 1` cuando la base está recién creada).

---

## 1. Qué ejecuta el script

```sql
-- 1. Inserta el usuario administrador con estado Activo (1)
INSERT INTO usuarios (cuil_cuit, contrasena, id_estado)
VALUES ('11111111111', '$2y$10$jmtnT/GvHMN9zdpibZQ8VuS22v1zTipKydBaFw5sKq0EW3t.80Iz6', 1);

-- 2. Captura el ID autogenerado del usuario recién insertado
SET @last_user_id = LAST_INSERT_ID();

-- 3. Asigna el rol 'Administrador' (id_rol = 1)
INSERT INTO usuarios_roles (id_usuario, id_rol)
VALUES (@last_user_id, 1);

-- 4. Carga sus datos personales en detalle_usuarios
INSERT INTO detalle_usuarios (id_usuario, nombre, apellido, correo_electronico, telefono)
VALUES (@last_user_id, 'Admin', 'Admin', 'admin@admin.com', '1111111111');
```

---

## 2. Datos resultantes y relevancia funcional
- **CUIL**: `11111111111`
- **Contraseña en texto plano**: `123456` (guardada como hash **bcrypt** `$2y$10$...`, verificable con `password_verify()`).
- **Rol asignado**: `1` (`Administrador`, con `id_estado = 1` por defecto en la columna `usuarios_roles.id_estado`).
- **Correo / Teléfono**: `admin@admin.com` / `1111111111`.

> **Por qué este usuario (`ID = 1`) es especial en la lógica de negocio:**  
> Según `CasosDeUso.md` y `StaffAdminController`, el **Administrador Principal (ID 1)** tiene protecciones y privilegios exclusivos: ningún otro administrador puede modificar su rol, cambiar su contraseña o darlo de baja, y solo el ID 1 puede crear, promover o degradar cuentas al rol `Administrador`.

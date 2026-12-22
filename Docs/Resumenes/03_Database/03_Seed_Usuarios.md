# `Database/seed_usuarios.sql` — Carga de Usuarios de Prueba (Roles y Estados)

Este script complementa a `Database/seed_admin.sql` permitiendo poblar la base de datos con usuarios de prueba representativos para todos los roles del sistema, variando sus estados y auditores según las reglas de negocio.

---

## 1. Reglas de negocio respetadas

1. **Permiso de creación de usuarios**:
   - Solo los usuarios con rol **Administrador** pueden dar de alta a otros usuarios en el sistema (`creado_por` apunta siempre a un ID con rol Administrador: Admin 1 o Admin 2).
   - Solo el **Administrador Principal (ID 1)** tiene permiso para crear o designar otros usuarios con el rol `Administrador` (Admin 2 y Admin 3 fueron creados por `@admin1_id`).
2. **Permiso de baja**:
   - Solo los usuarios con rol **Administrador** pueden dar de baja a miembros del personal o a clientes (`dado_de_baja_por` apunta a `@admin1_id` o `@admin2_id`).
   - Los usuarios de tipo **Persona** y **Empresa** pueden auto-darse de baja desde su propio perfil (`dado_de_baja_por = propio ID`). En el sistema (`RegistroController`), esto habilita a que el usuario pueda autoreactivarse en el futuro; mientras que una baja dada por un Administrador (`dado_de_baja_por != id`) bloquea la autoreactivación pública.
3. **Estructura según tipo de rol**:
   - Los roles **Administrador**, **Vendedor**, **Secretario** y **Persona** completan `nombre` y `apellido`, dejando `razon_social` en `NULL`.
   - El rol **Empresa** completa `razon_social`, dejando `nombre` y `apellido` en `NULL`.
4. **Contraseña predeterminada**:
   - Todos los usuarios de prueba poseen la contraseña `123456` hasheada con bcrypt (`$2y$10$...`).

---

## 2. Detalle de Usuarios Creados (14 usuarios)

| Rol | Usuario | CUIL / CUIT | Correo Electrónico | Estado | Creado por | Dado de baja por | Particularidad / Regla |
|---|---|---|---|---|---|---|---|
| **Administrador** | Admin 2 (Carlos Administrador) | `20111111112` | `admin2@sistema.com` | **Activo** | Admin 1 | `NULL` | Creado por Admin 1 (Super Admin). |
| **Administrador** | Admin 3 (Mariana Administradora) | `20111111113` | `admin3@sistema.com` | **Inactivo** | Admin 1 | Admin 1 | Creado y dado de baja por Admin 1. |
| **Vendedor** | Vendedor 1 (Valeria Ventas) | `20222222221` | `vendedor1@sistema.com` | **Activo** | Admin 1 | `NULL` | Creado por Admin 1. |
| **Vendedor** | Vendedor 2 (Vicente Vendedor) | `20222222222` | `vendedor2@sistema.com` | **Inactivo** | Admin 2 | `NULL` | Inactivo general sin baja explícita. |
| **Vendedor** | Vendedor 3 (Victor Ventas) | `20222222223` | `vendedor3@sistema.com` | **Inactivo** | Admin 2 | Admin 1 | Creado por Admin 2, dado de baja por Admin 1. |
| **Secretario** | Secretario 1 (Sofia Secretaria) | `20333333331` | `secretario1@sistema.com` | **Activo** | Admin 2 | `NULL` | Creado por Admin 2. |
| **Secretario** | Secretario 2 (Santiago Secretario) | `20333333332` | `secretario2@sistema.com` | **Inactivo** | Admin 1 | `NULL` | Inactivo general sin baja explícita. |
| **Secretario** | Secretario 3 (Silvia Secretaria) | `20333333333` | `secretario3@sistema.com` | **Inactivo** | Admin 1 | Admin 2 | Creado por Admin 1, dado de baja por Admin 2. |
| **Persona** | Persona 1 (Pedro Pérez) | `20444444441` | `persona1@correo.com` | **Activo** | Admin 1 | `NULL` | Cliente persona activo. |
| **Persona** | Persona 2 (Paula Pereyra) | `20444444442` | `persona2@correo.com` | **Inactivo** | Admin 2 | *Propio ID* | **Auto-baja**: permite autoreactivarse. |
| **Persona** | Persona 3 (Patricio Paz) | `20444444443` | `persona3@correo.com` | **Inactivo** | Admin 1 | Admin 1 | **Baja por Admin**: bloquea autoreactivación. |
| **Empresa** | Empresa 1 (Construcciones del Norte S.A.) | `30555555551` | `contacto@construccionesnorte.com` | **Activo** | Admin 2 | `NULL` | Cliente empresa activo. |
| **Empresa** | Empresa 2 (Revestimientos Modernos S.R.L.) | `30555555552` | `info@revestimientosmodernos.com` | **Inactivo** | Admin 1 | *Propio ID* | **Auto-baja**: permite autoreactivarse. |
| **Empresa** | Empresa 3 (Arquitectura & Diseño S.A.) | `30555555553` | `ventas@arquitecturaydiseno.com` | **Inactivo** | Admin 1 | Admin 2 | **Baja por Admin**: bloquea autoreactivación. |

---

## 3. Modo de ejecución

Este script se puede ejecutar en phpMyAdmin, consola MySQL o cliente de base de datos directamente tras haber corrido `final_desarrollo_web.sql` y `seed_admin.sql`:

```bash
mysql -u root -p final_desarrollo_web < Database/seed_usuarios.sql
```

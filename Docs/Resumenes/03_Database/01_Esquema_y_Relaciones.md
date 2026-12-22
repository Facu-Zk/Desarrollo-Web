# `Database/final_desarrollo_web.sql` y `DER.png` — Esquema de Base de Datos

El sistema utiliza una base de datos relacional en **MySQL / MariaDB** (`final_desarrollo_web`) con motor **InnoDB** y cotejamiento `utf8mb4_general_ci`.

---

## 1. Visión general de las 15 tablas

Las tablas definidas en `Database/final_desarrollo_web.sql` se agrupan en **4 dominios**:

1. **Usuarios, Roles y Seguridad (8 tablas)**:
   - `estados_usuario` (catálogo)
   - `usuarios`
   - `detalle_usuarios`
   - `roles` (catálogo)
   - `estados_roles_usuarios` (catálogo)
   - `usuarios_roles` (tabla intermedia N:M con vigencia y auditoría)
   - `recuperacion_contrasenas`
   - `verificacion_correos`
2. **Catálogo y Productos (3 tablas)**:
   - `categorias` (catálogo)
   - `estados_producto` (catálogo)
   - `productos`
3. **Listas y Pedidos (3 tablas)**:
   - `estados_lista` (catálogo)
   - `listas`
   - `detalle_listas`
4. **Configuración del Sistema (1 tabla)**:
   - `configuraciones`

> **Observación comparando `final_desarrollo_web.sql` vs `DER.png`**:  
> El diagrama `DER.png` (generado en dbdiagram.io) representa las 13 tablas nucleares de negocio. Las tablas `configuraciones` y `verificacion_correos` no se incluyen en dicho diagrama visual por tratarse de utilidades de sistema/seguridad desacopladas de las relaciones foráneas principales.

---

## 2. Detalle tabla por tabla

### A. Dominio Usuarios, Roles y Seguridad

1. **`estados_usuario`** *(lookup)*
   - `id` (PK), `nombre_estado` (`UNIQUE`, `varchar(50)`).
   - Datos iniciales: `(1, 'Activo')`, `(2, 'Inactivo')`.

2. **`usuarios`**
   - `id` (PK, `AUTO_INCREMENT`)
   - `cuil_cuit` (`varchar(11)`, `UNIQUE`) — identificador de acceso único de 11 dígitos.
   - `contrasena` (`varchar(255)`) — hash bcrypt generado con `password_hash()`.
   - `id_estado` (FK → `estados_usuario.id`, default `1`).
   - **Auditoría y trazabilidad**: `fecha_alta` (`datetime DEFAULT current_timestamp()`), `fecha_actualizacion` (`ON UPDATE current_timestamp()`), `creado_por` (FK → `usuarios.id`), `editado_por` (FK → `usuarios.id`), `dado_de_baja_por` (FK → `usuarios.id`).
   - *Nota de negocio*: el campo `dado_de_baja_por` permite distinguir si el usuario se dio de baja a sí mismo (`dado_de_baja_por == id` del usuario) o si lo dio de baja un Administrador, regla usada en `RegistroController` para permitir o impedir la autoreactivación.

3. **`detalle_usuarios`** *(relación 1:1 con `usuarios`)*
   - `id` (PK)
   - `id_usuario` (FK → `usuarios.id`, `UNIQUE`, **`ON DELETE CASCADE`**)
   - `nombre`, `apellido` (para perfil `Persona` o Staff; `NULL` en `Empresa`)
   - `razon_social` (para perfil `Empresa`; `NULL` en `Persona`)
   - `correo_electronico` (`varchar(150)`, `UNIQUE`, `NOT NULL`)
   - `telefono` (`varchar(20)`, opcional/`NULL`)

4. **`roles`** *(lookup)*
   - `id` (PK), `nombre_rol` (`UNIQUE`, `varchar(50)`).
   - Datos iniciales:
     - `1`: `'Administrador'`
     - `2`: `'Vendedor'`
     - `3`: `'Secretario'`
     - `4`: `'Persona'`
     - `5`: `'Empresa'`

5. **`estados_roles_usuarios`** *(lookup)*
   - `id` (`tinyint(4)`, PK), `nombre_estado` (`varchar(50)`).
   - Datos iniciales: `(1, 'rol_activo')`, `(2, 'rol_inactivo')`.

6. **`usuarios_roles`** *(asociación entre `usuarios` y `roles`)*
   - `id` (PK)
   - `id_usuario` (FK → `usuarios.id`)
   - `id_rol` (FK → `roles.id`)
   - `fecha_desde` (`datetime DEFAULT current_timestamp()`), `fecha_hasta` (`datetime NULL`)
   - `id_estado` (`tinyint(4)`, FK → `estados_roles_usuarios.id`, default `1`)
   - Auditoría: `creado_por`, `editado_por`, `eliminado_por` (todas FK → `usuarios.id`).

7. **`recuperacion_contrasenas`**
   - `id` (PK)
   - `id_usuario` (FK → `usuarios.id`, **`ON DELETE CASCADE`**)
   - `codigo_hash` (`varchar(255)`) — el código de 6 dígitos no se guarda en texto plano sino hasheado (`password_hash`).
   - `fecha_expiracion` (`datetime`), `fecha_generacion` (`datetime DEFAULT current_timestamp()`).

8. **`verificacion_correos`**
   - `id` (PK, `AUTO_INCREMENT`)
   - `correo_electronico` (`varchar(150)`, indexado) — correo destinatario de la verificación.
   - `codigo_hash` (`varchar(255)`) — hash bcrypt del código temporal de 6 dígitos.
   - `fecha_expiracion` (`datetime`) — vigencia del código (15 minutos).
   - `fecha_generacion` (`datetime DEFAULT current_timestamp()`).
   - `intentos` (`tinyint(4) DEFAULT 0`) — contador de intentos fallidos (máximo 5 permitidos).
   - `es_verificado` (`tinyint(1) DEFAULT 0`) — bandera que pasa a `1` una vez validado correctamente.
   - *Nota de diseño*: Al solicitar un código nuevo para un mismo correo, se purga cualquier registro previo mediante `DELETE`, garantizando la existencia de un único código activo por dirección y evitando la acumulación de códigos huérfanos.

---

### B. Dominio Catálogo y Productos

8. **`categorias`** *(lookup)*
   - `id` (PK), `nombre_categoria` (`UNIQUE`, `varchar(100)`).
   - Datos iniciales: `1` Pisos, `2` Revestimientos, `3` Cielorrasos, `4` Alfombras y Carpetas, `5` Terminaciones, `6` Adhesivos, `7` Varios.

9. **`estados_producto`** *(lookup)*
   - `id` (PK), `nombre_estado` (`UNIQUE`, `varchar(50)`).
   - Datos iniciales: `(1, 'En Stock')`, `(2, 'Sin Stock')`, `(3, 'Dado de Baja')`.

10. **`productos`**
    - `id` (PK)
    - `id_categoria` (FK → `categorias.id`)
    - `codigo_local` (`varchar(50)`, `UNIQUE`) — clave de negocio del producto.
    - `nombre_producto` (`varchar(255)`), `descripcion` (`text`), `detalles_tecnicos` (`text`)
    - `precio` (`decimal(12,2)`), `precio_oferta` (`decimal(12,2) DEFAULT 0.00`), `en_oferta` (`tinyint(1) DEFAULT 0`)
    - `id_estado_producto` (FK → `estados_producto.id`)
    - `url_imagen_producto` (`varchar(255)`), `proveedor` (`varchar(50)`)
    - Auditoría: `fecha_creacion`, `fecha_actualizacion` (`ON UPDATE current_timestamp()`), `creado_por`, `editado_por`, `dado_de_baja_por` (FKs → `usuarios.id`).

---

### C. Dominio Listas y Pedidos

11. **`estados_lista`** *(lookup)*
    - `id` (PK), `nombre_estado` (`UNIQUE`, `varchar(50)`).
    - Datos iniciales: `(1, 'Pendiente')`, `(2, 'En Proceso')`, `(3, 'Finalizada')`, `(4, 'Rechazada')`.

12. **`listas`**
    - `id` (PK)
    - `id_usuario_cliente` (FK → `usuarios.id`)
    - `id_estado_lista` (FK → `estados_lista.id`)
    - `id_estado_anterior` (FK → `estados_lista.id`, `NULL`) — permite rastrear transiciones de estado.
    - `fecha_creacion` (`datetime DEFAULT current_timestamp()`)
    - **Control de concurrencia y asignación**:
      - `bloqueado_por_id` (FK → `usuarios.id`, `NULL`) y `fecha_bloqueo` (`datetime NULL`): marca cuando el cliente reabre su lista `Pendiente` para editarla (o bloqueo lógico de edición).
      - `id_vendedor_final` (FK → `usuarios.id`, `NULL`): asigna la lista al Vendedor que la toma (`En Proceso` / `Finalizada`) para evitar superposición con otros vendedores.
      - `editado_por` (FK → `usuarios.id`, `NULL`): registra el último usuario que modificó el pedido.

13. **`detalle_listas`** *(ítems de cada lista)*
    - `id` (PK)
    - `id_lista` (FK → `listas.id`, **`ON DELETE CASCADE`**)
    - `id_producto` (FK → `productos.id`)
    - `cantidad` (`int(11)`)
    - `precio_al_momento` (`decimal(12,2)`) — **congela el precio unitario** (sea regular o de oferta) en el instante en que el cliente envía la lista, de modo que cambios posteriores en el catálogo no alteren presupuestos/pedidos ya enviados.

---

### D. Dominio Configuración del Sistema

14. **`configuraciones`**
    - `id` (PK)
    - `clave` (`varchar(50)`, `UNIQUE`)
    - `valor` (`varchar(255)`)
    - Dato inicial: `(1, 'ingreso_abierto', '1')`.

---

## 3. Patrones de diseño de la Base de Datos para destacar
- **Baja lógica (Soft Delete)**: ni usuarios (`id_estado = 2`) ni productos (`id_estado_producto = 3`) se eliminan con `DELETE`, preservando la integridad referencial de pedidos históricos en `listas` y `detalle_listas`.
- **Auditoría integrada**: las entidades principales (`usuarios`, `usuarios_roles`, `productos`, `listas`) guardan referencias `FK` al ID del usuario que creó, editó o dio de baja el registro.
- **Snapshot histórico de precios**: `detalle_listas.precio_al_momento` desacopla el monto histórico de un pedido respecto al precio mutable de `productos`.
- **`ON DELETE CASCADE` selectivo**: solo se aplica en tablas dependientes estrictas (`detalle_usuarios`, `recuperacion_contrasenas`, `detalle_listas`), nunca sobre tablas maestras referenciadas por ventas/pedidos.

-- ==============================================================================
-- Script: Database/seed_usuarios.sql
-- Descripción: Carga de usuarios de prueba para todos los roles y estados del sistema.
-- Requisitos: Debe ejecutarse después de final_desarrollo_web.sql y seed_admin.sql.
--
-- Resumen de inserciones:
-- - 2 Administradores (ambos creados por Admin 1):
--     * Admin 2: Activo (creado por Admin 1)
--     * Admin 3: Inactivo dado de baja por Admin 1 (creado por Admin 1)
-- - 3 Vendedores:
--     * Vendedor 1: Activo (creado por Admin 1)
--     * Vendedor 2: Inactivo (creado por Admin 2)
--     * Vendedor 3: Inactivo dado de baja por Admin 1 (creado por Admin 2)
-- - 3 Secretarios:
--     * Secretario 1: Activo (creado por Admin 2)
--     * Secretario 2: Inactivo (creado por Admin 1)
--     * Secretario 3: Inactivo dado de baja por Admin 2 (creado por Admin 1)
-- - 3 Personas (Clientes):
--     * Persona 1: Activa (creada por Admin 1)
--     * Persona 2: Inactiva por auto-baja de usuario (creada por Admin 2, dado_de_baja_por = propio ID)
--     * Persona 3: Inactiva dada de baja por Admin 1 (creada por Admin 1, dado_de_baja_por = Admin 1)
-- - 3 Empresas (Clientes):
--     * Empresa 1: Activa (creada por Admin 2)
--     * Empresa 2: Inactiva por auto-baja de usuario (creada por Admin 1, dado_de_baja_por = propio ID)
--     * Empresa 3: Inactiva dada de baja por Admin 2 (creada por Admin 1, dado_de_baja_por = Admin 2)
--
-- Reglas de negocio respetadas:
-- 1. Solo los Administradores pueden crear usuarios (creado_por = Admin 1 o Admin 2).
-- 2. Solo el Administrador Principal (ID 1) puede crear nuevos Administradores.
-- 3. Solo los Administradores pueden dar de baja a usuarios de staff y clientes.
-- 4. Los clientes (Persona/Empresa) pueden auto-darse de baja desde su perfil (dado_de_baja_por = propio ID).
-- 5. Empresa completa razon_social (nombre y apellido NULL); resto completa nombre y apellido (razon_social NULL).
-- 6. Contraseña para todos los usuarios: '123456'.
-- ==============================================================================

-- 1. Identificar al Administrador Principal (Super Admin)
SET @admin1_id = (SELECT id FROM usuarios WHERE cuil_cuit = '11111111111' LIMIT 1);
SET @admin1_id = IFNULL(@admin1_id, (SELECT ur.id_usuario FROM usuarios_roles ur WHERE ur.id_rol = 1 LIMIT 1));
SET @admin1_id = IFNULL(@admin1_id, 1);

-- 2. Hash bcrypt de la contraseña estándar '123456'
SET @pass_hash = '$2y$10$jmtnT/GvHMN9zdpibZQ8VuS22v1zTipKydBaFw5sKq0EW3t.80Iz6';


-- ==============================================================================
-- SECCIÓN 1: ADMINISTRADORES (2 usuarios adicionales)
-- Regla: Solo el Administrador Principal (@admin1_id) puede crear otros administradores.
-- ==============================================================================

-- 1.1 Admin 2 (Activo, creado por Admin 1)
INSERT INTO usuarios (cuil_cuit, contrasena, id_estado, creado_por, dado_de_baja_por)
VALUES ('20111111112', @pass_hash, 1, @admin1_id, NULL);
SET @admin2_id = LAST_INSERT_ID();

INSERT INTO usuarios_roles (id_usuario, id_rol, id_estado, creado_por)
VALUES (@admin2_id, 1, 1, @admin1_id);

INSERT INTO detalle_usuarios (id_usuario, nombre, apellido, razon_social, correo_electronico, telefono)
VALUES (@admin2_id, 'Carlos', 'Administrador', NULL, 'admin2@sistema.com', '1122222222');

-- 1.2 Admin 3 (Inactivo dado de baja por Admin 1, creado por Admin 1)
INSERT INTO usuarios (cuil_cuit, contrasena, id_estado, creado_por, dado_de_baja_por)
VALUES ('20111111113', @pass_hash, 2, @admin1_id, @admin1_id);
SET @admin3_id = LAST_INSERT_ID();

INSERT INTO usuarios_roles (id_usuario, id_rol, id_estado, creado_por)
VALUES (@admin3_id, 1, 1, @admin1_id);

INSERT INTO detalle_usuarios (id_usuario, nombre, apellido, razon_social, correo_electronico, telefono)
VALUES (@admin3_id, 'Mariana', 'Administradora', NULL, 'admin3@sistema.com', '1133333333');


-- ==============================================================================
-- SECCIÓN 2: VENDEDORES (3 usuarios)
-- Rol ID = 2. Creados por administradores.
-- ==============================================================================

-- 2.1 Vendedor 1 (Activo, creado por Admin 1)
INSERT INTO usuarios (cuil_cuit, contrasena, id_estado, creado_por, dado_de_baja_por)
VALUES ('20222222221', @pass_hash, 1, @admin1_id, NULL);
SET @vendedor1_id = LAST_INSERT_ID();

INSERT INTO usuarios_roles (id_usuario, id_rol, id_estado, creado_por)
VALUES (@vendedor1_id, 2, 1, @admin1_id);

INSERT INTO detalle_usuarios (id_usuario, nombre, apellido, razon_social, correo_electronico, telefono)
VALUES (@vendedor1_id, 'Valeria', 'Ventas', NULL, 'vendedor1@sistema.com', '1144440001');

-- 2.2 Vendedor 2 (Inactivo, creado por Admin 2)
INSERT INTO usuarios (cuil_cuit, contrasena, id_estado, creado_por, dado_de_baja_por)
VALUES ('20222222222', @pass_hash, 2, @admin2_id, NULL);
SET @vendedor2_id = LAST_INSERT_ID();

INSERT INTO usuarios_roles (id_usuario, id_rol, id_estado, creado_por)
VALUES (@vendedor2_id, 2, 1, @admin2_id);

INSERT INTO detalle_usuarios (id_usuario, nombre, apellido, razon_social, correo_electronico, telefono)
VALUES (@vendedor2_id, 'Vicente', 'Vendedor', NULL, 'vendedor2@sistema.com', '1144440002');

-- 2.3 Vendedor 3 (Inactivo dado de baja por Admin 1, creado por Admin 2)
INSERT INTO usuarios (cuil_cuit, contrasena, id_estado, creado_por, dado_de_baja_por)
VALUES ('20222222223', @pass_hash, 2, @admin2_id, @admin1_id);
SET @vendedor3_id = LAST_INSERT_ID();

INSERT INTO usuarios_roles (id_usuario, id_rol, id_estado, creado_por)
VALUES (@vendedor3_id, 2, 1, @admin2_id);

INSERT INTO detalle_usuarios (id_usuario, nombre, apellido, razon_social, correo_electronico, telefono)
VALUES (@vendedor3_id, 'Victor', 'Ventas', NULL, 'vendedor3@sistema.com', '1144440003');


-- ==============================================================================
-- SECCIÓN 3: SECRETARIOS (3 usuarios)
-- Rol ID = 3. Creados por administradores.
-- ==============================================================================

-- 3.1 Secretario 1 (Activo, creado por Admin 2)
INSERT INTO usuarios (cuil_cuit, contrasena, id_estado, creado_por, dado_de_baja_por)
VALUES ('20333333331', @pass_hash, 1, @admin2_id, NULL);
SET @secretario1_id = LAST_INSERT_ID();

INSERT INTO usuarios_roles (id_usuario, id_rol, id_estado, creado_por)
VALUES (@secretario1_id, 3, 1, @admin2_id);

INSERT INTO detalle_usuarios (id_usuario, nombre, apellido, razon_social, correo_electronico, telefono)
VALUES (@secretario1_id, 'Sofia', 'Secretaria', NULL, 'secretario1@sistema.com', '1155550001');

-- 3.2 Secretario 2 (Inactivo, creado por Admin 1)
INSERT INTO usuarios (cuil_cuit, contrasena, id_estado, creado_por, dado_de_baja_por)
VALUES ('20333333332', @pass_hash, 2, @admin1_id, NULL);
SET @secretario2_id = LAST_INSERT_ID();

INSERT INTO usuarios_roles (id_usuario, id_rol, id_estado, creado_por)
VALUES (@secretario2_id, 3, 1, @admin1_id);

INSERT INTO detalle_usuarios (id_usuario, nombre, apellido, razon_social, correo_electronico, telefono)
VALUES (@secretario2_id, 'Santiago', 'Secretario', NULL, 'secretario2@sistema.com', '1155550002');

-- 3.3 Secretario 3 (Inactivo dado de baja por Admin 2, creado por Admin 1)
INSERT INTO usuarios (cuil_cuit, contrasena, id_estado, creado_por, dado_de_baja_por)
VALUES ('20333333333', @pass_hash, 2, @admin1_id, @admin2_id);
SET @secretario3_id = LAST_INSERT_ID();

INSERT INTO usuarios_roles (id_usuario, id_rol, id_estado, creado_por)
VALUES (@secretario3_id, 3, 1, @admin1_id);

INSERT INTO detalle_usuarios (id_usuario, nombre, apellido, razon_social, correo_electronico, telefono)
VALUES (@secretario3_id, 'Silvia', 'Secretaria', NULL, 'secretario3@sistema.com', '1155550003');


-- ==============================================================================
-- SECCIÓN 4: PERSONAS (Clientes Particulares, 3 usuarios)
-- Rol ID = 4. Tienen nombre y apellido (razon_social = NULL).
-- ==============================================================================

-- 4.1 Persona 1 (Activa, creada por Admin 1)
INSERT INTO usuarios (cuil_cuit, contrasena, id_estado, creado_por, dado_de_baja_por)
VALUES ('20444444441', @pass_hash, 1, @admin1_id, NULL);
SET @persona1_id = LAST_INSERT_ID();

INSERT INTO usuarios_roles (id_usuario, id_rol, id_estado, creado_por)
VALUES (@persona1_id, 4, 1, @admin1_id);

INSERT INTO detalle_usuarios (id_usuario, nombre, apellido, razon_social, correo_electronico, telefono)
VALUES (@persona1_id, 'Pedro', 'Pérez', NULL, 'persona1@correo.com', '1166660001');

-- 4.2 Persona 2 (Inactiva por auto-baja de usuario desde perfil, creada por Admin 2)
INSERT INTO usuarios (cuil_cuit, contrasena, id_estado, creado_por, dado_de_baja_por)
VALUES ('20444444442', @pass_hash, 2, @admin2_id, NULL);
SET @persona2_id = LAST_INSERT_ID();

-- Registrar la auto-baja asociando su propio ID a dado_de_baja_por (habilita autoreactivación)
UPDATE usuarios SET dado_de_baja_por = @persona2_id WHERE id = @persona2_id;

INSERT INTO usuarios_roles (id_usuario, id_rol, id_estado, creado_por)
VALUES (@persona2_id, 4, 1, @admin2_id);

INSERT INTO detalle_usuarios (id_usuario, nombre, apellido, razon_social, correo_electronico, telefono)
VALUES (@persona2_id, 'Paula', 'Pereyra', NULL, 'persona2@correo.com', '1166660002');

-- 4.3 Persona 3 (Inactiva dada de baja por Admin 1, creada por Admin 1)
INSERT INTO usuarios (cuil_cuit, contrasena, id_estado, creado_por, dado_de_baja_por)
VALUES ('20444444443', @pass_hash, 2, @admin1_id, @admin1_id);
SET @persona3_id = LAST_INSERT_ID();

INSERT INTO usuarios_roles (id_usuario, id_rol, id_estado, creado_por)
VALUES (@persona3_id, 4, 1, @admin1_id);

INSERT INTO detalle_usuarios (id_usuario, nombre, apellido, razon_social, correo_electronico, telefono)
VALUES (@persona3_id, 'Patricio', 'Paz', NULL, 'persona3@correo.com', '1166660003');


-- ==============================================================================
-- SECCIÓN 5: EMPRESAS (Clientes Corporativos, 3 usuarios)
-- Rol ID = 5. Tienen razon_social (nombre y apellido = NULL).
-- ==============================================================================

-- 5.1 Empresa 1 (Activa, creada por Admin 2)
INSERT INTO usuarios (cuil_cuit, contrasena, id_estado, creado_por, dado_de_baja_por)
VALUES ('30555555551', @pass_hash, 1, @admin2_id, NULL);
SET @empresa1_id = LAST_INSERT_ID();

INSERT INTO usuarios_roles (id_usuario, id_rol, id_estado, creado_por)
VALUES (@empresa1_id, 5, 1, @admin2_id);

INSERT INTO detalle_usuarios (id_usuario, nombre, apellido, razon_social, correo_electronico, telefono)
VALUES (@empresa1_id, NULL, NULL, 'Construcciones del Norte S.A.', 'contacto@construccionesnorte.com', '1177770001');

-- 5.2 Empresa 2 (Inactiva por auto-baja de usuario desde perfil, creada por Admin 1)
INSERT INTO usuarios (cuil_cuit, contrasena, id_estado, creado_por, dado_de_baja_por)
VALUES ('30555555552', @pass_hash, 2, @admin1_id, NULL);
SET @empresa2_id = LAST_INSERT_ID();

-- Registrar la auto-baja asociando su propio ID a dado_de_baja_por (habilita autoreactivación)
UPDATE usuarios SET dado_de_baja_por = @empresa2_id WHERE id = @empresa2_id;

INSERT INTO usuarios_roles (id_usuario, id_rol, id_estado, creado_por)
VALUES (@empresa2_id, 5, 1, @admin1_id);

INSERT INTO detalle_usuarios (id_usuario, nombre, apellido, razon_social, correo_electronico, telefono)
VALUES (@empresa2_id, NULL, NULL, 'Revestimientos Modernos S.R.L.', 'info@revestimientosmodernos.com', '1177770002');

-- 5.3 Empresa 3 (Inactiva dada de baja por Admin 2, creada por Admin 1)
INSERT INTO usuarios (cuil_cuit, contrasena, id_estado, creado_por, dado_de_baja_por)
VALUES ('30555555553', @pass_hash, 2, @admin1_id, @admin2_id);
SET @empresa3_id = LAST_INSERT_ID();

INSERT INTO usuarios_roles (id_usuario, id_rol, id_estado, creado_por)
VALUES (@empresa3_id, 5, 1, @admin1_id);

INSERT INTO detalle_usuarios (id_usuario, nombre, apellido, razon_social, correo_electronico, telefono)
VALUES (@empresa3_id, NULL, NULL, 'Arquitectura & Diseño S.A.', 'ventas@arquitecturaydiseno.com', '1177770003');

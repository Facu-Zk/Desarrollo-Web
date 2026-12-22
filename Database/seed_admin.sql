-- Insert admin user with hashed password (123456)
INSERT INTO usuarios (cuil_cuit, contrasena, id_estado)
VALUES ('11111111111', '$2y$10$jmtnT/GvHMN9zdpibZQ8VuS22v1zTipKydBaFw5sKq0EW3t.80Iz6', 1);

-- Get the inserted user ID
SET @last_user_id = LAST_INSERT_ID();

-- Assign the 'Administrador' role (ID 1) to the new user
INSERT INTO usuarios_roles (id_usuario, id_rol)
VALUES (@last_user_id, 1);

-- Set an email for the admin as requested
INSERT INTO detalle_usuarios (id_usuario, nombre, apellido, correo_electronico, telefono)
VALUES (@last_user_id, 'Admin', 'Admin', 'admin@admin.com', '1111111111');

# Índice Maestro y Plan de Estudio (14 Días) — Outlet Virtual

Esta guía organiza todos los documentos de `Docs/Resumenes/` en un plan de **14 días** pensado para estudiar, entender cada archivo línea por línea y defender el proyecto **Outlet Virtual**.

---

## Mapa completo de la documentación generada

- **Día 1 — Raíz del Proyecto y `Public/`**
  - [01_Raiz_y_Public.md](./01_Raiz_y_Public.md)
- **Carpeta `02_Core_y_Librerias/`**
  - [01_Router.md](./02_Core_y_Librerias/01_Router.md) (`App/Core/router.php`)
  - [02_Database.md](./02_Core_y_Librerias/02_Database.md) (`App/Core/Database.php`)
  - [03_MailHelper.md](./02_Core_y_Librerias/03_MailHelper.md) (`App/Core/MailHelper.php`)
  - [04_Libraries_Composer.md](./02_Core_y_Librerias/04_Libraries_Composer.md) (`App/Libraries/`)
- **Carpeta `03_Database/`**
  - [01_Esquema_y_Relaciones.md](./03_Database/01_Esquema_y_Relaciones.md) (`Database/final_desarrollo_web.sql` y `DER.png`)
  - [02_Seed_Admin.md](./03_Database/02_Seed_Admin.md) (`Database/seed_admin.sql`)
  - [03_Seed_Usuarios.md](./03_Database/03_Seed_Usuarios.md) (`Database/seed_usuarios.sql`)
- **Carpeta `04_Models/`**
  - [01_CategoriaModel_EstadoListaModel_RolModel.md](./04_Models/01_CategoriaModel_EstadoListaModel_RolModel.md)
  - [02_ConfiguracionModel.md](./04_Models/02_ConfiguracionModel.md)
  - [03_UsuarioModel.md](./04_Models/03_UsuarioModel.md)
  - [04_DetalleUsuarioModel.md](./04_Models/04_DetalleUsuarioModel.md)
  - [05_UsuarioRolModel.md](./04_Models/05_UsuarioRolModel.md)
  - [06_RecuperacionContrasenaModel.md](./04_Models/06_RecuperacionContrasenaModel.md)
  - [07_ProductoModel.md](./04_Models/07_ProductoModel.md)
  - [08_ListaModel.md](./04_Models/08_ListaModel.md)
  - [09_DetalleListaModel.md](./04_Models/09_DetalleListaModel.md)
  - [10_VerificacionCorreoModel.md](./04_Models/10_VerificacionCorreoModel.md)
- **Carpeta `05_Controllers/`**
  - `Ingreso/`:
    - [LoginController.md](./05_Controllers/Ingreso/LoginController.md)
    - [RegistroController.md](./05_Controllers/Ingreso/RegistroController.md)
    - [RecuperacionController.md](./05_Controllers/Ingreso/RecuperacionController.md)
    - [AdminLoginController.md](./05_Controllers/Ingreso/AdminLoginController.md)
    - [VerificacionCorreoController.md](./05_Controllers/Ingreso/VerificacionCorreoController.md)
  - `Navegacion/`:
    - [LandingPageController.md](./05_Controllers/Navegacion/LandingPageController.md)
    - [CatalogoController.md](./05_Controllers/Navegacion/CatalogoController.md)
    - [ListaController.md](./05_Controllers/Navegacion/ListaController.md)
    - [HistorialController.md](./05_Controllers/Navegacion/HistorialController.md)
    - [PanelController.md](./05_Controllers/Navegacion/PanelController.md)
  - `Administracion/`:
    - [ConfigAdminController.md](./05_Controllers/Administracion/ConfigAdminController.md)
    - [PedidosAdminController.md](./05_Controllers/Administracion/PedidosAdminController.md)
    - [ProductosAdminController.md](./05_Controllers/Administracion/ProductosAdminController.md)
    - [StaffAdminController.md](./05_Controllers/Administracion/StaffAdminController.md)
- **Carpeta `06_Views/`**
  - `Includes/`:
    - [Includes_Compartidos.md](./06_Views/Includes/Includes_Compartidos.md)
  - `Usuarios/`:
    - [Landing_index.md](./06_Views/Usuarios/Landing_index.md)
    - [Ingreso_login.md](./06_Views/Usuarios/Ingreso_login.md)
    - [Ingreso_registro.md](./06_Views/Usuarios/Ingreso_registro.md)
    - [Ingreso_recuperacion.md](./06_Views/Usuarios/Ingreso_recuperacion.md)
    - [Navegacion_productos.md](./06_Views/Usuarios/Navegacion_productos.md)
    - [Navegacion_producto.md](./06_Views/Usuarios/Navegacion_producto.md)
    - [Navegacion_lista.md](./06_Views/Usuarios/Navegacion_lista.md)
    - [Navegacion_historial_y_detalle.md](./06_Views/Usuarios/Navegacion_historial_y_detalle.md)
    - [Navegacion_perfil.md](./06_Views/Usuarios/Navegacion_perfil.md)
  - `Administracion/`:
    - [login.md](./06_Views/Administracion/login.md)
    - [lista_pedidos.md](./06_Views/Administracion/lista_pedidos.md)
    - [detalle_lista.md](./06_Views/Administracion/detalle_lista.md)
    - [lista_productos.md](./06_Views/Administracion/lista_productos.md)
    - [lista_usuarios.md](./06_Views/Administracion/lista_usuarios.md)

---

## Cronograma sugerido de 14 Días

| Día | Tema principal | Documentos a estudiar |
|---|---|---|
| **Día 1** | Raíz, `.htaccess`, `.env`, `Public/index.php` y `server.php` | [01_Raiz_y_Public.md](./01_Raiz_y_Public.md) |
| **Día 2** | Núcleo MVC: `Router`, `Database` (PDO), `MailHelper` y Composer | `02_Core_y_Librerias/*` |
| **Día 3** | Base de Datos: 15 tablas, DER, integridad referencial y seeds (`seed_admin.sql`, `seed_usuarios.sql`) | `03_Database/*` |
| **Día 4** | Modelos de Usuarios, Roles y Configuración | `01_...RolModel.md`, `02_ConfiguracionModel.md`, `03_UsuarioModel.md`, `04_DetalleUsuarioModel.md`, `05_UsuarioRolModel.md`, `06_RecuperacionContrasenaModel.md` |
| **Día 5** | Modelos de Catálogo y Pedidos | `07_ProductoModel.md`, `08_ListaModel.md`, `09_DetalleListaModel.md` |
| **Día 6** | Landing y Autenticación de Clientes + Cierre de sesión | `LandingPageController.md`, `LoginController.md`, `Landing_index.md`, `Ingreso_login.md`, `Includes_Compartidos.md` |
| **Día 7** | Registro público y Autoreactivación (`Persona` vs `Empresa`) | `RegistroController.md`, `Ingreso_registro.md` |
| **Día 8** | Recuperación de contraseña (código 6 dígitos, expiración, 5 intentos) | `RecuperacionController.md`, `Ingreso_recuperacion.md` |
| **Día 9** | Catálogo público, filtros y detalle de producto | `CatalogoController.md`, `Navegacion_productos.md`, `Navegacion_producto.md` |
| **Día 10** | Lista Actual (carrito en sesión, tope 100, Open Redirect guard, cierre) | `ListaController.md`, `Navegacion_lista.md` |
| **Día 11** | Historial, precios congelados y Reapertura de listas `Pendiente` | `HistorialController.md`, `Navegacion_historial_y_detalle.md` |
| **Día 12** | Perfil de Cliente vía AJAX y autogestión de baja lógica | `PanelController.md`, `Navegacion_perfil.md` |
| **Día 13** | Panel Staff: Login Admin, Control de Ingreso y Gestión de Pedidos | `AdminLoginController.md`, `ConfigAdminController.md`, `PedidosAdminController.md`, `login.md`, `lista_pedidos.md`, `detalle_lista.md` |
| **Día 14** | Gestión de Productos (imágenes/ofertas), Staff (ID 1 vs secundarios) y repaso general | `ProductosAdminController.md`, `StaffAdminController.md`, `lista_productos.md`, `lista_usuarios.md` + `Docs/CasosDeUso.md` |

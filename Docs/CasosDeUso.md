# DEFINICIÓN DE CASOS DE USO DE OUTLET VIRTUAL

## ACTORES:
* **Usuario / Cliente** (`Persona` o `Empresa`)
* **Vendedor** (Staff)
* **Personal de Secretaría** (`Secretario` - Staff)
* **Administrador** (Staff)

---

## 1. Actor: Usuario / Cliente (`Persona` o `Empresa`)

* Como **Usuario**, quiero poder registrarme eligiendo entre perfil **Persona** (Nombre, Apellido y CUIL) o **Empresa** (Razón Social y CUIT), verificando mi **correo electrónico** mediante un código temporal de 6 dígitos (vigencia de 15 minutos y máximo 5 intentos), indicando teléfono opcional y contraseña segura, siempre que el ingreso público se encuentre habilitado.
* Como **Usuario** dado de baja por cuenta propia, quiero poder reactivar mi cuenta volviendo a registrarme con mi CUIL/CUIT (verificando el correo electrónico) para recuperar mi acceso (no permitido si la baja fue realizada por un Administrador).
* Como **Usuario**, quiero iniciar sesión con mi CUIL/CUIT y contraseña (estando activo y con el ingreso público habilitado) para acceder al catálogo y a mis listas.
* Como **Usuario**, quiero solicitar la recuperación de mi contraseña mediante mi **correo electrónico**, recibiendo un código temporal de 6 dígitos (con vigencia de 15 minutos y máximo 5 intentos) para establecer una nueva clave, siempre que mi cuenta de cliente esté activa y el ingreso público esté habilitado (bloqueado por seguridad para cuentas de Staff).
* Como **Usuario**, quiero acceder a mi perfil para modificar mis datos personales o de empresa (incluido CUIL/CUIT y correo electrónico, validando el nuevo correo con código de 6 dígitos si cambia), cambiar mi contraseña (validando la actual) o darme de baja lógicamente cerrando mi sesión.
* Como **Usuario**, quiero navegar por la sección de **Ofertas** y por las **Categorías** del catálogo (visualizando productos *En Stock* y *Sin Stock*, sin ver los *Dados de Baja*) y consultar el detalle de cada artículo con su cálculo estimado según cantidad.
* Como **Usuario**, quiero agregar productos *En Stock* a mi **Lista Actual** (hasta 100 unidades por producto), modificar cantidades o eliminar artículos para ver el costo estimado antes de confirmar.
* Como **Usuario**, quiero cerrar y enviar mi lista para que quede registrada como `Pendiente` (con el precio congelado al momento del envío) y el local se contacte conmigo para concretar la venta.
* Como **Usuario**, quiero visualizar mi **Historial** de listas cerradas junto con su detalle de productos, precios y estado actual (`Pendiente`, `En Proceso`, `Finalizada`, `Rechazada`).
* Como **Usuario**, quiero poder **reabrir** una lista propia que aún esté `Pendiente` para editar sus artículos en la Lista Actual y guardar los cambios sobre la misma lista (o cancelar la edición sin perder la lista original).

---

## 2. Actor: Staff General (`Vendedor`, `Secretario`, `Administrador`)

* Como **Miembro del Staff**, quiero iniciar sesión desde el acceso exclusivo de administración con mi CUIL y contraseña (disponible incluso cuando el ingreso público está cerrado).
* Como **Miembro del Staff**, quiero visualizar, filtrar, buscar y exportar (Excel / Imprimir) el **listado de usuarios/clientes**, el **listado completo de productos** (incluidos los dados de baja) y el **listado de pedidos**, además de consultar el **detalle de cada lista** (datos del cliente, ítems, última modificación y exportación).
* Como **Miembro del Staff**, quiero poder editar mis **propios datos personales** y contraseña desde el listado de usuarios (sin alterar mi rol ni modificar a terceros, en el caso de Vendedor y Secretario).
* Como **Miembro del Staff**, quiero poder acceder a la tienda pública (*Ir al Outlet*) para navegar el catálogo y gestionar listas propias como usuario autenticado.

---

## 3. Actor: Vendedor (Gestión de Pedidos)

* Como **Vendedor**, cuento con las capacidades de consulta y autogestión del **Staff General**.
* Como **Vendedor**, quiero cambiar el estado de las listas (`Pendiente`, `En Proceso`, `Finalizada`, `Rechazada`) para organizar la atención a los clientes.
* Como **Vendedor**, quiero que al pasar una lista a `En Proceso` o `Finalizada` quede asignada a mi usuario, de modo que **otro vendedor** tenga bloqueada la edición de su estado y no se superponga el trabajo (volviendo a liberarse si pasa a `Pendiente` o `Rechazada`).
* **Restricciones:** No puedo crear, editar, dar de baja ni reactivar clientes, cuentas de staff o productos, ni cambiar mi rol o el estado del ingreso público.

---

## 4. Actor: Personal de Secretaría (`Secretario` - Gestión de Catálogo)

* Como **Secretario**, cuento con las capacidades de consulta y autogestión del **Staff General**.
* Como **Secretario**, quiero crear nuevos productos (validando código local único, categoría, unidad de venta, estado `En Stock` o `Sin Stock`, precio mayor a 0 e imagen opcional) y reactivar automáticamente un producto `Dado de Baja` si se vuelve a cargar con su mismo código local.
* Como **Secretario**, quiero editar productos existentes, configurar o quitar **ofertas** (porcentaje de descuento) y reemplazar su imagen manteniendo actualizado el catálogo.
* Como **Secretario**, quiero dar de baja lógicamente (`Dado de Baja`) y reactivar (`En Stock`) productos del catálogo.
* **Restricciones:** No puedo crear, editar ni dar de baja clientes o staff, no puedo cambiar el estado de las listas de pedidos ni controlar el cierre del ingreso público.

---

## 5. Actor: Administrador

* Como **Administrador**, cuento con todas las capacidades del **Staff General**, **Vendedor** y **Secretario**.
* Como **Administrador**, quiero modificar el estado de cualquier lista de pedido sin restricciones de bloqueo, pudiendo intervenir incluso en listas `En Proceso` o `Finalizada` asignadas a un vendedor.
* Como **Administrador**, quiero crear cuentas de clientes (`Persona`, `Empresa`) y de staff (`Vendedor`, `Secretario`), generando la contraseña inicial por defecto (`123456`) con notificación por correo electrónico para cuentas nuevas, o reactivando cuentas inactivas por CUIL/CUIT (restableciendo su contraseña a `123456`).
* Como **Administrador**, quiero editar datos, cambiar roles y actualizar contraseñas de usuarios, así como dar de baja lógicamente y reactivar cuentas, respetando las restricciones de jerarquía: no puedo darme de baja a mí mismo ni cambiar mi propio rol, no puedo promover cuentas a Administrador ni degradar/cambiar el rol de otro Administrador, y no puedo modificar ni reactivar la cuenta del Administrador Principal (ID 1).
* Como **Administrador Principal (ID 1)**, quiero tener control exclusivo para crear otros Administradores, promover o degradar cuentas al rol Administrador y editar mis propios datos y contraseña desde el panel (los demás administradores no pueden editar ningún dato del ID 1 ni cambiar su propio rol; el rol del ID 1 no puede modificarse).
* Como **Administrador**, quiero habilitar o deshabilitar el **ingreso público** del sitio web (Login de usuarios, Registro y Recuperación de contraseña) desde el panel como medida de seguridad ante ataques o mantenimiento, manteniendo activo el login de Staff.

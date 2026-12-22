# `App/Libraries/` — Composer y Dependencias Externas

La carpeta `App/Libraries/` centraliza la gestión de paquetes de PHP usando **Composer**.

---

## 1. Archivos que contiene
- **`composer.json`**: declara las dependencias directas del proyecto.
- **`composer.lock`**: fija las versiones exactas instaladas (incluyendo dependencias transitivas) para asegurar reproducibilidad entre máquinas.
- **`composer.phar`**: ejecutable portable de Composer incluido dentro del propio repositorio (permite ejecutar `php App/Libraries/composer.phar install` aunque Composer no esté instalado globalmente en el sistema).
- **`vendor/`**: carpeta generada por Composer donde se descargan las librerías y se genera `vendor/autoload.php` (cargado al principio de `Public/index.php`).

---

## 2. Dependencias directas (`composer.json`)

```json
{
    "require": {
        "vlucas/phpdotenv": "^5.8",
        "phpmailer/phpmailer": "^7.1"
    }
}
```

### A. `vlucas/phpdotenv` (versión fijada en `composer.lock`: `v5.8.0`)
- **Función en el proyecto**: leer el archivo `.env` ubicado en la raíz y cargar las variables de entorno en `$_ENV` y `$_SERVER`.
- **Dónde se usa**: principalmente en `Public/index.php` (`$dotenv->safeLoad()`), y además vuelve a invocarse en algunos controladores (`LandingPageController`, `LoginController`, `AdminLoginController`, etc.).
- **Dependencias transitivas registradas en `composer.lock`**:
  - `graham-campbell/result-type` (`v1.2.0`)
  - `phpoption/phpoption` (`1.10.0`)
  - `symfony/polyfill-ctype` (`v1.37.0`)
  - `symfony/polyfill-mbstring` (`v1.43.3`)
  - `symfony/polyfill-php80` (`v1.43.0`)

### B. `phpmailer/phpmailer` (versión fijada en `composer.lock`: `v7.1.1`)
- **Función en el proyecto**: envío autenticado de correos HTML vía SMTP con `STARTTLS`.
- **Dónde se usa**: exclusivamente en `App/Core/MailHelper.php` (notificación de alta de cuenta por Administrador y envío del código de 6 dígitos para recuperación de contraseña).

---

## 3. ¿Cómo funciona la autocarga (`autoload.php`)?
En `Public/index.php` se ejecuta:
```php
require_once __DIR__ . '/../App/Libraries/vendor/autoload.php';
```
Gracias al estándar **PSR-4** configurado por Composer (`Dotenv\\` y `PHPMailer\\PHPMailer\\`), PHP carga automáticamente las clases de estas librerías cuando se las instancia o importa con `use`, sin necesidad de hacer `require` manual de cada archivo dentro de `vendor/`.

En cambio, las clases propias del proyecto (`Router`, `Database`, `MailHelper`, modelos y controladores) **no usan namespaces ni autoload PSR-4**, por lo que se cargan explícitamente con `require_once` donde se necesitan.

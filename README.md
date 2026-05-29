
# INF781-Tarea4-MamaniJhonCalixto

## Implementación de Cloudflare Turnstile en Laravel 13

### Materia

INF781 – Seguridad de Software

### Autor

Jhon Calixto Mamani

### Descripción

Este proyecto consiste en la implementación de un mecanismo CAPTCHA alternativo utilizando Cloudflare Turnstile dentro de una aplicación desarrollada con Laravel 13. El objetivo es proteger un formulario público contra envíos automatizados por bots mediante la validación obligatoria del lado del servidor.

Cloudflare Turnstile fue seleccionado por ser una alternativa moderna a Google reCAPTCHA, enfocada en la privacidad del usuario, fácil integración y disponibilidad gratuita para proyectos académicos y personales.

---

# Requisitos Previos

Antes de ejecutar el proyecto es necesario contar con:

* PHP 8.5.6 o superior
* Composer 2.9.8 o superior
* PostgreSQL 18.4
* Node.js y npm
* Git
* Cuenta gratuita de Cloudflare para generar las claves de Turnstile

---

# Desarrollo del Proyecto

## 1. Creación del Proyecto Laravel

Se creó un proyecto Laravel utilizando Composer:

```bash
composer create-project laravel/laravel INF781-Tarea4-MamaniJhonCalixto
```

Posteriormente se verificó la instalación:

```bash
php artisan --version
```

Resultado obtenido:

```
Laravel Framework 13.12.0
```

---

## 2. Creación de la Base de Datos

Se creó una base de datos PostgreSQL para el proyecto:

```sql
CREATE DATABASE inf781_tarea4;
```

---

## 3. Configuración de PostgreSQL

Se modificó el archivo `.env` con los datos de conexión:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=inf781_tarea4
DB_USERNAME=postgres
DB_PASSWORD=
```

---

## 4. Ejecución de Migraciones

Se ejecutó el comando:

```bash
php artisan migrate
```

Las migraciones fueron ejecutadas correctamente y se crearon las tablas necesarias para la autenticación de usuarios.

---

## 5. Instalación de Laravel Breeze

Se instaló Breeze para disponer de autenticación básica mediante Blade.

Instalación:

```bash
composer require laravel/breeze --dev
```

Configuración:

```bash
php artisan breeze:install blade
```

Instalación de dependencias frontend:

```bash
npm install
npm run build
```

Migraciones finales:

```bash
php artisan migrate
```

---

## 6. Verificación de la Aplicación

Se inició el servidor local:

```bash
php artisan serve
```

Accediendo a:

```text
http://127.0.0.1:8000
```

Posteriormente se verificó el funcionamiento del formulario de registro en:

```text
http://127.0.0.1:8000/register
```

---

# Obtención de Claves Cloudflare Turnstile

1. Crear una cuenta gratuita en Cloudflare.
2. Acceder al panel de Turnstile.
3. Seleccionar **Add Widget**.
4. Configurar:

   * Widget Name: INF781-Tarea4-Mamani
   * Hostnames:

     * localhost
     * 127.0.0.1
   * Mode: Managed
5. Guardar la configuración.
6. Cloudflare generará:

   * Site Key
   * Secret Key
7. Configurar ambas claves en el archivo `.env`.

Documentación oficial:
https://developers.cloudflare.com/turnstile/


Por razones de seguridad estas claves no se almacenan en el repositorio y únicamente se configuran mediante variables de entorno.

---

## 8. Configuración Inicial de Turnstile

Se añadieron las siguientes variables al archivo `.env`:

```env
TURNSTILE_SITE_KEY=xxxxxxxxxxxxxxxx
TURNSTILE_SECRET_KEY=xxxxxxxxxxxxxxxx
```

También se creó el archivo:

```text
config/turnstile.php
```

para centralizar la configuración del mecanismo CAPTCHA.

## 9. Implementación de Cloudflare Turnstile

Para proteger el formulario de registro se integró Cloudflare Turnstile como mecanismo CAPTCHA alternativo.

### Configuración

Las claves del servicio fueron almacenadas exclusivamente en variables de entorno:

```env
TURNSTILE_SITE_KEY=xxxxxxxxxxxxxxxx
TURNSTILE_SECRET_KEY=xxxxxxxxxxxxxxxx
```

Se creó el archivo:

```text
config/turnstile.php
```

para centralizar el acceso a dichas variables.

### Regla de Validación Personalizada

Se creó una regla personalizada denominada:

```text
app/Rules/TurnstileRule.php
```

La responsabilidad de esta clase es verificar el token generado por Cloudflare contra el endpoint oficial de validación.

La validación se realiza enviando una petición HTTP al servicio:

```text
https://challenges.cloudflare.com/turnstile/v0/siteverify
```

Si Cloudflare devuelve una respuesta negativa, el registro es rechazado.

### Integración con el Formulario

El widget Turnstile fue incorporado en el formulario de registro de Breeze mediante el script oficial de Cloudflare.

Además, se añadió una validación obligatoria dentro del controlador de registro para impedir que usuarios o bots omitan el CAPTCHA modificando el HTML del navegador.

### Seguridad

La validación principal se realiza exclusivamente en el servidor, evitando depender de verificaciones realizadas únicamente en el navegador.

Este enfoque sigue el principio fundamental de seguridad estudiado en la asignatura: nunca confiar en los datos enviados por el cliente.

## Problema Encontrado Durante la Integración

Durante la integración inicial de Cloudflare Turnstile, el widget no se mostraba en el formulario de registro.

El navegador reportaba el siguiente error:

```text
Invalid input for parameter "sitekey", got ""
```

Después de realizar pruebas mediante Laravel Tinker:

```php
config('turnstile.site_key')
```

se comprobó que la configuración devolvía `null`.

La causa fue la ausencia del archivo:

```text
config/turnstile.php
```

Una vez creado correctamente:

```php
<?php

return [
    'site_key' => env('TURNSTILE_SITE_KEY'),
    'secret_key' => env('TURNSTILE_SECRET_KEY'),
];
```

Laravel pudo acceder a las variables de entorno y el widget comenzó a cargarse correctamente.

Esta etapa permitió verificar el funcionamiento de la configuración centralizada y comprender cómo Laravel expone valores definidos en el archivo `.env`.

## 10. Implementación de Pruebas PHPUnit

Con el fin de verificar el correcto funcionamiento del mecanismo Cloudflare Turnstile, se implementaron pruebas automatizadas utilizando PHPUnit.

Creación del Archivo de Pruebas

Se generó un nuevo archivo de pruebas mediante el comando:

```bash
php artisan make:test CaptchaAlternativeTest
```

Laravel creó automáticamente el archivo:

```bash
tests/Feature/CaptchaAlternativeTest.php
```

Inicialmente el archivo contenía únicamente una prueba de ejemplo generada por Laravel.

Configuración del Entorno de Pruebas

Durante la ejecución inicial de las pruebas se presentó el siguiente error:

could not find driver (Connection: sqlite, Database: :memory:)

La causa fue que PHPUnit estaba configurado para utilizar SQLite en memoria, mientras que el proyecto fue desarrollado utilizando PostgreSQL.

Para solucionar este problema se modificó el archivo:

phpunit.xml

reemplazando la configuración:

<env name="DB_CONNECTION" value="sqlite"/>
<env name="DB_DATABASE" value=":memory:"/>

por la configuración correspondiente a PostgreSQL utilizada en el proyecto.

Desarrollo de las Pruebas

# Se implementaron dos pruebas principales.

# Prueba 1: Rechazo de Registro sin CAPTCHA

Esta prueba verifica que el sistema rechace el registro cuando el usuario no proporciona el token generado por Cloudflare Turnstile.

Se envía una solicitud POST al formulario de registro sin incluir el campo:

cf-turnstile-response

El resultado esperado es que Laravel genere un error de validación y no permita la creación del usuario.

# Prueba 2: Registro Exitoso con CAPTCHA Válido

Esta prueba verifica que el sistema permita registrar usuarios cuando la validación de Cloudflare es exitosa.

Para evitar depender de servicios externos durante las pruebas, se utilizó:

Http::fake()

Esta funcionalidad permite simular la respuesta del endpoint oficial de Cloudflare:

https://challenges.cloudflare.com/turnstile/v0/siteverify

La respuesta simulada devuelve:

{
    "success": true
}

Posteriormente se verifica que:

El usuario sea registrado correctamente.
El usuario sea redirigido al dashboard.
El usuario exista en la base de datos.

# Ejecución de Pruebas Turnstile

Para ejecutar únicamente las pruebas relacionadas con Turnstile:

```bash
php artisan test --filter=CaptchaAlternativeTest
```

Resultado esperado:

```text
PASS Tests\Feature\CaptchaAlternativeTest

✓ registration is rejected without turnstile token
✓ registration is accepted with valid turnstile token

Tests: 2 passed
```

Las pruebas verifican tanto el rechazo de solicitudes sin CAPTCHA como la aceptación de solicitudes con una respuesta válida simulada de Cloudflare.


# Instalación del Proyecto

```bash
git clone https://github.com/TU-USUARIO/INF781-Tarea4-MamaniJhonCalixto.git

cd INF781-Tarea4-MamaniJhonCalixto

composer install

npm install

cp .env.example .env

php artisan key:generate

php artisan migrate

npm run build

php artisan serve
```

Configurar previamente PostgreSQL y las variables TURNSTILE_SITE_KEY y TURNSTILE_SECRET_KEY en el archivo `.env`.

# Licencia

Proyecto desarrollado únicamente con fines académicos para la materia INF781 – Seguridad de Software.

# Autor

Jhon Calixto Mamani
Universidad Autónoma Tomás Frías
Ingeniería Informática
2026
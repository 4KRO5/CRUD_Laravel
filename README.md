# CRUD de usuarios en Laravel 13

Este proyecto está basado en un fork de otro proyecto.
Proyecto Laravel 13 basado en el starter kit de Breeze, con autenticación de administrador y CRUD de usuarios.

## Tecnologías

- Laravel 13
- Laravel Breeze
- Laravel Boost
- Blade y Tailwind CSS
- MariaDB
- pnpm y Vite

## Instalación

```bash
composer install
pnpm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
```

## Configuración de base de datos

Configura MariaDB en el archivo `.env`:

```env
DB_CONNECTION=mariadb
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=crud_laravel
DB_USERNAME=root
DB_PASSWORD=
```

## Ejecutar el proyecto

En una terminal:

```bash
php artisan serve
```

En otra terminal:

```bash
pnpm run dev
```

Luego abre:

```text
http://127.0.0.1:8000/login
```

## Usuario administrador

El seeder crea un administrador inicial:

```text
Correo: admin@example.com
Contraseña: Admin12345!
```

## Funcionalidad

- Inicio de sesión de administrador.
- CRUD de usuarios.
- Roles `admin` y `user`.
- Validaciones con FormRequest.
- Middleware de administrador.
- Policies para autorización.
- Paginación y filtros en listado de usuarios.
- Logs estructurados.

El registro público está deshabilitado. Los usuarios se crean desde el panel:

```text
/admin/users
```

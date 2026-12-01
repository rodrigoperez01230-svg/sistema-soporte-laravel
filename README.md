# Sistema de Gestión de Solicitudes de Soporte Técnico

Aplicación web desarrollada en **Laravel** para que estudiantes y docentes registren
solicitudes de soporte técnico, y para que un administrador gestione todas las
solicitudes del sistema.

## Funcionalidades

- Registro de usuarios, inicio y cierre de sesión con validación de credenciales.
- CRUD completo de solicitudes propias (título, descripción, categoría, prioridad y estado).
- Panel administrativo con todas las solicitudes, filtro por estado y contadores.
- Cambio de estado por parte del administrador.
- Protección de rutas por autenticación y por rol mediante middleware.
- Verificación de propiedad en el servidor: un usuario no puede editar ni eliminar solicitudes ajenas aunque manipule la URL.

## Requisitos

- PHP 8.3 o superior
- Composer
- SQLite (por defecto) o MySQL

## Instalación

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

La aplicación queda disponible en `http://127.0.0.1:8000`.

Si el archivo `database/database.sqlite` no existe, `php artisan migrate` ofrecerá
crearlo. También puedes crearlo antes a mano:

```bash
# Linux / macOS
touch database/database.sqlite
```

```powershell
# Windows
New-Item database/database.sqlite -ItemType File -Force
```

La interfaz usa una hoja de estilos propia en `public/css/app.css`, por lo que
**no es necesario ejecutar `npm install` ni `npm run build`** para probarla.

## Ejecución local en Windows (Herd Lite)

El PHP de Herd Lite cargado con su `php.ini` por defecto aborta con
`Fatal Error Cannot create mutex (error 5)` cuando se ejecuta dentro de un
entorno restringido. La solución aplicada fue arrancar PHP con una configuración
mínima propia (`php-runtime.ini`), porque todas las extensiones necesarias
(pdo_sqlite, mbstring, openssl, fileinfo, curl, zip) ya vienen compiladas
estáticamente en ese binario.

```powershell
$php = "$env:USERPROFILE\.config\herd-lite\bin\php.exe"
$env:PHPRC = "$PWD\php-runtime.ini"   # el servidor hijo hereda la configuración
& $php -c "$PWD\php-runtime.ini" artisan migrate --seed
& $php -c "$PWD\php-runtime.ini" artisan serve --host=127.0.0.1 --port=8000
```

`PHPRC` es imprescindible: `artisan serve` lanza un proceso `php -S` hijo que
no hereda el parámetro `-c` y volvería a fallar con el mismo error.

## Estado verificado

| Prueba | Resultado |
| --- | --- |
| `php artisan migrate --seed` | 5 migraciones aplicadas, 3 cuentas demo y 6 solicitudes |
| `php artisan route:list` | 16 rutas resueltas sin errores |
| Registro / login / logout | Sesión creada y destruida correctamente |
| CRUD del usuario | Crear, ver, editar y eliminar solicitud propia |
| Panel administrativo | Contadores, filtro por estado y cambio de estado |
| Solicitud ajena por URL | HTTP 403 (policy `SupportTicketPolicy`) |
| Panel admin como usuario normal | HTTP 403 (middleware `admin`) |
| Invitado en rutas protegidas | Redirección a `/login` |
## Credenciales de acceso

| Rol | Correo | Contraseña |
| --- | --- | --- |
| Administrador | `admin@soporte.test` | `password` |
| Docente (usuario) | `docente@soporte.test` | `password` |
| Estudiante (usuario) | `estudiante@soporte.test` | `password` |

Las cuentas y las solicitudes de ejemplo se crean con `php artisan migrate --seed`
o `php artisan db:seed`.

## Estructura principal

| Elemento | Ubicación |
| --- | --- |
| Rutas web | `routes/web.php` |
| Modelos | `app/Models/User.php`, `app/Models/SupportTicket.php` |
| Controladores | `app/Http/Controllers/TicketController.php`, `app/Http/Controllers/Admin/TicketController.php`, `app/Http/Controllers/Auth/` |
| Middleware de rol | `app/Http/Middleware/EnsureUserIsAdmin.php` (alias `admin`) |
| Política de acceso | `app/Policies/SupportTicketPolicy.php` |
| Migraciones | `database/migrations/` |
| Vistas Blade | `resources/views/` |
| Datos de prueba | `database/seeders/DatabaseSeeder.php` |

## Rutas

| Método | URI | Descripción | Acceso |
| --- | --- | --- | --- |
| GET | `/` | Página de inicio | Público |
| GET/POST | `/register` | Registro de usuario | Invitado |
| GET/POST | `/login` | Inicio de sesión | Invitado |
| POST | `/logout` | Cierre de sesión | Autenticado |
| GET | `/tickets` | Listado de solicitudes propias | Autenticado |
| GET | `/tickets/create` | Formulario de nueva solicitud | Autenticado |
| POST | `/tickets` | Guardar solicitud | Autenticado |
| GET | `/tickets/{ticket}` | Detalle de solicitud propia | Autenticado (propietario o admin) |
| GET | `/tickets/{ticket}/edit` | Editar solicitud propia | Propietario |
| PUT/PATCH | `/tickets/{ticket}` | Actualizar solicitud propia | Propietario |
| DELETE | `/tickets/{ticket}` | Eliminar solicitud propia | Propietario |
| GET | `/admin/tickets` | Panel administrativo | Rol admin |
| GET | `/admin/tickets/{ticket}` | Detalle de cualquier solicitud | Rol admin |
| PATCH | `/admin/tickets/{ticket}/status` | Cambiar estado | Rol admin |

## Modelo de datos

**users**: `id`, `name`, `email`, `password`, `role` (`admin`/`user`), timestamps.

**support_tickets**: `id`, `user_id` (FK → `users.id`), `title`, `description`,
`category`, `priority`, `status`, timestamps.

Relaciones: un usuario tiene muchas solicitudes (`hasMany`); una solicitud
pertenece a un usuario (`belongsTo`).

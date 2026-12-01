# K-Share

Web para publicar, intercambiar y buscar photocards de K-pop. El chat sirve para acordar pagos y envíos entre coleccionistas; la web no procesa esos pagos ni organiza los envíos.

## Arrancar en local

Abre PowerShell en la carpeta que contiene `artisan` y `package.json` y enciende MySQL en XAMPP. La base de datos local se llama `kshare`.

Si ya tienes el proyecto instalado, ejecuta `php artisan serve` y, en otra terminal, `npm.cmd run dev`. Abre [K-Share en local](http://127.0.0.1:8000).

Para preparar una copia nueva:

1. Ejecuta `composer install` y `npm.cmd install`.
2. Crea el archivo `.env` a partir de `.env.example`. Configura la conexión a MySQL y ejecuta `php artisan key:generate` solo en la copia nueva.
3. Ejecuta `php artisan migrate` para crear las tablas y `php artisan storage:link` para que se vean las fotos subidas.

En Contacto solo aparece un correo de soporte si configuras `SUPPORT_EMAIL` en `.env`.

## Dónde está cada cosa

- `routes/web.php`: rutas de navegación y acciones de formularios.
- `app/Http/Controllers`: controladores de inicio, anuncios, intercambios, mensajes, favoritos y perfil.
- `resources/views`: plantillas Blade. Las secciones están en carpetas como `inicio`, `anuncios`, `intercambios`, `mensajes` y `perfil`.
- `resources/css/app.css`: fuente, colores y estilos compartidos, incluida la clase `boton-accion`.
- `lang/es`: mensajes de validación y paginación en español.
- `tests/Feature`: pruebas de los recorridos principales.

Ejecuta `php artisan test` para lanzar las pruebas con SQLite en memoria. `npm.cmd run build` compila los estilos y el JavaScript.

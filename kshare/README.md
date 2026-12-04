# K-Share

Web para publicar, intercambiar y buscar photocards de K-pop. El chat sirve para acordar pagos y envíos entre coleccionistas; la web no procesa esos pagos ni organiza los envíos.

Para un servidor público, consulta la [guía de publicación](docs/publicacion.md). El Docker local no es el que se expone a Internet.

## Arrancar con Docker

Abre Docker Desktop. En PowerShell, desde la carpeta que contiene `compose.yaml`, ejecuta:

```powershell
docker compose up -d --build --wait
```

Abre [K-Share en Docker](http://127.0.0.1:8090). Docker instala las dependencias, compila los estilos, arranca MariaDB y aplica las migraciones. No necesitas XAMPP, PHP, Composer ni Node instalados en Windows para esta opción.

- `docker compose down` detiene K-Share sin borrar la base ni las fotos. No añadas `-v` si quieres conservarlas.
- Tras cambiar el código, repite el comando de arranque para reconstruir la aplicación.
- Si el puerto está ocupado, elige otro en PowerShell con `$env:KSHARE_PORT = '8091'` antes de arrancar.
- `docker compose exec app php artisan test` ejecuta las pruebas con SQLite en memoria.
- Para activar Telegram, copia `.env.docker.example` como `.env.docker`, configura el bot y vuelve a arrancar. Usa el ID de la cuenta administradora **de la base Docker**.

La base de Docker empieza vacía. No importa ni modifica tu base de XAMPP.

## Arrancar sin Docker

Abre PowerShell en la carpeta que contiene `artisan` y `package.json` y enciende MySQL en XAMPP. La base de datos local se llama `kshare`.

Si ya tienes el proyecto instalado, ejecuta `php artisan serve` y, en otra terminal, `npm.cmd run dev`. Abre [K-Share en local](http://127.0.0.1:8000).

Para preparar una copia nueva:

1. Ejecuta `composer install` y `npm.cmd install`.
2. Crea el archivo `.env` a partir de `.env.example`. Configura la conexión a MySQL y ejecuta `php artisan key:generate` solo en la copia nueva.
3. Ejecuta `php artisan migrate` para crear las tablas y `php artisan storage:link` para que se vean las fotos subidas.

En Contacto solo aparece un correo de soporte si configuras `SUPPORT_EMAIL` en `.env`.

### Chat de soporte

- `SUPPORT_ADMIN_USER_ID`: ID de tu cuenta de K-Share en la tabla `users`. Recibirás y responderás las consultas desde **Mensajes**.
- `SUPPORT_TELEGRAM_BOT_TOKEN`: token del bot que creas con `@BotFather`. Guárdalo solo en tu `.env`; no lo compartas ni lo subas a Git.
- `SUPPORT_TELEGRAM_CHAT_ID`: ID numérico del chat que recibirá los avisos. Abre tu bot en Telegram y pulsa **Iniciar** antes de probar el envío.

Telegram solo recibe «Nueva consulta en K-Share», sin datos de la persona ni texto del chat. Las consultas quedan guardadas aunque Telegram no pueda enviar el aviso. El chat no necesita SMTP.

### Recuperar contraseña

En **Iniciar sesión** se puede solicitar un enlace al correo de la cuenta. Cada enlace dura 60 minutos y solo se puede usar una vez. Para entregar los correos, configura un proveedor SMTP en `.env.docker` (o en `.env` si no usas Docker), siguiendo las variables del archivo de ejemplo. Con `MAIL_MAILER=log`, K-Share no genera enlaces de recuperación ni los escribe en los registros. Tras actualizar `.env.docker`, ejecuta `docker compose up -d --wait`.

Para obtener los dos IDs en Docker:

1. Crea tu bot con `/newbot` en BotFather. Abre tu nuevo bot, pulsa **Iniciar** y envíale `kshare` por privado.
2. Pon el token en `.env.docker` y ejecuta `docker compose up -d --build --wait`.
3. Ejecuta `docker compose exec app php artisan soporte:telegram TU_USUARIO`. Copia los dos IDs que muestra a `.env.docker`.
4. Aplica la configuración con `docker compose up -d --wait` y prueba el bot con `docker compose exec app php artisan soporte:telegram TU_USUARIO --probar`.

Usa una segunda cuenta de K-Share para escribir desde el botón **Ayuda**. Las consultas se responden desde **Mensajes** con tu cuenta administradora.

## Dónde está cada cosa

- `routes/web.php`: rutas de navegación y acciones de formularios.
- `app/Http/Controllers`: controladores de inicio, anuncios, intercambios, mensajes, favoritos y perfil.
- `resources/views`: plantillas Blade. Las secciones están en carpetas como `inicio`, `anuncios`, `intercambios`, `mensajes` y `perfil`.
- `resources/css/app.css`: fuente, colores y estilos compartidos, incluida la clase `boton-accion`.
- `lang/es`: mensajes de validación y paginación en español.
- `tests/Feature`: pruebas de los recorridos principales.

Ejecuta `php artisan test` para lanzar las pruebas con SQLite en memoria. `npm.cmd run build` compila los estilos y el JavaScript.

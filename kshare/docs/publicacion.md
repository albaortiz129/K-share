# Publicar K-Share

## Servidor y dominio

El despliegue usa una máquina Linux con Docker Compose, tres servicios (Caddy, Laravel con PHP-FPM y MariaDB) y almacenamiento persistente. El Docker local sigue separado. Empieza con una base nueva: no subas la base, las fotos ni los archivos de configuración de tu ordenador al repositorio.

- Instala las actualizaciones del servidor y usa SSH con clave. Restringe SSH a tu IP cuando puedas; no publiques los puertos de MariaDB ni PHP-FPM.
- Apunta el DNS de tu dominio o subdominio a la IP pública del servidor. Abre 80 y 443 solo para la entrada web. Caddy solicita y renueva el certificado HTTPS cuando el DNS y los puertos están listos.
- Prepara `.env.production` siguiendo `.env.production.example`. Configura `KSHARE_DOMINIO` sin `https://` ni barra, una clave de aplicación exclusiva y una contraseña aleatoria para MariaDB. El archivo debe tener permisos `600` en el servidor.
- Para generar el valor de `APP_KEY`, usa `printf 'base64:%s\n' "$(openssl rand -base64 32)"`. Para la contraseña de MariaDB, usa `openssl rand -hex 32`. No publiques esos valores ni el token de Telegram. Conserva la clave de aplicación en una copia protegida.

## Arrancar y probar

```bash
docker compose --env-file .env.production -f compose.production.yaml up -d --build --wait
```

Consulta la web por HTTPS. El registro público viene cerrado. Puedes crear una cuenta de prueba o tu cuenta de soporte desde la consola del servidor, sin abrir el registro:

```bash
docker compose --env-file .env.production -f compose.production.yaml exec app php artisan cuentas:crear TU_USUARIO
```

El comando pide la contraseña de forma interactiva. Usa el ID que devuelve para `SUPPORT_ADMIN_USER_ID`; es el de la base nueva. Configura Telegram y el correo de soporte por separado. Para recuperar contraseñas, prueba con un correo real después de activar SMTP. Al cambiar las variables, vuelve a ejecutar el comando de arranque.

## Correo de recuperación

El remitente previsto es `kshare.support@gmail.com`. El mensaje se envía al correo registrado del usuario con un enlace temporal de un solo uso, nunca con la contraseña.

1. En esa cuenta, activa la [verificación en dos pasos](https://support.google.com/accounts/answer/185839?hl=es) y crea una [contraseña de aplicación](https://support.google.com/accounts/answer/185833?hl=es) para K-Share.
2. En `.env.production`, toma los ajustes de correo de `.env.production.example`, cambia a `MAIL_MAILER=smtp` y coloca la clave de aplicación sin espacios en `MAIL_PASSWORD`. Para probar en Docker local, configura el bloque equivalente en `.env.docker`. No uses la contraseña normal de Gmail ni compartas la clave.
3. Vuelve a ejecutar el comando de arranque del entorno correspondiente. Entra en «¿Has olvidado tu contraseña?» con una cuenta de prueba y confirma que recibe el enlace y puede usarlo.

## Antes de aceptar registros públicos

- Prueba con dos cuentas: publicar y cambiar una foto, guardar un favorito, abrir y cerrar un intercambio, responder por chat y recibir el aviso de Telegram.
- Configura un proveedor de correo y confirma que se entregan los enlaces de recuperación. El correo de confirmación de cuenta no está implementado.
- Completa el aviso de privacidad con la identidad y el contacto reales de quien gestiona K-Share, qué datos recoge y cómo se pueden ejercer los derechos. Consulta la [orientación de la AEPD](https://www.aepd.es/derechos-y-deberes/cumplimiento-de-las-obligaciones) si operas desde España.
- Define cómo atenderás abusos, anuncios fraudulentos y solicitudes sobre datos. K-Share aún no tiene botones para denunciar o bloquear usuarios. Empieza con una beta cerrada mientras resuelves este punto.
- Realiza una copia y prueba a restaurarla en un entorno separado. Programa copias periódicas y conserva una copia protegida fuera de la máquina.

Cuando hayas completado esas comprobaciones, `KSHARE_REGISTRO_ABIERTO=true` habilita los registros. No activa funciones de moderación ni verificación de correo.

## Copias

Desde el servidor, ejecuta `sh docker/respaldar.sh` en un momento sin subidas ni cambios de datos. El script guarda el SQL y las fotos en una nueva carpeta de `respaldos` y solo deja la marca `COMPLETO` si los dos archivos se generaron. Las copias contienen datos privados: no las subas al repositorio ni las dejes en el directorio web. Protege y respalda también `.env.production` por separado.

Para recuperar el servicio tras perder la máquina, prepara una base de destino vacía, restaura el SQL con el cliente de MariaDB y extrae `fotos.tar.gz` en el volumen de la aplicación, bajo `storage/app/public`. Usa la misma `APP_KEY`. Haz primero la restauración en una instancia de prueba para no sobrescribir la base activa.

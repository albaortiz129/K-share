#!/bin/sh
set -eu

archivo_clave=storage/app/private/docker.env

# La clave queda en el volumen privado, nunca en la imagen de Docker.
if [ -z "${APP_KEY:-}" ] && [ ! -s "$archivo_clave" ]; then
    clave=$(php artisan key:generate --show --no-ansi)
    test -n "$clave"
    (
        umask 077
        printf 'APP_KEY=%s\n' "$clave" > "$archivo_clave.tmp"
        mv "$archivo_clave.tmp" "$archivo_clave"
    )
fi

# Compose espera a MariaDB antes de aplicar migraciones pendientes.
php artisan migrate --force --no-interaction
exec "$@"

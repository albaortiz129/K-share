#!/bin/sh
set -eu
umask 077

cd "$(dirname "$0")/.."
mkdir -p respaldos
destino=$(mktemp -d "respaldos/kshare-$(date -u +%Y%m%d-%H%M%S)-XXXXXX")

# No se incluye la clave de la aplicacion ni la configuracion SMTP en la copia.
docker compose --env-file .env.production -f compose.production.yaml exec -T base sh -c '
    export MYSQL_PWD="$MARIADB_PASSWORD"
    exec mariadb-dump --user="$MARIADB_USER" --single-transaction --quick --skip-lock-tables "$MARIADB_DATABASE"
' > "$destino/base.sql"

docker compose --env-file .env.production -f compose.production.yaml exec -T app \
    tar -czf - -C /app/storage/app/public . > "$destino/fotos.tar.gz"

touch "$destino/COMPLETO"
printf 'Copia terminada: %s\n' "$destino"

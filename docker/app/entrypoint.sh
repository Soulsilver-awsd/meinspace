#!/bin/sh
set -e
cd /var/www/html

# Sin bind mount en producción no hay .env en la imagen: se crea desde el ejemplo.
[ -f .env ] || cp .env.example .env

# APP_KEY inyectada vacía (env_file) gana sobre el archivo: generarla y exportarla.
if [ -z "${APP_KEY:-}" ]; then
  APP_KEY="$(php artisan key:generate --show)"
  export APP_KEY
  sed -i "s|^APP_KEY=.*|APP_KEY=${APP_KEY}|" .env || true
fi

mkdir -p storage/framework/{sessions,views,cache} storage/logs bootstrap/cache

if [ "${RUN_MIGRATIONS:-false}" = "true" ]; then
  echo "entrypoint: ejecutando migraciones..."
  tries=0
  until php artisan migrate --force; do
    tries=$((tries + 1))
    if [ "$tries" -ge 30 ]; then
      echo "entrypoint: la BD no respondió tras 30 intentos; se aborta." >&2
      exit 1
    fi
    echo "entrypoint: esperando a la BD (intento ${tries}/30)..."
    sleep 2
  done
fi

exec "$@"

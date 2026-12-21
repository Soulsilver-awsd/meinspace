#!/bin/sh
set -e
cd /var/www/html

# Sin bind mount en producción no hay .env en la imagen. Y el SAPI web
# integrado de PHP no ve las variables del proceso (solo el CLI), así que
# el .env del contenedor se genera desde el entorno inyectado por env_file.
if [ -z "${APP_KEY:-}" ]; then
  APP_KEY="$(php artisan key:generate --show)"
  export APP_KEY
fi

php -r '
$prefixes = ["APP_", "DB_", "LOG_", "SESSION_", "QUEUE_", "CACHE_", "REDIS_", "MAIL_", "MINIO_", "FILESYSTEM_", "BROADCAST_", "BCRYPT_", "AWS_"];
$lines = [];
foreach (getenv() as $key => $value) {
    foreach ($prefixes as $prefix) {
        if (str_starts_with($key, $prefix)) {
            $lines[] = $key . "=\"" . addcslashes((string) $value, "\\\"$") . "\"";
            break;
        }
    }
}
file_put_contents(".env", implode("\n", $lines) . "\n");
'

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

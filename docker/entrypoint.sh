#!/bin/sh
set -e

APP_DIR="${APP_DIR:-/var/www/html/vapi}"
cd "$APP_DIR"

# Bind-mount hides image vendor; install when missing or lockfile changed.
if [ -f composer.json ]; then
  if [ ! -f vendor/autoload.php ] || { [ -f composer.lock ] && [ composer.lock -nt vendor/autoload.php ]; }; then
    echo "[vapi] installing Composer dependencies..."
    composer install --no-interaction --prefer-dist --optimize-autoloader
  fi
fi

echo "[vapi] waiting for database ${DB_HOST:-db}:${DB_PORT:-3306}..."
i=0
until php -r "try { new PDO('mysql:host=' . getenv('DB_HOST') . ';port=' . (getenv('DB_PORT') ?: '3306'), getenv('DB_USERNAME'), getenv('DB_PASSWORD')); exit(0);} catch (Exception \$e) { exit(1);}" 2>/dev/null; do
  i=$((i + 1))
  if [ "$i" -gt 60 ]; then
    echo "[vapi] database not ready after 60s" >&2
    exit 1
  fi
  sleep 1
done
echo "[vapi] database is up"

if [ ! -f .env ]; then
  echo "[vapi] creating .env from .env.example"
  cp .env.example .env
fi

# Prefer container env over file for DB_* when set (Docker Compose).
# Ensure APP_KEY exists.
if ! grep -q '^APP_KEY=base64:' .env 2>/dev/null; then
  echo "[vapi] generating APP_KEY"
  php artisan key:generate --force --no-interaction || true
fi

# Clear stale config from image builds that baked empty env.
php artisan config:clear --no-interaction 2>/dev/null || true
php artisan cache:clear --no-interaction 2>/dev/null || true

# SSRF lab flag (idempotent)
if [ ! -f /flag.txt ]; then
  echo "flag{ssrf_e0pgt3az9zeqdd4fhatc}" > /flag.txt
fi

HOST="${APP_SERVE_HOST:-0.0.0.0}"
PORT="${SERVER_PORT:-80}"
echo "[vapi] starting on ${HOST}:${PORT}"
exec php artisan serve --host="$HOST" --port="$PORT"

#!/bin/bash
set -e

# ---------------------------------------------------------------------------
# Listen on the port the platform assigns (Railway/Render inject $PORT)
# ---------------------------------------------------------------------------
PORT="${PORT:-80}"
sed -ri "s/^Listen .*/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

# ---------------------------------------------------------------------------
# Railway's MySQL plugin exposes MYSQL* variables — map them to Laravel's DB_*
# so the database works without configuring anything by hand.
# ---------------------------------------------------------------------------
export DB_CONNECTION="${DB_CONNECTION:-mysql}"
export DB_HOST="${DB_HOST:-${MYSQLHOST:-${RAILWAY_PRIVATE_DOMAIN}}}"
export DB_PORT="${DB_PORT:-${MYSQLPORT:-3306}}"
export DB_DATABASE="${DB_DATABASE:-${MYSQLDATABASE:-railway}}"
export DB_USERNAME="${DB_USERNAME:-${MYSQLUSER:-root}}"
export DB_PASSWORD="${DB_PASSWORD:-${MYSQLPASSWORD:-}}"

# Certificate QR codes embed APP_URL, so it must match the live domain
if [ -z "${APP_URL}" ] && [ -n "${RAILWAY_PUBLIC_DOMAIN}" ]; then
    export APP_URL="https://${RAILWAY_PUBLIC_DOMAIN}"
fi

if [ -z "${APP_KEY}" ]; then
    echo "WARNING: APP_KEY is not set. Generating a temporary key."
    echo "         Set APP_KEY in the platform's variables, otherwise every"
    echo "         restart logs all users out."
    export APP_KEY="base64:$(head -c 32 /dev/urandom | base64)"
fi

echo "Booting SkillUp Training & Development  |  db=${DB_HOST}:${DB_PORT}/${DB_DATABASE}  url=${APP_URL:-unset}"

# ---------------------------------------------------------------------------
# Database
# ---------------------------------------------------------------------------
php artisan migrate --force || echo "Migration failed — check the database credentials."

# Seed demo data once, only when explicitly requested (set SEED_DATABASE=true)
if [ "${SEED_DATABASE}" = "true" ]; then
    echo "SEED_DATABASE=true — seeding demo content."
    php artisan db:seed --force || echo "Seeding skipped (data probably already present)."
fi

# ---------------------------------------------------------------------------
# Caches (built after the environment is fully resolved)
# ---------------------------------------------------------------------------
php artisan config:cache
php artisan route:cache
php artisan view:cache

exec "$@"

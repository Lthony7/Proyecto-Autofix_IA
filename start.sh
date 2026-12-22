#!/usr/bin/env bash
set -e

echo ">>> Preparando esquema de base de datos..."
php artisan db:schema:prepare --ansi || true

echo ">>> Ejecutando migraciones..."
php artisan migrate --force --ansi || true

echo ">>> Iniciando Laravel Octane (Roadrunner) en puerto ${PORT:-8000}..."
export RR_HTTP_ADDRESS="0.0.0.0:${PORT:-8000}"
exec php artisan octane:start --host=0.0.0.0 --port="${PORT:-8000}"

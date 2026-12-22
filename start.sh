#!/usr/bin/env bash
set -e

echo ">>> Iniciando Laravel Octane (Roadrunner) en puerto ${PORT:-8000}..."
export RR_HTTP_ADDRESS="0.0.0.0:${PORT:-8000}"
exec php artisan octane:start --host=0.0.0.0 --port="${PORT:-8000}"

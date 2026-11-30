#!/bin/sh
set -e

# Instala dependências PHP
composer install

# Gera a APP_KEY
if ! grep -qE '^APP_KEY=.+' .env; then
  echo "Gerando APP_KEY..."
  php artisan key:generate
else
  echo "APP_KEY já definida, mantendo."
fi

# Clear configurations to avoid caching issues in development
echo "Clearing configurations..."
php artisan config:clear
php artisan route:clear
php artisan view:clear

echo "Rodando migrations..."
php artisan migrate

echo "🔁 Iniciando Supervisor"
exec supervisord -c /usr/local/supervisord.conf

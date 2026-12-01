#!/bin/sh
set -e

PORT="${PORT:-8080}"
sed -i "s/Listen 80/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

cd /var/www/html

php artisan config:cache
php artisan route:cache
php artisan view:cache

if [ "${RUN_MIGRATIONS:-true}" = "true" ]; then
    php artisan migrate --force
fi

if [ "${RUN_PACKAGE_SEEDER:-false}" = "true" ]; then
    php artisan db:seed --class=PackageSeeder --force
fi

if [ "${RUN_PROJECT_SEEDER:-false}" = "true" ]; then
    php artisan db:seed --class=ProjectSeeder --force
fi

if [ "${RUN_FAQ_SEEDER:-false}" = "true" ]; then
    php artisan db:seed --class=FaqSeeder --force
fi

exec "$@"

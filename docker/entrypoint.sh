#!/bin/sh
set -e

cd /var/www/html

# Port dynamique fourni par Render/Railway (variable $PORT, 80 par défaut)
PORT_TO_LISTEN="${PORT:-80}"
sed -i "s/listen 80;/listen ${PORT_TO_LISTEN};/g" /etc/nginx/nginx.conf

# Fichier SQLite si aucune base externe n'est configurée
if [ "$DB_CONNECTION" = "sqlite" ] || [ -z "$DB_CONNECTION" ]; then
    mkdir -p database
    touch database/database.sqlite
fi

# Migrations puis contenu du portfolio (projets, compétences, parcours).
# Le DatabaseSeeder n'est pas lancé : il crée un utilisateur de test inutile en production.
php artisan migrate --force
php artisan db:seed --class=ProjectSeeder --force
php artisan db:seed --class=SkillSeeder --force
php artisan db:seed --class=JourneySeeder --force

# Caches de production
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Les commandes ci-dessus tournent en root : rendre storage/cache à PHP-FPM (www-data)
chown -R www-data:www-data storage bootstrap/cache database

php-fpm -D

exec nginx -g 'daemon off;'

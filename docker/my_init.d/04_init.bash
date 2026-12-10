#!/usr/bin/env bash

cd /var/www/current

echo "init application"

DB_HOST=$(php -r 'echo parse_url(getenv("DATABASE_URL"), PHP_URL_HOST);')
DB_PORT=$(php -r 'echo parse_url(getenv("DATABASE_URL"), PHP_URL_PORT);')

wait-for-it $DB_HOST:$DB_PORT

bin/console doctrine:migrations:migrate -n --all-or-nothing
if [ "$FIXTURES" = "true" ]; then
    echo "load fixtures"
    bin/console doctrine:fixtures:load -n
fi
bin/console enhavo:init
chown www-data:www-data -R var

#!/bin/sh
set -e

PORT="${PORT:-80}"
sed -ri "s/Listen [0-9]+/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

if [ "${AUTO_IMPORT_SQL:-false}" = "true" ]; then
    php /usr/local/bin/init_db.php || echo "Warning: AUTO_IMPORT_SQL failed; verify DB settings."
fi

exec apache2-foreground

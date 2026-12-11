FROM php:8.2-apache

RUN docker-php-ext-install mysqli && docker-php-ext-enable mysqli \
    && a2enmod rewrite

WORKDIR /var/www/html

COPY . /var/www/html/
COPY docker/init_db.php /usr/local/bin/init_db.php
COPY docker/docker-entrypoint.sh /usr/local/bin/docker-entrypoint.sh

RUN sed -i 's/\r$//' /usr/local/bin/docker-entrypoint.sh \
    && chmod +x /usr/local/bin/docker-entrypoint.sh \
    && rm -rf /var/www/html/docker /var/www/html/Dockerfile /var/www/html/docker-compose.yml \
    && mkdir -p /var/www/html/uploads/avatars /var/www/html/assets/images/food \
    && chown -R www-data:www-data /var/www/html/images /var/www/html/uploads /var/www/html/assets/images

EXPOSE 80

ENTRYPOINT ["/usr/local/bin/docker-entrypoint.sh"]

# Local development image for jurobrix: PHP 8.3 + Apache.
# The site code is NOT copied in; docker-compose.yml mounts the repo folder
# into /var/www/html so edits show up immediately.
FROM php:8.3-apache

RUN apt-get update \
 && apt-get install -y --no-install-recommends libpng-dev libjpeg-dev libfreetype6-dev openssl \
 && docker-php-ext-configure gd --with-freetype --with-jpeg \
 && docker-php-ext-install -j"$(nproc)" gd mysqli pdo_mysql \
 && a2enmod rewrite headers \
 && rm -rf /var/lib/apt/lists/*

COPY docker/apache.conf /etc/apache2/conf-available/jurobrix.conf
RUN a2enconf jurobrix

COPY docker/php.ini /usr/local/etc/php/conf.d/zz-jurobrix.ini

# Strip Windows line endings just in case, so the script always runs.
COPY docker/entrypoint.sh /usr/local/bin/jurobrix-entrypoint
RUN sed -i 's/\r$//' /usr/local/bin/jurobrix-entrypoint && chmod +x /usr/local/bin/jurobrix-entrypoint

WORKDIR /var/www/html
ENTRYPOINT ["jurobrix-entrypoint"]
CMD ["apache2-foreground"]

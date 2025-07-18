FROM php:8.2-fpm

# Instalamos PDO MySQL
RUN apt-get update \
 && apt-get install -y --no-install-recommends libzip-dev \
 && docker-php-ext-install pdo_mysql \
 && rm -rf /var/lib/apt/lists/*

# Copiamos el código fuente
COPY src/ /var/www/html/

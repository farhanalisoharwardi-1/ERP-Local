FROM php:8.3-fpm

RUN apt-get update \
  && apt-get install -y --no-install-recommends \
     git unzip libpq-dev libzip-dev libonig-dev libicu-dev libpng-dev libjpeg-dev libfreetype6-dev \
  && docker-php-ext-configure gd --with-freetype --with-jpeg \
  && docker-php-ext-install pdo pdo_pgsql zip gd intl mbstring \
  && rm -rf /var/lib/apt/lists/*

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

CMD ["php-fpm"]

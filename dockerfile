# Use official PHP image with PHP-FPM
FROM php:8.2-fpm

# Install required system packages and Composer
RUN apt-get update && apt-get install -y \
    libpng-dev libjpeg-dev libfreetype6-dev libzip-dev libssl-dev zip git unzip nginx supervisor libicu-dev curl \
    && pecl install mongodb-1.20.1 \
    && docker-php-ext-enable mongodb \
    && docker-php-ext-configure intl \
    && docker-php-ext-install pdo_mysql bcmath intl zip \
    && curl -fsSL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y nodejs \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

WORKDIR /var/www/html

COPY composer.json composer.lock ./
RUN composer install --no-dev --optimize-autoloader --no-scripts --no-progress --no-interaction

COPY package.json package-lock.json ./
RUN npm install

COPY . .

RUN npm run build

RUN chown -R www-data:www-data /var/www/html

RUN rm -f /etc/nginx/sites-enabled/default
COPY nginx/mini-ticket-project.conf /etc/nginx/sites-available/mini-ticket-project.conf
RUN ln -s /etc/nginx/sites-available/mini-ticket-project.conf /etc/nginx/sites-enabled/

COPY docker/supervisord.conf /etc/supervisor/conf.d/supervisord.conf
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

EXPOSE 80

CMD ["/usr/local/bin/entrypoint.sh"]

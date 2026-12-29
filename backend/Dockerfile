FROM php:8.3-cli
RUN apt-get update && apt-get install -y --no-install-recommends git unzip && docker-php-ext-install pdo_mysql
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /app
COPY . .
RUN composer install --no-interaction --prefer-dist
CMD sh -c "php artisan migrate --seed --force && (php artisan schedule:work & php artisan serve --host=0.0.0.0 --port=8000)"

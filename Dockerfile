FROM php:8.2-cli

RUN apt-get update && apt-get install -y git unzip && rm -rf /var/lib/apt/lists/*
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app
COPY . .

RUN composer install --no-dev --optimize-autoloader --no-interaction \
 && cp .env.example .env \
 && php artisan key:generate --force

EXPOSE 8080
CMD touch database/database.sqlite \
 && php artisan migrate --force --seed \
 && php artisan serve --host=0.0.0.0 --port=${PORT:-8080}

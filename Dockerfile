# syntax=docker/dockerfile:1

# ---- Stage 1: build frontend assets (Vite/Tailwind) ----
FROM node:20-alpine AS assets
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci
COPY resources ./resources
COPY vite.config.js tailwind.config.js postcss.config.js ./
COPY public ./public
RUN npm run build

# ---- Stage 2: PHP app ----
FROM php:8.2-cli AS app

# System deps + PHP extensions Laravel/pgsql need
RUN apt-get update && apt-get install -y \
    git unzip libpq-dev libzip-dev libpng-dev \
    && docker-php-ext-install pdo pdo_pgsql pgsql zip gd \
    && rm -rf /var/lib/apt/lists/*

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Install PHP deps first (better layer caching)
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist

# Copy the rest of the app
COPY . .

# Bring in the compiled frontend assets from stage 1
COPY --from=assets /app/public/build ./public/build

RUN composer dump-autoload --optimize \
    && chmod -R 775 storage bootstrap/cache

EXPOSE 10000

# Render sets $PORT; migrate runs before the server starts.
# NOTE: seeding was removed from this command - it ran on every deploy,
# which conflicts with real user data (favorites, new registrations)
# once the app has live users. Seed manually once via Render's Shell
# tab if you ever need to reseed a fresh database:
#   php artisan db:seed --force
CMD php artisan config:cache \
    && php artisan route:cache \
    && php artisan storage:link \
    && php artisan migrate --force \
    && php artisan serve --host=0.0.0.0 --port=${PORT:-10000}
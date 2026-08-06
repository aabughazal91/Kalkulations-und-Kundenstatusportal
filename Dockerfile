# Stage 1: Build Node Assets
FROM node:20-alpine AS node-builder
WORKDIR /app
COPY package*.json ./
RUN npm ci
COPY . .
RUN npm run build

# Stage 2: Install Composer Dependencies
FROM composer:2.7 AS composer-builder
WORKDIR /app
COPY composer*.json ./
RUN composer install --no-dev --no-scripts --no-interaction --prefer-dist --optimize-autoloader

# Stage 3: Final Production Image
FROM serversideup/php:8.2-fpm-nginx

# Switch to root to perform configuration
USER root

# Install the PostgreSQL extension
RUN install-php-extensions pdo_pgsql

# Copy the app contents
COPY --chown=www-data:www-data . /var/www/html

# Copy vendors and built assets
COPY --from=composer-builder --chown=www-data:www-data /app/vendor /var/www/html/vendor
COPY --from=node-builder --chown=www-data:www-data /app/public/build /var/www/html/public/build

# Switch back to the unprivileged user
USER www-data

# Enable automatic Laravel startup tasks (caching, migrations)
ENV AUTORUN_ENABLED="true"

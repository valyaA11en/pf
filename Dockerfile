FROM php:8.2-fpm-alpine

# Установка необходимых пакетов
RUN apk add --no-cache \
    composer \
    curl \
    mariadb-client \
    git \
    postgresql-client \
    libpq-dev \
    oniguruma-dev \
    libzip-dev \
    zip \
    unzip

# Установка PHP расширений
RUN docker-php-ext-install \
    pdo \
    pdo_mysql \
    mbstring \
    zip \
    bcmath \
    pcntl \
    posix

# Установка Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Устанавливаем рабочую директорию
WORKDIR /app

# Копируем файлы проекта
COPY . .

# Очищаем vendor перед установкой (решает проблемы с git)
RUN rm -rf vendor composer.lock

# Устанавливаем зависимости PHP
RUN composer install --optimize-autoloader --no-dev --no-interaction --prefer-dist

# Устанавливаем npm зависимости
RUN apk add --no-cache npm && npm install && npm run build

# Даём права на папки
RUN chown -R www-data:www-data /app && \
    chmod -R 755 /app/storage && \
    chmod -R 755 /app/bootstrap/cache

# Expose порт
EXPOSE 9000

# Стартовая команда
CMD ["php-fpm"]

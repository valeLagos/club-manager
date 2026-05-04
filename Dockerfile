FROM php:8.4-fpm-alpine

# Instalar extensiones y dependencias del sistema
RUN apk add --no-cache \
    bash \
    git \
    unzip \
    curl \
    sqlite \
    sqlite-dev \
    && docker-php-ext-install pdo pdo_sqlite opcache

# Instalar Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Configurar OPcache para producción
RUN { \
    echo 'opcache.memory_consumption=128'; \
    echo 'opcache.interned_strings_buffer=8'; \
    echo 'opcache.max_accelerated_files=4000'; \
    echo 'opcache.revalidate_freq=60'; \
    echo 'opcache.fast_shutdown=1'; \
    echo 'opcache.enable_cli=1'; \
} > /usr/local/etc/php/conf.d/opcache-recommended.ini

WORKDIR /app

# Copiar archivos de dependencias primero (capa de caché)
COPY composer.json composer.lock symfony.lock ./

# Instalar dependencias (sin dev en prod)
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist

# Copiar el resto del código
COPY . .

# Generar autoload optimizado
RUN composer dump-autoload --optimize --no-dev \
    && chmod +x bin/console

# Crear directorios necesarios y asignar permisos
RUN mkdir -p var/cache var/log var/data \
    && chown -R www-data:www-data var/

# Exponer el puerto del servidor built-in de PHP (para dev)
EXPOSE 8000

CMD ["php", "-S", "0.0.0.0:8000", "-t", "public/"]


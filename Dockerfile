# Usamos la imagen oficial de PHP con FPM
FROM php:8.2-fpm

# Seteamos directorio de trabajo
WORKDIR /var/www

# Instalar dependencias del sistema
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    curl \
    libzip-dev \
    libsqlite3-dev \
    libonig-dev \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    && docker-php-ext-install pdo pdo_sqlite mbstring zip exif pcntl gd \
    && docker-php-ext-enable opcache \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Configuración de PHP para subir archivos grandes y POST
RUN echo "upload_max_filesize = 50M" >> /usr/local/etc/php/conf.d/uploads.ini \
    && echo "post_max_size = 50M" >> /usr/local/etc/php/conf.d/uploads.ini \
    && echo "memory_limit = 512M" >> /usr/local/etc/php/conf.d/uploads.ini

# Copiar composer.lock y composer.json primero para aprovechar cache de Docker
COPY composer.lock composer.json ./

# Instalar Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Instalar dependencias PHP con composer
RUN composer install --no-scripts --no-autoloader --prefer-dist

# Copiar el resto de la aplicación
COPY . .

# Generar autoload optimizado
RUN composer dump-autoload --optimize

# Crear carpeta database y archivo sqlite si no existe
RUN mkdir -p /var/www/database \
    && touch /var/www/database/database.sqlite \
    && chown -R www-data:www-data /var/www/database \
    && chmod -R 775 /var/www/database

# Dar permisos correctos a storage y bootstrap/cache
RUN chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache \
    && chmod -R 775 /var/www/storage /var/www/bootstrap/cache

# Configuración de Opcache para mejorar rendimiento
RUN echo "opcache.enable=1\n\
opcache.memory_consumption=128\n\
opcache.max_accelerated_files=10000\n\
opcache.revalidate_freq=2\n\
opcache.validate_timestamps=1" \
> /usr/local/etc/php/conf.d/opcache.ini

# Exponer el puerto de PHP-FPM
EXPOSE 9000

# Comando por defecto
CMD ["php-fpm"]

FROM php:8.2-apache

# Argumentos para mapear el usuario del host (evita problemas de permisos en el volumen)
ARG UID=1000
ARG GID=1000

# Instalar dependencias del sistema y extensiones PHP requeridas por CodeIgniter 4
ENV DEBIAN_FRONTEND=noninteractive
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libicu-dev \
    libzip-dev \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libonig-dev \
    libcurl4-openssl-dev \
    libxml2-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
        mysqli \
        pdo_mysql \
        intl \
        mbstring \
        gd \
        curl \
        zip \
        xml \
    && rm -rf /var/lib/apt/lists/*

# Habilitar mod_rewrite para las URLs amigables de CodeIgniter
RUN a2enmod rewrite

# Instalar Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Configurar Apache para que sirva desde /public (estructura de CodeIgniter 4)
RUN sed -i 's|/var/www/html|/var/www/html/public|g' /etc/apache2/sites-available/000-default.conf

# Permitir que .htaccess sobreescriba configuración (necesario para las rutas de CI4)
# Nota: se hace ANTES de renombrar la ruta en apache2.conf, para que el bloque
# <Directory /var/www/> todavía exista cuando buscamos reemplazar AllowOverride.
RUN sed -i '/<Directory \/var\/www\/>/,/<\/Directory>/ s/AllowOverride None/AllowOverride All/' /etc/apache2/apache2.conf
RUN sed -i 's|/var/www/|/var/www/html/public/|g' /etc/apache2/apache2.conf

# Crear un usuario con el mismo UID/GID que tu usuario en el host
# Hacer que www-data use el mismo UID/GID que tu usuario del host.
# Así Apache (y PHP) escriben en /var/www/html con tus mismos permisos,
# evitando problemas de escritura en writable/cache, writable/logs, etc.
RUN usermod -u ${UID} www-data \
    && groupmod -g ${GID} www-data

WORKDIR /var/www/html

EXPOSE 80

# Dockerfile pour l'application Laravel DevOps
FROM php:8.3-fpm-alpine

# Installation des dépendances système
RUN apk add --no-cache \
    bash \
    curl \
    freetype-dev \
    g++ \
    gcc \
    git \
    icu-dev \
    icu-libs \
    icu \
    libc-dev \
    libc-utils \
    libjpeg-turbo-dev \
    libpng-dev \
    libzip-dev \
    make \
    mysql-client \
    mysql-dev \
    nginx \
    nodejs \
    npm \
    php83-ctype \
    php83-curl \
    php83-dom \
    php83-fileinfo \
    php83-gd \
    php83-intl \
    php83-mbstring \
    php83-mysql \
    php83-openssl \
    php83-pcntl \
    php83-pdo \
    php83-pdo_mysql \
    php83-posix \
    php83-tokenizer \
    php83-xml \
    php83-zip \
    rsync \
    supervisor \
    tar \
    unzip \
    supervisor

# Installation de Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Configuration des dossiers
WORKDIR /var/www

# Copie des fichiers de configuration PHP
COPY docker/php.ini /usr/local/etc/php/php.ini

# Installation des dépendances Laravel
COPY composer.json composer.lock ./
RUN composer install --no-dev --optimize-autoloader

# Copie du code source
COPY . .

# Permissions et cache
RUN chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache
RUN chmod -R 775 /var/www/storage /var/www/bootstrap/cache

# Build des assets
COPY package.json package-lock.json ./
RUN npm ci && npm run build

# Nettoyage
RUN rm -rf node_modules && \
    rm -rf .npm && \
    rm -rf /var/cache/apk/*

EXPOSE 80

CMD ["php-fpm"]

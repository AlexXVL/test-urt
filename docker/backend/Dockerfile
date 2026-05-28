FROM php:8.5-fpm

# Установим системные зависимости
RUN apt-get update && apt-get install -y \
    zip \
    unzip \
    libzip-dev \
    curl \
    libpq-dev \
    libonig-dev \
    libxml2-dev \
    ssh \
    iputils-ping \
    nmap \
    lsof \
    iproute2

RUN docker-php-ext-install \
    pdo \
    pdo_mysql \
    mbstring \
    xml \
    zip

# Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Очистка кэша
RUN apt-get clean && \
    rm -rf /var/lib/apt/lists/*

FROM php:8.3-apache

# Install system dependencies and PHP build libraries
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    curl \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    libzip-dev \
    libonig-dev \
    libxml2-dev \
    && rm -rf /var/lib/apt/lists/*

# Configure and install required PHP extensions
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
        pdo_mysql \
        gd \
        mbstring \
        xml \
        bcmath \
        zip \
        pcntl

# Install Redis PHP extension
RUN pecl install redis \
    && docker-php-ext-enable redis

# Enable Apache modules for Laravel routing and Vite/WebSocket reverse proxying
RUN a2enmod rewrite proxy proxy_http proxy_wstunnel headers

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Copy custom Apache VirtualHost configuration and entrypoint
COPY docker/app/000-default.conf /etc/apache2/sites-available/000-default.conf
COPY docker/app/entrypoint.sh /usr/local/bin/docker-entrypoint.sh
RUN sed -i 's/\r$//' /usr/local/bin/docker-entrypoint.sh && chmod +x /usr/local/bin/docker-entrypoint.sh

WORKDIR /var/www/html

EXPOSE 80

ENTRYPOINT ["/usr/local/bin/docker-entrypoint.sh"]
CMD ["apache2-foreground"]


# PHP 8.4 dengan Apache
FROM php:8.4-apache

# Instalasi dependency dan ekstensi PHP
RUN apt-get update && apt-get install -y --no-install-recommends \
    git \
    unzip \
    libicu-dev \
    libonig-dev \
    && docker-php-ext-install intl mbstring mysqli pdo_mysql \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

# Mengatur document root ke folder public CodeIgniter
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public

RUN sed -ri 's!/var/www/html!/var/www/html/public!g' \
    /etc/apache2/sites-available/*.conf \
    /etc/apache2/apache2.conf \
    /etc/apache2/conf-available/*.conf

# Mengaktifkan akses .htaccess
RUN printf '%s\n' \
    '<Directory /var/www/html/public>' \
    '    AllowOverride All' \
    '    Require all granted' \
    '</Directory>' \
    > /etc/apache2/conf-available/ci4-public.conf \
    && a2enconf ci4-public

# Instalasi Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Direktori kerja aplikasi
WORKDIR /var/www/html

# Menyalin source code KantinKu
COPY . .

# Instalasi dependency CodeIgniter
RUN composer install --no-interaction --prefer-dist --no-progress

# Mengatur hak akses folder writable
RUN mkdir -p writable/cache writable/logs writable/session writable/uploads writable/debugbar \
    && chown -R www-data:www-data writable \
    && chmod -R 775 writable

# Port Apache
EXPOSE 80

# Menjalankan Apache
CMD ["apache2-foreground"]

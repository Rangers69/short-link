FROM php:7.4-apache

# Ekstensi yang dibutuhkan CodeIgniter 3
RUN docker-php-ext-install mysqli pdo pdo_mysql

# mod_rewrite untuk .htaccess CI3
RUN a2enmod rewrite

WORKDIR /var/www/html

# Salin kode aplikasi ke dalam image
COPY . /var/www/html

# Hanya cache dan logs yang boleh ditulis web server
RUN mkdir -p application/cache application/logs \
    && chown -R www-data:www-data application/cache application/logs

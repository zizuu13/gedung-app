# 1. Pilih base image (OS dasar yang sudah terinstall PHP dan Apache)
FROM php:8.2-apache

# 2. Update sistem dan install library yang dibutuhkan PHP
RUN apt-get update && apt-get install -y \
    libicu-dev \
    libpq-dev \
    libpng-dev \
    libzip-dev \
    zip \
    unzip

# 3. Install ekstensi PHP yang dibutuhkan CodeIgniter 4
RUN docker-php-ext-install intl pdo pdo_mysql gd zip

# 4. Aktifkan modul Apache mod_rewrite (PENTING untuk URL friendly CI4)
RUN a2enmod rewrite

# 5. Ubah DocumentRoot Apache agar langsung mengarah ke folder 'public'
RUN sed -i 's|/var/www/html|/var/www/html/public|g' /etc/apache2/sites-available/000-default.conf

# 6. Salin semua file dari komputer Anda ke dalam folder container
COPY . /var/www/html

# 7. Berikan hak akses ke folder writable (penting untuk log/cache CI4)
RUN chown -R www-data:www-data /var/www/html/writable
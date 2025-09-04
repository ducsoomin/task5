FROM php:7.4-apache

# Bật mod_rewrite (tùy chọn)
RUN a2enmod rewrite

# Copy source code
COPY src/ /var/www/html/

# Chmod để Apache truy cập được
RUN chown -R www-data:www-data /var/www/html

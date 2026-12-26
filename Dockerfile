FROM php:8.3-apache
RUN docker-php-ext-install pdo_mysql mysqli \
 && a2enmod rewrite
# Cho phép .htaccess trong /var/www/html
RUN sed -i 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf

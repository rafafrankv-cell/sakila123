FROM php:8.2-apache

# Instalar extensiones PHP necesarias
RUN docker-php-ext-install pdo pdo_mysql

# Activar mod_rewrite para Laravel
RUN a2enmod rewrite

# Copiar el proyecto al contenedor
COPY . /var/www/html/

# Establecer document root en /public
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public

# Ajustar configuración de Apache
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' \
    /etc/apache2/sites-available/000-default.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}../!g' \
    /etc/apache2/apache2.conf

# Permisos
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html

EXPOSE 80

CMD ["apache2-foreground"]

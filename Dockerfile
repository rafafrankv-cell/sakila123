# Imagen oficial de PHP + Apache
FROM php:8.1-apache

# Habilitar extensiones necesarias
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Copiar el código al servidor web
COPY . /var/www/html/

# Dar permisos
RUN chown -R www-data:www-data /var/www/html

# Exponer el puerto de Apache
EXPOSE 80

# Ejecutar Apache
CMD ["apache2-foreground"]

FROM php:8.4-apache

# Instala la extension mysqli durante la construccion de la imagen
RUN docker-php-ext-install mysqli

WORKDIR /var/www/html

# Copia el codigo para que la imagen funcione tambien sin bind mount
COPY www/ /var/www/html/

EXPOSE 80
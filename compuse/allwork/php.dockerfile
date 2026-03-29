FROM php:apache-bullseye
RUN apt-get update -y
RUN docker-php-ext-install mysqli
RUN docker-php-ext-enable mysqli
#COPY . /var/www/html/ 
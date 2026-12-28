FROM php:8.4-apache
WORKDIR /var/www/html
COPY index.html style.css script.js jquery.min.js submit.php ./
EXPOSE 80

ARG VERSAO_PHP
FROM php:${VERSAO_PHP}-apache

RUN docker-php-ext-install mysqli pdo_mysql

# No depois/, só a pasta public/ pode ser aberta pelo navegador.
ARG PASTA_PUBLICA=/var/www/html
RUN sed -ri "s!/var/www/html!${PASTA_PUBLICA}!g" /etc/apache2/sites-available/000-default.conf

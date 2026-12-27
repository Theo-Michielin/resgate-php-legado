FROM php:8.4-cli

RUN apt-get update \
    && apt-get install -y --no-install-recommends unzip \
    && rm -rf /var/lib/apt/lists/* \
    && docker-php-ext-install mysqli pdo_mysql

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

WORKDIR /projeto/depois
COPY composer.json composer.lock ./
RUN composer install --no-interaction --no-progress

CMD ["vendor/bin/phpunit", "-c", "../testes/phpunit.xml"]

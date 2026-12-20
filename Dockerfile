FROM php:8.4-cli-alpine
RUN docker-php-ext-install pdo_mysql \
    && mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"
WORKDIR /app
COPY src src
COPY public public
USER www-data
EXPOSE 8000
# The built-in server stops on SIGINT and ignores the SIGTERM that docker stop sends.
STOPSIGNAL SIGINT
CMD ["php", "-S", "0.0.0.0:8000", "-t", "public"]

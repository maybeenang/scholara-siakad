FROM dunglas/frankenphp:latest-php8.3

RUN install-php-extensions \
    pdo_mysql \
    mysqli \
    redis \
    zip \
    bcmath \
    gd \
    intl

WORKDIR /app

COPY . .

RUN composer install --no-dev --optimize-autoloader --no-interaction 2>/dev/null || true

ENV APP_ENV=production
EXPOSE 8000

CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]

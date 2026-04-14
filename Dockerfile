FROM php:8.3-cli 
# Nota: Usei cli ou fpm dependendo da sua necessidade, 
# mas mantendo a lógica de rodar o Artisan Serve.

RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libzip-dev \
    zip \
    curl \
    && docker-php-ext-install pdo pdo_mysql zip

# Copia o Composer do binário oficial
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Criação de usuário para evitar problemas de permissão no Linux/Docker
ARG UID=1000
ARG GID=1000
RUN groupadd -g $GID appgroup \
    && useradd -u $UID -g $GID -m appuser

# Copia primeiro apenas o composer.json e lock para aproveitar o cache do Docker
COPY composer.json composer.lock ./

# Instala dependências como root antes de mudar o dono da pasta
# (Isso acelera o build se o código mudar mas o composer.json não)
RUN composer install --no-interaction --no-scripts --no-autoloader --prefer-dist

# Agora copia o restante do código
COPY . .

# Ajusta permissões para o appuser
RUN chown -R appuser:appgroup /var/www/html

USER appuser

EXPOSE 8000

# O CMD final finaliza a instalação (scripts/autoloader) e sobe o app
CMD sh -c "composer dump-autoload --optimize && php artisan serve --host=0.0.0.0 --port=8000"
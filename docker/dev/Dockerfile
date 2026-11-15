FROM composer:1.10 AS composer
FROM php:7.0.33-apache

# Stretch archive metadata is also signed with the Debian 10 archive keys.
RUN curl -fsSL https://ftp-master.debian.org/keys/archive-key-10.asc -o /etc/apt/trusted.gpg.d/debian-buster-automatic.asc \
    && curl -fsSL https://ftp-master.debian.org/keys/archive-key-10-security.asc -o /etc/apt/trusted.gpg.d/debian-buster-security.asc \
    && curl -fsSL https://ftp-master.debian.org/keys/release-10.asc -o /etc/apt/trusted.gpg.d/debian-buster-stable.asc \
    && printf 'deb http://archive.debian.org/debian stretch main\ndeb http://archive.debian.org/debian-security stretch/updates main\n' > /etc/apt/sources.list \
    && apt-get -o Acquire::Check-Valid-Until=false update \
    && apt-get install -y --no-install-recommends libpng-dev libjpeg62-turbo-dev libfreetype6-dev zlib1g-dev unzip \
    && docker-php-ext-configure gd --with-freetype-dir=/usr/include/ --with-jpeg-dir=/usr/include/ \
    && docker-php-ext-install -j2 mysqli pdo_mysql gd zip \
    && a2enmod rewrite

RUN apt-get install -y --no-install-recommends libicu-dev \
    && docker-php-ext-install -j2 intl

COPY --from=composer /usr/bin/composer /usr/local/bin/composer
COPY composer.json composer.lock /opt/project-deps/
COPY vendor /opt/project-deps/vendor
# Normalize only the container copy; preserve the original distribution files.
RUN cd /opt/project-deps \
    && php -r '$p=json_decode(file_get_contents("composer.json"),true);$p["name"]="local/jingfaka";$p["require-dev"]=(object)[];foreach(json_decode(file_get_contents("composer.lock"),true)["packages"] as $pkg){$p["require"][$pkg["name"]]=$pkg["version"];}file_put_contents("composer.json",json_encode($p));' \
    && COMPOSER_ALLOW_SUPERUSER=1 composer install --no-dev --no-plugins --no-scripts --no-interaction --prefer-dist \
    && cp -a /opt/project-deps/vendor /var/www/html/vendor
COPY docker/dev/apache.conf /etc/apache2/sites-available/000-default.conf
COPY docker/dev/php.ini /usr/local/etc/php/conf.d/jingfaka-dev.ini
COPY docker/dev/entrypoint.sh /usr/local/bin/jingfaka-entrypoint
ENTRYPOINT ["jingfaka-entrypoint"]
CMD ["apache2-foreground"]
WORKDIR /var/www/html/public

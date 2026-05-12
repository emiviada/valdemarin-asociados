FROM ubuntu:18.04

ENV DEBIAN_FRONTEND=noninteractive

RUN apt-get update && apt-get install -y \
    apache2 \
    php7.2 \
    php7.2-cli \
    php7.2-mysql \
    php7.2-intl \
    php7.2-curl \
    php7.2-gd \
    php7.2-mbstring \
    php7.2-xml \
    php7.2-zip \
    libapache2-mod-php7.2 \
    curl \
    git \
    unzip \
    mysql-client \
    && rm -rf /var/lib/apt/lists/*

# Enable mod_rewrite
RUN a2enmod rewrite

# Drop in the custom virtual host (document root points to web/)
COPY docker/php/vhost.conf /etc/apache2/sites-available/000-default.conf

# Bake in the Docker-specific parameters.yml at a path outside the volume mount
RUN mkdir -p /docker
COPY docker/parameters.yml /docker/parameters.yml

# Install Composer 2.2 (last LTS series supporting PHP 5.3 – 8.x projects)
RUN curl -sS https://getcomposer.org/installer \
    | php -- --install-dir=/usr/local/bin --filename=composer --version=2.2.24

COPY docker/php/entrypoint.sh /entrypoint.sh
RUN chmod +x /entrypoint.sh

WORKDIR /var/www/html

EXPOSE 80

ENTRYPOINT ["/entrypoint.sh"]

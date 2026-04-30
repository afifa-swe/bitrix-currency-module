#!/usr/bin/env bash
set -euo pipefail

if [ ! -f /tmp/.bitrix-php-ready ]; then
    apt-get update
    apt-get install -y --no-install-recommends \
        libonig-dev libxml2-dev libzip-dev libpng-dev libjpeg-dev libfreetype6-dev \
        libicu-dev libxslt-dev libcurl4-openssl-dev unzip
    docker-php-ext-configure gd --with-freetype --with-jpeg
    docker-php-ext-install -j"$(nproc)" \
        mysqli pdo_mysql mbstring xml zip gd intl xsl bcmath opcache exif

    {
        echo "memory_limit = 512M"
        echo "max_input_vars = 10000"
        echo "post_max_size = 64M"
        echo "upload_max_filesize = 64M"
        echo "max_execution_time = 300"
        echo "date.timezone = UTC"
        echo "mbstring.func_overload = 0"
        echo "mbstring.internal_encoding = UTF-8"
        echo "default_charset = UTF-8"
        echo "opcache.enable = 1"
        echo "opcache.validate_timestamps = 1"
    } > /usr/local/etc/php/conf.d/zz-bitrix.ini

    touch /tmp/.bitrix-php-ready
fi

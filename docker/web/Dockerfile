FROM php:7.2-apache

RUN cp /etc/apache2/mods-available/rewrite.load /etc/apache2/mods-enabled/rewrite.load

RUN apt-get update \
    && apt-get install -y \
        curl \
        libxrender1 \
        libfontconfig \
        libxtst6 \
        xz-utils \
        libfreetype6-dev \
        libjpeg62-turbo-dev \
        libmcrypt-dev \
        libpng-dev \
        && docker-php-ext-configure gd --with-freetype-dir=/usr/include/ --with-jpeg-dir=/usr/include/ \
        && curl "https://downloads.wkhtmltopdf.org/0.12/0.12.4/wkhtmltox-0.12.4_linux-generic-amd64.tar.xz" -L -o "wkhtmltopdf.tar.xz" \
        && tar Jxvf wkhtmltopdf.tar.xz \
        && mv wkhtmltox/bin/wkhtmltopdf /usr/local/bin/wkhtmltopdf \
        && apt-get clean all \
        && apt-get purge -y --auto-remove wget xz-utils \
        && rm -rf /var/lib/apt/lists/*

RUN docker-php-ext-install gd mysqli pdo_mysql calendar zip

RUN pecl install redis-stable \
     && docker-php-ext-enable redis

RUN pecl install xdebug-2.6.0 && docker-php-ext-enable xdebug
COPY docker-php-ext-xdebug.ini /usr/local/etc/php/conf.d/

COPY extensions /usr/local/include/php/ext/
COPY docker-php-ext-tideways_xhprof.ini /usr/local/etc/php/conf.d/

ADD virtualhost/*.conf /etc/apache2/sites-enabled
ADD mods-enabled/mpm_prefork.conf /etc/apache2/mods-enabled/mpm_prefork.conf
ADD apache2.conf /etc/apache2/apache2.conf

ADD php-seguranca.ini /usr/local/etc/php/conf.d/php-seguranca.ini

RUN ln -sf /usr/share/zoneinfo/America/Sao_Paulo /etc/localtime
ENV APACHE_RUN_USER joaopaulo
RUN useradd -d /var/www --uid=1000 --group=www-data -s /sbin/nologin  joaopaulo

RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/bin --filename=composer 

COPY app /var/www/html/

FROM php:7.4-apache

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
        nodejs \
        zsh \
        git \
        vim \
        mariadb-client;

RUN docker-php-ext-install mysqli pdo_mysql
RUN docker-php-ext-install sockets

RUN curl -sL https://deb.nodesource.com/setup_12.x | bash -

RUN apt-get install -y nodejs

RUN docker-php-ext-configure gd --with-freetype --with-jpeg
RUN docker-php-ext-install gd

RUN apt-get install -y \
        libzip-dev \
        zip
        
RUN docker-php-ext-install zip

RUN apt-get clean all \
        && apt-get purge -y --auto-remove wget xz-utils \
        && rm -rf /var/lib/apt/lists/*

RUN pecl install redis-stable \
     && docker-php-ext-enable redis

#RUN pecl install xdebug-2.6.0 && docker-php-ext-enable xdebug
#COPY docker-php-ext-xdebug.ini /usr/local/etc/php/conf.d/

COPY extensions /usr/local/include/php/ext/

ADD mods-enabled/mpm_prefork.conf /etc/apache2/mods-enabled/mpm_prefork.conf
ADD apache2.conf /etc/apache2/apache2.conf

ADD php-seguranca.ini /usr/local/etc/php/conf.d/php-seguranca.ini

RUN ln -sf /usr/share/zoneinfo/America/Sao_Paulo /etc/localtime
ENV APACHE_RUN_USER joaopaulo
RUN useradd -d /var/www --uid=1000 --group=www-data -s /bin/zsh  joaopaulo
RUN chown joaopaulo:joaopaulo /var/www

RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/bin --filename=composer

RUN sh -c "$(curl -fsSL https://raw.githubusercontent.com/ohmyzsh/ohmyzsh/master/tools/install.sh)"

RUN cp -r /root/.oh-my-zsh /var/www/.oh-my-zsh
ADD .zshrc /var/www/.zshrc

RUN chown joaopaulo:joaopaulo -R /var/www/.oh-my-zsh
RUN chown joaopaulo:joaopaulo /var/www/.zshrc
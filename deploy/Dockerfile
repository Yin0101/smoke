# Pull base image.
FROM php:8.3-fpm

# Install core PHP extensions and dependencies
RUN apt-get update && apt-get install -y --no-install-recommends \
    ca-certificates \
    libxml2-dev \
    libxslt1-dev \
    libzip-dev \
    libonig-dev \
    libssl-dev \
    libpng-dev \
    libjpeg62-turbo-dev \
    libmcrypt-dev \
    libmemcached-dev \
    libicu-dev \
    libpq-dev \
    libldap2-dev \
    libmagickwand-dev \
    default-mysql-client \
    git \
    wget \
    zip \
    g++ \
    gnupg2 \
    memcached \
    libmemcached-tools \
    vim \
    htop \
    imagemagick \
    graphviz \
    sudo \
    zlib1g-dev \
    ruby-dev \
    rubygems \
    lsb-release \
    apt-transport-https \
    curl

# Clean up apt caches to reduce image size
RUN rm -rf /var/lib/apt/lists/*

# Install Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Install PHP extensions
RUN docker-php-ext-install -j$(nproc) \
    mysqli \
    pdo_mysql \
    pdo_pgsql \
    pgsql \
    exif \
    mbstring \
    zip \
    soap \
    xsl \
    opcache \
    calendar \
    ftp \
    bcmath \
    ldap

RUN docker-php-ext-configure gd --with-jpeg && docker-php-ext-install gd

# Install PECL extensions
RUN pecl install mcrypt-1.0.7 && docker-php-ext-enable mcrypt
RUN pecl install apcu && docker-php-ext-enable apcu
RUN pecl install imagick && docker-php-ext-enable imagick

# Configure APCu
RUN ( \
    echo "extension=apcu.so"; \
    echo "apc.enabled=1"; \
    ) > /usr/local/etc/php/conf.d/ext-apcu.ini

# Set timezone
RUN echo "Asia/Hong_Kong" > /etc/timezone && dpkg-reconfigure -f noninteractive tzdata

# Install image optimization tools
RUN apt-get update && apt-get install -y --no-install-recommends \
    jpegoptim \
    optipng \
    pngquant \
    gifsicle \
    && rm -rf /var/lib/apt/lists/*

# Add a non-root user for security (optional but recommended)
# RUN useradd -m -s /bin/bash appuser
# USER appuser
FROM php:8.3-fpm

# 安装系统依赖
RUN apt-get update && apt-get install -y \
    libpng-dev libjpeg-dev libfreetype6-dev libxml2-dev libzip-dev \
    libonig-dev libcurl4-openssl-dev zip unzip git \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
        pdo_mysql mbstring gd xml zip bcmath curl opcache \
    && rm -rf /var/lib/apt/lists/*

# 安装 Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# 复制项目代码
COPY app/ /var/www/html/

# 安装 PHP 依赖
RUN composer install --no-dev --optimize-autoloader --no-interaction || true

# 设置权限
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html \
    && chmod -R 775 /var/www/html/storage 2>/dev/null || true

EXPOSE 9000
CMD ["php-fpm"]

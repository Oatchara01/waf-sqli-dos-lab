FROM php:8.2-apache

# ติดตั้ง packages ที่จำเป็น (สำหรับ pdo_mysql, gd ฯลฯ) -- เลี่ยงการใช้ --with-libzip เพื่อป้องกัน configure error
RUN apt-get update \
 && apt-get install -y --no-install-recommends \
    default-libmysqlclient-dev \
    zlib1g-dev \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    libonig-dev \
    build-essential \
    ca-certificates \
 && docker-php-ext-configure gd --with-freetype --with-jpeg \
 && docker-php-ext-install -j"$(nproc)" pdo_mysql mysqli gd \
 && a2enmod rewrite \
 && apt-get remove -y build-essential \
 && apt-get autoremove -y \
 && rm -rf /var/lib/apt/lists/*

# คัดลอกเว็บโค้ด (ปกติให้วางไฟล์เว็บใน ./web-server/www)
COPY www/ /var/www/html/

# ตั้งสิทธิ์พื้นฐาน
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html

EXPOSE 80

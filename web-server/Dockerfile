FROM php:8.2-apache

# เปิด mod_rewrite (ไม่จำเป็นมากในเดโมนี้ แต่เผื่อไว้)
RUN a2enmod rewrite

# คัดลอกไฟล์เว็บขึ้นไปยัง docroot
COPY www/ /var/www/html/

EXPOSE 80

FROM php:8.2-apache

# 安裝 pdo_mysql 擴充
RUN docker-php-ext-install pdo_mysql && docker-php-ext-enable pdo_mysql

# 啟用 rewrite
RUN a2enmod rewrite

# 設定 Apache DocumentRoot
ENV APACHE_DOCUMENT_ROOT=/var/www/html
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf && \
    sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# 複製專案
COPY . /var/www/html/

# 權限
RUN chown -R www-data:www-data /var/www/html && \
    chmod -R 755 /var/www/html

# Apache 設定：允許 .htaccess
RUN echo '<Directory /var/www/html>\n\
    AllowOverride All\n\
    Require all granted\n\
</Directory>' > /etc/apache2/conf-available/custom.conf && \
    a2enconf custom

# PHP 設定
RUN echo "display_errors=Off\nlog_errors=On\nerror_log=/dev/stderr" > /usr/local/etc/php/conf.d/production.ini

EXPOSE 80
CMD ["apache2-foreground"]

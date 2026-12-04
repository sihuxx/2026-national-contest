FROM php:8.2-apache

# PDO MySQL + mod_rewrite(.htaccess 라우팅)
RUN docker-php-ext-install pdo_mysql && a2enmod rewrite

# 문서 루트를 public/ 으로, .htaccess 허용
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
 && sed -ri 's!AllowOverride None!AllowOverride All!g' /etc/apache2/apache2.conf \
 && echo "ServerName localhost" >> /etc/apache2/apache2.conf

COPY deploy/php.ini /usr/local/etc/php/conf.d/app.ini
COPY . /var/www/html/
RUN chown -R www-data:www-data /var/www/html/public/asset \
 && chmod +x /var/www/html/deploy/entrypoint.sh

CMD ["/var/www/html/deploy/entrypoint.sh"]

FROM php:8.1-apache
RUN docker-php-ext-install mysqli pdo_mysql
# Legacy : Apache execute les .phtml comme du PHP (configuration historique)
RUN { echo '<FilesMatch "\.(php|phtml)$">'; \
      echo '  SetHandler application/x-httpd-php'; \
      echo '</FilesMatch>'; } > /etc/apache2/conf-available/zz-ctf-php.conf \
 && a2enconf zz-ctf-php >/dev/null
COPY src/ /var/www/html/
RUN chown -R www-data:www-data /var/www/html/uploads

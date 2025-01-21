# Bruk en offisiell PHP-bilde med Apache
FROM php:8.1-apache

# Installer nødvendige biblioteker og PHP-utvidelser
RUN apt-get update && apt-get install -y \
    libpq-dev \
    && docker-php-ext-install pdo pdo_pgsql

# Sett arbeidskatalogen til prosjektmappen inne i xxamp
WORKDIR /var/www/html/xxamp

# Kopier prosjektfilene fra xxamp-mappen i repoet til serveren
COPY xxamp/ /var/www/html/xxamp

# Gi nødvendige tillatelser til Apache
RUN chown -R www-data:www-data /var/www/html/xxamp \
    && chmod -R 755 /var/www/html/xxamp

# Expose port 80 for webtrafikk
EXPOSE 80

# Start Apache-serveren
CMD ["apache2-foreground"]

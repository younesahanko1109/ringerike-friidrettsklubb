# Bruk en offisiell PHP-bilde med Apache
FROM php:8.1-apache

# Installer nødvendige biblioteker og PHP-utvidelser
RUN apt-get update && apt-get install -y \
    libpq-dev \
    && docker-php-ext-install pdo pdo_pgsql

# Kopier prosjektfilene til serveren
COPY index.php /var/www/html/index.php
COPY Backend/ /var/www/html/Backend/
COPY Frontend/ /var/www/html/Frontend/
# Sett arbeidskatalogen
WORKDIR /var/www/html

# Expose port 80 for webtrafikk
EXPOSE 80

# Start Apache-serveren
CMD ["apache2-foreground"]

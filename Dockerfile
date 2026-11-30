
FROM php:8.3-apache

# Install PostgreSQL and PHP extensions
RUN apt-get update \
    && apt-get install -y --no-install-recommends libpq-dev libonig-dev \
    && docker-php-ext-install pdo_pgsql mbstring \
    && rm -rf /var/lib/apt/lists/*

# Enable Apache configuration
RUN a2enmod rewrite headers \
    && sed -i 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf \
    && sed -i '/^[[:space:]]*Alias \/icons\/ /d' /etc/apache2/mods-available/alias.conf

# Copy application files
COPY . /var/www/html/

# Verify PWA icons
RUN test -s /var/www/html/icons/icon-192.png \
    && test -s /var/www/html/icons/icon-512.png

# Check icon directory and permissions
RUN ls -ld /var/www/html /var/www/html/icons \
    && ls -l /var/www/html/icons/

# Prepare upload folder
RUN mkdir -p /var/www/html/uploads \
    && chown -R www-data:www-data /var/www/html/uploads

# Configure listening port
EXPOSE 10000

CMD ["sh", "-c", "echo '=== RUNTIME ICON CHECK ==='; ls -ld /var/www/html/icons; ls -l /var/www/html/icons/; echo '=== APACHE VIRTUAL HOST ==='; apache2ctl -S; sed -i \"s/Listen 80/Listen ${PORT:-10000}/\" /etc/apache2/ports.conf; sed -i \"s/:80>/:${PORT:-10000}>/\" /etc/apache2/sites-available/000-default.conf; exec apache2-foreground"]
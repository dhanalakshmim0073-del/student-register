# Official PHP 8.2 image with Apache web server
FROM php:8.2-apache

# Copy only the application files into Apache's web root
COPY index.php process.php result.php style.css script.js /var/www/html/

# Suppress Apache ServerName warning and bind to the PORT provided by Render
RUN echo "ServerName localhost" >> /etc/apache2/apache2.conf \
    && sed -i 's/^Listen 80$/Listen ${PORT}/' /etc/apache2/ports.conf \
    && sed -i 's/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/' /etc/apache2/sites-available/000-default.conf

# Default port for local Docker testing (Render overrides PORT automatically)
ENV PORT=10000
EXPOSE 10000

# Start Apache in the foreground
CMD ["apache2-foreground"]

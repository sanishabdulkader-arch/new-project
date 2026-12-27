# Official PHP 8 with Apache image
FROM php:8-apache

# Default port for Render (overridden at runtime if PORT is set)
ENV PORT=10000

# Allow slightly larger PHP upload limit so process.php can return a clean 2 MB error message
RUN printf "file_uploads = On\nupload_max_filesize = 4M\npost_max_size = 6M\n" > /usr/local/etc/php/conf.d/uploads.ini

# Copy application files to Apache document root
WORKDIR /var/www/html
COPY . /var/www/html

# Expose the default port
EXPOSE 10000

# Configure Apache to listen on the PORT environment variable and start Apache
CMD ["sh", "-c", "sed -i \"s/80/${PORT}/g\" /etc/apache2/ports.conf /etc/apache2/sites-available/000-default.conf && apache2-foreground"]

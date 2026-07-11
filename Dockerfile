FROM ubuntu:20.04

# Avoid user interaction during installation
ENV DEBIAN_FRONTEND=noninteractive

# Install Apache, PHP, and MySQL
RUN apt-get update && apt-get install -y \
    apache2 \
    php \
    php-mysql \
    mariadb-server \
    curl \
    && rm -rf /var/lib/apt/lists/*

# Enable Apache mods if necessary
RUN a2enmod rewrite

# Copy the application code to the Apache document root
COPY . /var/www/html/

# Remove default index.html if it exists
RUN rm -f /var/www/html/index.html

# Set proper permissions
RUN chown -R www-data:www-data /var/www/html/ \
    && chmod -R 755 /var/www/html/

# Copy the startup script
COPY start.sh /start.sh
RUN chmod +x /start.sh

# Expose port 80 for HTTP traffic
EXPOSE 80

# Start both MySQL and Apache
CMD ["/start.sh"]

FROM php:8.2-fpm

# Install tools
RUN apt-get update && apt-get install -y \
    nano \
    vim \
    net-tools \
    curl \
    && rm -rf /var/lib/apt/lists/*

# Change PHP-FPM to listen on 0.0.0.0 (for external access)
RUN sed -i 's|^listen = .*|listen = 0.0.0.0:9000|' /usr/local/etc/php-fpm.d/www.conf

# Set working directory
WORKDIR /var/www/html

# Expose port for PHP-FPM
EXPOSE 9000

CMD ["php-fpm"]

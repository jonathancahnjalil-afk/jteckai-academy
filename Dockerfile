# Use official PHP + Apache image
FROM php:8.2-apache

# Copy all files into the web root
COPY . /var/www/html/

# Install required PHP extensions
RUN docker-php-ext-install pdo pdo_mysql

# Set permissions for uploads folder
RUN mkdir -p /var/www/html/uploads && chmod 777 /var/www/html/uploads

# Expose port 80
EXPOSE 80

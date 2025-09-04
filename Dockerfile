ARG AWS_ACCOUNT_ID
# Use PHP with Apache as the base image
FROM ${AWS_ACCOUNT_ID}.dkr.ecr.us-east-1.amazonaws.com/php-apache

# Install dependencies
RUN apt-get update && apt-get install -y \
    libzip-dev \
    zip \
    unzip \
    git \
    curl \
    && docker-php-ext-install zip pdo pdo_mysql mysqli

# Enable Apache modules
RUN a2enmod rewrite headers

# Set the working directory in the container
WORKDIR /var/www/html

# Copy the application files to the container
COPY . /var/www/html/

# Set proper permissions
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html

# Expose port 80
EXPOSE 9000

# Start Apache in the foreground
CMD ["apache2-foreground"]

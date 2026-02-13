#!/bin/sh
set -e

echo "Starting Laravel application..."

# Wait for Qdrant
echo "Waiting for Qdrant..."
until curl -s http://qdrant:6333/ > /dev/null 2>&1; do
    sleep 1
done
echo "Qdrant is ready!"

# Install dependencies if vendor doesn't exist
if [ ! -d "vendor" ]; then
    echo "Installing Composer dependencies..."
    composer install --no-interaction --optimize-autoloader
fi

# Generate app key if not set
if ! grep -q "APP_KEY=base64:" .env; then
    echo "Generating application key..."
    php artisan key:generate --force
fi

# Start PHP-FPM
echo "Starting PHP-FPM..."
exec php-fpm

#!/usr/bin/env bash

# Install dependencies
composer install --no-dev --optimize-autoloader

# Create SQLite database file
touch /tmp/database.sqlite
chmod 755 /tmp/database.sqlite

# Set up environment
cp .env.example .env
php artisan key:generate

# Run migrations
php artisan migrate --force

# Link storage
php artisan storage:link

# Cache configurations
php artisan config:cache
php artisan route:cache
php artisan view:cache
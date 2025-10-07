#!/bin/bash

echo "🚀 Setting up AgriHub Laravel application..."

# Create the SQLite database file if it doesn't exist
touch /var/lib/sqlite/database.sqlite
chmod 666 /var/lib/sqlite/database.sqlite

# Run database migrations
php artisan migrate --force

# Link storage
php artisan storage:link

# Cache configurations for better performance
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "✅ AgriHub is ready!"
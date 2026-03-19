#!/bin/bash

# Simple script to prepare Laravel project for shared hosting deployment (like cPanel/Domainesia)

echo "📦 Preparing project for deployment..."

# 1. Clean up unused and dev files
echo "🧹 Cleaning up caches..."
php artisan config:clear
php artisan route:clear
php artisan view:clear

# 2. Build frontend assets if needed (Vite)
echo "🏗  Building frontend assets if present..."
if [ -f "package.json" ]; then
    npm run build
fi

# 3. Create zip file excluding unnecessary development files
echo "🗜  Compressing files into deploy.zip..."

# Remove old zip if exists
rm -f deploy.zip

# Zip everything but exclude large/unneeded directories
zip -r deploy.zip . -x \
    "vendor/*" \
    "node_modules/*" \
    ".git/*" \
    "tests/*" \
    "storage/logs/*" \
    "storage/framework/cache/data/*" \
    "storage/framework/views/*" \
    "storage/app/public/photos/*" \
    "storage/app/public/videos/*" \
    "storage/app/public/thumbnails/*" \
    "storage/app/public/cv/*" \
    "public/storage" # Exclude symlink

echo "✅ Done! 'deploy.zip' is ready."
echo "--------------------------------------------------------"
echo "🚀 NEXT STEPS FOR CPANEL (Domainesia):"
echo "1. Upload 'deploy.zip' to your cPanel File Manager (in public_html if main domain)"
echo "2. Extract the zip file"
echo "3. Run 'composer install --no-dev' via cPanel Terminal"
echo "4. Move all files from 'public/' folder into 'public_html/'"
echo "5. Edit 'index.php' to point to correct vendor paths: require __DIR__.'/vendor/autoload.php';"
echo "6. Set up your MySQL database in cPanel and update the .env file"
echo "7. Open 'yourdomain.com/storage-link' in browser to link images"
echo "8. (Optional) Run migrations: php artisan migrate --force"
echo "--------------------------------------------------------"

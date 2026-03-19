#!/bin/bash

# Deploy script for SUBFOLDER hosting (e.g., domain.com/portofolio)
# This creates a lightweight zip without media files

echo "📦 Preparing lightweight deploy for subfolder hosting..."

cd "/Users/admin/DATA D/portofolio"

# Clean caches
php artisan config:clear 2>/dev/null
php artisan route:clear 2>/dev/null
php artisan view:clear 2>/dev/null

# Remove old zip
rm -f deploy-subfolder.zip

# Zip everything EXCEPT heavy media, vendor, node_modules, git
zip -r deploy-subfolder.zip . -x \
    "vendor/*" \
    "node_modules/*" \
    ".git/*" \
    "tests/*" \
    "storage/logs/*" \
    "storage/framework/cache/data/*" \
    "storage/framework/views/*" \
    "storage/framework/sessions/*" \
    "storage/app/public/photos/*" \
    "storage/app/public/videos/*" \
    "storage/app/public/thumbnails/*" \
    "storage/app/public/showreel/*" \
    "storage/app/public/cv/*" \
    "storage/app/public/profile/*" \
    "public/storage" \
    "public/storage/*" \
    "deploy.zip" \
    "deploy.sh" \
    "deploy-subfolder.sh" \
    "database/database.sqlite"

SIZE=$(du -h deploy-subfolder.zip | cut -f1)
echo "✅ Done! 'deploy-subfolder.zip' created ($SIZE)"
echo ""
echo "📁 Structure for subfolder deployment:"
echo "   public_html/"
echo "   └── portofolio/          ← Extract zip here"
echo "       ├── .htaccess        ← Redirects to public/"
echo "       ├── app/"
echo "       ├── bootstrap/"
echo "       ├── config/"
echo "       ├── database/"
echo "       ├── public/"
echo "       │   ├── index.php"
echo "       │   ├── .htaccess"
echo "       │   └── storage/     ← Will be created by storage:link"
echo "       ├── resources/"
echo "       ├── routes/"
echo "       ├── storage/"
echo "       ├── vendor/          ← Created by composer install"
echo "       └── .env             ← Edit DB credentials here"

#!/bin/bash

# Deploy script for shared hosting WITHOUT terminal access
# Includes vendor/ so no composer install needed

echo "📦 Preparing deploy with vendor (no terminal needed)..."

cd "/Users/admin/DATA D/portofolio"

# Clean caches
php artisan config:clear 2>/dev/null
php artisan route:clear 2>/dev/null
php artisan view:clear 2>/dev/null

# Remove old zip
rm -f deploy-subfolder.zip

# Zip WITH vendor but WITHOUT heavy media files
zip -r deploy-subfolder.zip . -x \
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
    "deploy-noterminal.sh" \
    "Archive.zip" \
    "database/database.sqlite" \
    ".DS_Store"

SIZE=$(du -h deploy-subfolder.zip | cut -f1)
echo "✅ Done! 'deploy-subfolder.zip' created ($SIZE)"
echo ""
echo "📋 STEPS (No Terminal Needed!):"
echo "1. Upload zip to public_html/portofolio/ di cPanel File Manager"
echo "2. Extract file zip"
echo "3. Edit .env → sesuaikan DB credentials"
echo "4. Buka browser: domain.com/portofolio/deploy-setup"
echo "5. Klik '⚡ Jalankan Semua Sekaligus'"
echo "6. DONE! Login di domain.com/portofolio/admin/login"

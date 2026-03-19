#!/bin/bash

# Deploy script for SUBFOLDER hosting - FLAT structure (no .htaccess redirect)
# Everything goes in one folder, public files merged at root

echo "📦 Preparing flat-structure deploy..."

PROJECT="/Users/admin/DATA D/portofolio"
TEMP="/tmp/deploy-flat"

# Clean temp
rm -rf "$TEMP"
mkdir -p "$TEMP"

# Copy Laravel core files (not public/)
for item in app bootstrap config database resources routes storage vendor \
            artisan composer.json composer.lock .env; do
    if [ -e "$PROJECT/$item" ]; then
        cp -r "$PROJECT/$item" "$TEMP/"
    fi
done

# Copy public files to root (merged)
cp "$PROJECT/public/index.php" "$TEMP/index.php"
cp "$PROJECT/public/.htaccess" "$TEMP/.htaccess"
cp "$PROJECT/public/robots.txt" "$TEMP/robots.txt" 2>/dev/null
cp "$PROJECT/public/favicon.ico" "$TEMP/favicon.ico" 2>/dev/null

# Modify index.php to use same-directory paths
sed -i '' "s|__DIR__.'/../vendor/autoload.php'|__DIR__.'/vendor/autoload.php'|g" "$TEMP/index.php"
sed -i '' "s|__DIR__.'/../bootstrap/app.php'|__DIR__.'/bootstrap/app.php'|g" "$TEMP/index.php"

# Clean unnecessary files from temp
rm -rf "$TEMP/storage/logs/"*.log
rm -rf "$TEMP/storage/framework/cache/data/*"
rm -rf "$TEMP/storage/framework/views/*"
rm -rf "$TEMP/storage/framework/sessions/*"
rm -rf "$TEMP/storage/app/public/photos/*"
rm -rf "$TEMP/storage/app/public/videos/*"
rm -rf "$TEMP/storage/app/public/thumbnails/*"
rm -rf "$TEMP/storage/app/public/showreel/*"
rm -rf "$TEMP/storage/app/public/cv/*"
rm -rf "$TEMP/storage/app/public/profile/*"

# Remove old zip
rm -f "$PROJECT/deploy-subfolder.zip"

# Create zip from temp
cd "$TEMP"
zip -r "$PROJECT/deploy-subfolder.zip" . -x ".DS_Store" "*.DS_Store"

SIZE=$(du -h "$PROJECT/deploy-subfolder.zip" | cut -f1)
echo ""
echo "✅ Done! 'deploy-subfolder.zip' created ($SIZE)"
echo ""
echo "📁 Structure inside zip (flat - no redirect needed):"
echo "   fauzanalfikri/"
echo "   ├── index.php        ← Entry point (modified paths)"
echo "   ├── .htaccess        ← Laravel routing"
echo "   ├── app/"
echo "   ├── bootstrap/"
echo "   ├── config/"
echo "   ├── database/"
echo "   ├── resources/"
echo "   ├── routes/"
echo "   ├── storage/"
echo "   ├── vendor/"
echo "   └── .env"
echo ""
echo "📋 STEPS:"
echo "1. Hapus isi folder fauzanalfikri/ di cPanel"
echo "2. Upload deploy-subfolder.zip ke fauzanalfikri/"
echo "3. Extract"
echo "4. Edit .env → DB credentials + APP_URL"
echo "5. Buka: serdadukumbang.biz.id/fauzanalfikri/deploy-setup"

# Cleanup
rm -rf "$TEMP"

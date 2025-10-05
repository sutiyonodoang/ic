# Deployment Script untuk Shared Hosting
# Jalankan script ini di cPanel File Manager atau via SSH

# 1. Upload semua file ke public_html/ic
# 2. Copy isi folder 'public' ke public_html
# 3. Edit public_html/index.php dengan path yang benar

# Contoh struktur setelah deployment:
# public_html/
#   ├── ic/                    (folder aplikasi)
#   │   ├── app/
#   │   ├── vendor/
#   │   ├── config.php
#   │   └── ...
#   ├── index.php             (dari folder public)
#   ├── assets/               (dari folder public)
#   ├── manifest.json         (dari folder public)
#   └── .htaccess             (dari folder public)

# Script untuk memindahkan file (jalankan di terminal shared hosting)

#!/bin/bash

echo "🚀 Deploying Yayasan Insan Charity Website to Shared Hosting"
echo "============================================================"

# Buat backup jika ada
if [ -f "index.php" ]; then
    echo "📁 Creating backup..."
    mkdir -p backup_$(date +%Y%m%d_%H%M%S)
    cp -r . backup_$(date +%Y%m%d_%H%M%S)/
    echo "✅ Backup created"
fi

# Copy file dari folder public ke root
if [ -d "ic/public" ]; then
    echo "📂 Copying public files..."
    cp -r ic/public/* .
    echo "✅ Public files copied"
    
    # Update index.php path
    echo "⚙️  Updating index.php..."
    sed -i 's|__DIR__ . "/../vendor/autoload.php"|__DIR__ . "/ic/vendor/autoload.php"|g' index.php
    echo "✅ Index.php updated"
    
    # Copy .htaccess from root ic folder
    if [ -f "ic/.htaccess" ]; then
        cp ic/.htaccess .
        echo "✅ .htaccess copied"
    fi
    
    # Set permissions
    echo "🔐 Setting permissions..."
    find . -type f -name "*.php" -exec chmod 644 {} \;
    find . -type f -name "*.css" -exec chmod 644 {} \;
    find . -type f -name "*.js" -exec chmod 644 {} \;
    find assets -type f -exec chmod 644 {} \;
    echo "✅ Permissions set"
    
    echo ""
    echo "🎉 Deployment completed!"
    echo ""
    echo "Next steps:"
    echo "1. Edit ic/config.php with your domain settings"
    echo "2. Test your website: http://yourdomain.com"
    echo "3. Check all pages work correctly"
    echo ""
    
else
    echo "❌ ic/public folder not found"
    echo "Make sure you uploaded the complete ic folder"
fi
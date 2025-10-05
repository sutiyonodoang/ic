#!/bin/bash

# Simple installation script for Yayasan Insan Charity Website
# Run this script after uploading files to your server

echo "🕌 Yayasan Insan Charity Website Installation"
echo "============================================="

# Check PHP version
echo "Checking PHP version..."
php_version=$(php -r "echo PHP_VERSION;" 2>/dev/null)

if [ $? -eq 0 ]; then
    echo "✅ PHP $php_version detected"
    
    # Check if PHP version is 7.4 or higher
    php -r "if (version_compare(PHP_VERSION, '7.4.0') < 0) exit(1);" 2>/dev/null
    if [ $? -eq 0 ]; then
        echo "✅ PHP version is compatible"
    else
        echo "❌ PHP 7.4+ required. Current: $php_version"
        exit 1
    fi
else
    echo "❌ PHP not found. Please install PHP 7.4 or higher."
    exit 1
fi

# Check required PHP extensions
echo "Checking PHP extensions..."
required_extensions=("json" "mbstring" "fileinfo")

for ext in "${required_extensions[@]}"; do
    php -m | grep -i "$ext" > /dev/null
    if [ $? -eq 0 ]; then
        echo "✅ $ext extension found"
    else
        echo "❌ $ext extension missing"
    fi
done

# Set permissions
echo "Setting file permissions..."
find . -type f -exec chmod 644 {} \;
find . -type d -exec chmod 755 {} \;
chmod 755 public/assets/images/

echo "✅ Permissions set"

# Check if vendor directory exists
if [ ! -d "vendor" ]; then
    echo "📦 Installing Composer dependencies..."
    if command -v composer > /dev/null; then
        composer install --no-dev --optimize-autoloader
        echo "✅ Dependencies installed"
    else
        echo "⚠️  Composer not found. Please run: composer install"
    fi
else
    echo "✅ Dependencies already installed"
fi

# Create config file if not exists
if [ ! -f "config.php" ]; then
    echo "⚙️  Creating configuration file..."
    cp config.example.php config.php
    echo "✅ Config file created. Please edit config.php for your environment."
else
    echo "✅ Configuration file exists"
fi

# Check .htaccess
if [ -f ".htaccess" ]; then
    echo "✅ .htaccess file found"
else
    echo "⚠️  .htaccess file missing. Please check Apache configuration."
fi

echo ""
echo "🎉 Installation completed!"
echo ""
echo "Next steps:"
echo "1. Edit config.php with your settings"
echo "2. Point your domain to the 'public' folder"
echo "3. Access your website: http://yourdomain.com"
echo ""
echo "For support: info@insancharity.id"
echo "Documentation: See INSTALL.md for detailed instructions"
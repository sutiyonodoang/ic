@echo off
REM Installation script for Windows (XAMPP/WAMP)
REM Yayasan Insan Charity Website

echo.
echo 🕌 Yayasan Insan Charity Website Installation
echo =============================================
echo.

REM Check if PHP is available
php --version >nul 2>&1
if %errorlevel% neq 0 (
    echo ❌ PHP not found. Please install XAMPP or WAMP
    echo    Download from: https://www.apachefriends.org/
    pause
    exit /b 1
)

echo ✅ PHP detected
php -r "echo 'PHP Version: ' . PHP_VERSION . PHP_EOL;"

REM Check PHP version
php -r "if (version_compare(PHP_VERSION, '7.4.0') < 0) exit(1);" >nul 2>&1
if %errorlevel% neq 0 (
    echo ❌ PHP 7.4+ required
    pause
    exit /b 1
)

echo ✅ PHP version is compatible

REM Check if vendor directory exists
if not exist "vendor" (
    echo.
    echo 📦 Installing Composer dependencies...
    
    REM Check if composer is available
    composer --version >nul 2>&1
    if %errorlevel% neq 0 (
        echo ⚠️  Composer not found. 
        echo    Download from: https://getcomposer.org/download/
        echo    Or run manually: composer install
        pause
    ) else (
        composer install --no-dev --optimize-autoloader
        echo ✅ Dependencies installed
    )
) else (
    echo ✅ Dependencies already installed
)

REM Create config file
if not exist "config.php" (
    echo.
    echo ⚙️  Creating configuration file...
    copy "config.example.php" "config.php" >nul
    echo ✅ Config file created
    echo ⚠️  Please edit config.php with your settings
) else (
    echo ✅ Configuration file exists
)

REM Check .htaccess
if exist ".htaccess" (
    echo ✅ .htaccess file found
) else (
    echo ⚠️  .htaccess file missing
)

echo.
echo 🎉 Installation completed!
echo.
echo Next steps for XAMPP/WAMP:
echo 1. Make sure Apache is running
echo 2. Access: http://localhost/ic/public
echo 3. Edit config.php for production use
echo.
echo For cPanel/shared hosting:
echo 1. Upload files to public_html/ic
echo 2. Point domain document root to 'public' folder
echo 3. Edit config.php with your domain settings
echo.
echo 📞 Support: info@insancharity.id
echo 📖 Documentation: See INSTALL.md
echo.
pause
# Quick Start Guide - Yayasan Insan Charity Website

## 🚀 Super Quick Setup (3 menit)

### Local Development (XAMPP/WAMP)
1. **Download** folder `ic`
2. **Copy** ke `C:\xampp\htdocs\ic`
3. **Akses**: `http://localhost/ic/public`
4. **Done!** ✅

### Shared Hosting (cPanel)
1. **Upload** folder `ic` ke `public_html`
2. **Run** script: `bash deploy-shared-hosting.sh`
3. **Edit** `ic/config.php` with your domain
4. **Done!** ✅

---

## 📂 Metode Install Berdasarkan Hosting

### Method 1: Subfolder (Termudah)
```
yourdomain.com/ic/public
```
- Upload folder `ic` ke `public_html`
- Akses via: `http://yourdomain.com/ic/public`
- **Pros**: Sangat mudah, tidak perlu konfigurasi
- **Cons**: URL tidak bersih

### Method 2: Subdomain (Recommended)
```
charity.yourdomain.com
```
- Buat subdomain `charity` di cPanel
- Upload folder `ic` ke `public_html/charity`
- Arahkan document root ke `public_html/charity/public`
- **Pros**: URL bersih, mudah diingat
- **Cons**: Perlu setup subdomain

### Method 3: Domain Root (Advanced)
```
yourdomain.com
```
- Upload folder `ic` ke `public_html/ic`
- Copy isi `public` ke `public_html`
- Edit `public_html/index.php`
- **Pros**: URL paling bersih
- **Cons**: Perlu edit manual

---

## ⚡ File Penting untuk Easy Install

### 1. `.htaccess` - Apache Configuration
- ✅ Auto redirect ke folder public
- ✅ Security protection
- ✅ Clean URLs
- ✅ Compression & caching

### 2. `config.example.php` - Configuration Template
- ✅ Environment settings
- ✅ Contact information
- ✅ Social media links
- ✅ Email configuration

### 3. `install.bat/.sh` - Auto Install Scripts
- ✅ Check PHP requirements
- ✅ Install Composer dependencies
- ✅ Set file permissions
- ✅ Create config file

### 4. `INSTALL.md` - Detailed Instructions
- ✅ System requirements
- ✅ Step-by-step guide
- ✅ Troubleshooting
- ✅ Security checklist

---

## 🛠️ Zero-Config Features

Website sudah dikonfigurasi untuk berjalan **tanpa setup tambahan**:

- ✅ **No Database Required** - All data in PHP files
- ✅ **No API Keys Needed** - Static content ready
- ✅ **Auto Path Detection** - Works in any folder
- ✅ **Responsive Design** - Mobile ready
- ✅ **SEO Optimized** - Meta tags included
- ✅ **Security Headers** - Built-in protection

---

## 📱 Testing Checklist

Setelah install, test hal-hal berikut:

### Basic Functionality
- [ ] Homepage loads dengan carousel
- [ ] Navigation menu works
- [ ] All pages accessible (About, Programs, Contact, Donate)
- [ ] Favicon appears in browser tab

### Interactive Features  
- [ ] Program filters work on Programs page
- [ ] Contact form validation works
- [ ] Newsletter signup works
- [ ] Responsive design on mobile

### Performance
- [ ] Pages load fast (< 3 seconds)
- [ ] Images load properly
- [ ] CSS/JS files load
- [ ] No 404 errors in browser console

---

## 🆘 Common Issues & Quick Fixes

### Issue: 404 Page Not Found
**Fix**: 
```bash
# Check .htaccess exists
ls -la .htaccess

# If missing, copy from ic folder
cp ic/.htaccess .
```

### Issue: CSS/JS Not Loading
**Fix**: 
```bash
# Check assets folder
ls -la assets/

# Set correct permissions
chmod -R 644 assets/
```

### Issue: PHP Errors
**Fix**: 
```bash
# Check PHP version
php --version

# Should be 7.4+
# Update if needed
```

---

## 📞 Support & Documentation

- 📧 **Email**: info@insancharity.id
- 📱 **WhatsApp**: +62 812-2334-455
- 📖 **Full Guide**: See `INSTALL.md`
- 🐛 **Issues**: GitHub Issues tab

**Installation time: ~3 minutes**
**Difficulty: Beginner friendly**
# Panduan Instalasi Website Yayasan Insan Charity

## 📋 Persyaratan Sistem

- **PHP**: 7.4 atau lebih tinggi (Recommended: PHP 8.1+)
- **Web Server**: Apache dengan mod_rewrite ATAU Nginx
- **Extensions**: `json`, `mbstring`, `fileinfo` (biasanya sudah aktif)

## 🚀 Instalasi Mudah (Copy & Paste)

### Langkah 1: Download & Extract
1. Download file ZIP dari GitHub atau copy folder `ic`
2. Extract ke folder web server Anda:
   - **XAMPP**: `C:\xampp\htdocs\ic`
   - **WAMP**: `C:\wamp64\www\ic`
   - **Shared Hosting**: `public_html/ic` atau `www/ic`

### Langkah 2: Set Permissions (Linux/cPanel)
```bash
chmod 755 -R ic/
chmod 644 ic/public/assets/images/*
```

### Langkah 3: Akses Website
- **Local Development**: `http://localhost/ic/public`
- **Domain**: `http://yourdomain.com/ic/public`

## 🔧 Konfigurasi Web Server

### Apache (.htaccess sudah disediakan)
File `.htaccess` sudah dikonfigurasi untuk:
- ✅ Redirect otomatis ke folder `public`
- ✅ URL rewriting untuk clean URLs
- ✅ Security headers
- ✅ Compression dan caching
- ✅ Proteksi file sensitif

### Nginx (Optional)
Jika menggunakan Nginx, tambahkan konfigurasi ini:

```nginx
server {
    listen 80;
    server_name yourdomain.com;
    root /path/to/ic/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass 127.0.0.1:9000;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    # Security
    location ~ /\. {
        deny all;
    }
    
    location ~ composer\.(json|lock)$ {
        deny all;
    }
}
```

## 🌐 Setup Domain/Subdomain

### Subdomain Setup
1. Buat subdomain di cPanel: `charity.yourdomain.com`
2. Arahkan document root ke: `/public_html/ic/public`
3. Website akan accessible di: `http://charity.yourdomain.com`

### Domain Utama
1. Upload folder `ic` ke `public_html`
2. Copy isi folder `public` ke `public_html`
3. Edit `public_html/index.php`:
   ```php
   require_once __DIR__ . '/../ic/vendor/autoload.php';
   ```

## 🔍 Troubleshooting

### Problem: 404 Not Found
**Solution**: 
- Pastikan mod_rewrite aktif di Apache
- Check file `.htaccess` ada di root folder
- Akses via `http://localhost/ic/public/index.php`

### Problem: 500 Internal Server Error
**Solution**:
- Check PHP version (minimal 7.4)
- Pastikan folder permissions benar
- Check error log server

### Problem: CSS/JS tidak load
**Solution**:
- Pastikan folder `public/assets` accessible
- Check browser console untuk error 404
- Verify base URL di browser

### Problem: Images tidak muncul
**Solution**:
- Check folder `public/assets/images` permissions
- Pastikan file image ada dan nama sesuai
- Check case sensitivity (Linux server)

## 📱 Verifikasi Instalasi

Buka website dan check:
- ✅ Homepage load dengan carousel
- ✅ Navigation menu berfungsi
- ✅ Halaman About, Programs, Contact, Donate accessible
- ✅ Program filter berfungsi
- ✅ Forms validation bekerja
- ✅ Responsive design di mobile
- ✅ Favicon muncul di browser tab

## 🛠️ Kustomisasi Cepat

### Ganti Logo
1. Replace file di `public/assets/images/`:
   - `logo-ic-h.PNG` (logo horizontal)
   - `logo-ic-sq.PNG` (logo square/favicon)

### Ganti Warna
Edit `public/assets/css/style.css` baris 1-10:
```css
:root {
    --primary-color: #7fb883;  /* Warna utama */
    --primary-dark: #5a8a5d;   /* Warna gelap */
    /* dst... */
}
```

### Update Kontak
Edit `app/Views/layouts/footer.php` dan `app/Views/contact.php`

## 🔐 Security Checklist

- ✅ File `.htaccess` melindungi file sensitif
- ✅ Folder `vendor` dan `app` tidak accessible via web
- ✅ Error display dimatikan di production
- ✅ Security headers aktif
- ✅ File uploads (jika ada) divalidasi

## 📞 Support

Jika mengalami masalah instalasi:
- Email: info@insancharity.id
- WhatsApp: +62 812-2334-455
- GitHub Issues: https://github.com/sutiyonodoang/ic/issues

---

**Website siap digunakan! 🎉**
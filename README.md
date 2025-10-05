# Yayasan Insan Charity Website 🕌# Hope Foundation Website



Website resmi Yayasan Insan Charity - Lembaga yang concern di dunia dakwah dan kemanusiaan.Website organisasi nirlaba yang dibangun dengan PHP menggunakan arsitektur MVC sederhana.



![Yayasan Insan Charity](public/assets/images/logo-ic-h.PNG)## Features



## 📋 Deskripsi- **Responsive Design**: Bootstrap 5 dengan desain modern

- **MVC Architecture**: Struktur kode yang terorganisir

Website ini dibangun untuk Yayasan Insan Charity yang berkantor di Jl. Patrol 4 RT10 RW08, Baleendah, Kec. Baleendah, Bandung, Jawa Barat 40375. Yayasan ini memiliki ketetapan hukum yang sah dengan:- **Clean URLs**: Sistem routing yang bersih

- **Contact Forms**: Form kontak dan newsletter dengan AJAX

- **Akta Notaris**: Mohamad Juania, SH.,M.Kn. No.: 14 Tanggal: 12 Januari 2018- **Donation System**: Interface donasi yang user-friendly

- **SK Kemenkumham RI**: AHU-0000595.AH.01.2018- **Multi-page**: Home, About, Programs, Contact, Donate

- **SPK Kemitraan LAZNAS YAKESMA**: No.: 050/SPK/YAKESMA/IV/2018

## Installation

## 🚀 Fitur Utama

1. Clone atau copy project ke direktori web server

### ✨ Frontend Features2. Install dependencies:

- **Responsive Design** - Optimized untuk desktop, tablet, dan mobile   ```bash

- **Hero Carousel** - Slider gambar dengan animasi smooth   composer install

- **Program Filtering** - Filter program berdasarkan kategori dengan animasi   ```

- **Interactive Forms** - Contact form dan donation form dengan validasi

- **Smooth Animations** - CSS animations dan JavaScript transitions3. Jalankan development server:

- **PWA Support** - Progressive Web App dengan manifest.json   ```bash

   composer run serve

### 🎨 Design Features   ```

- **Islamic Theme** - Warna hijau yang menenangkan dengan aksen Islamic

- **Typography** - Font yang mudah dibaca dan accessible4. Akses website di: http://localhost:8000

- **Icon Integration** - Font Awesome icons untuk visual enhancement

- **Image Optimization** - Placeholder system untuk loading yang optimal## Structure



### 📱 Technical Features```

- **PHP 8.1+ MVC Architecture** - Clean code structureic/

- **Bootstrap 5** - Modern CSS framework├── app/

- **Custom CSS Variables** - Easy theme customization│   ├── Config/         # Konfigurasi aplikasi

- **JavaScript ES6+** - Modern JavaScript features│   ├── Controllers/    # Controllers MVC

- **SEO Optimized** - Meta tags dan structured data│   ├── Models/         # Models untuk data

│   └── Views/          # View templates

## 🏗️ Program Yayasan│       └── layouts/    # Layout templates

├── public/             # Public assets

Website menampilkan 10 program utama Yayasan Insan Charity:│   ├── assets/

│   │   ├── css/       # Stylesheets

1. **Teringat Hak Ruhama (THR)** - Santunan lansia dan jompo│   │   ├── js/        # JavaScript files

2. **Berbagi Sahur Berbuka** - Program Ramadan│   │   └── images/    # Images

3. **Muliakan Guru Ngaji** - Dukungan untuk guru Al-Quran│   └── index.php      # Entry point

4. **Beasiswa & Tebus Ijazah** - Bantuan pendidikan├── vendor/            # Composer dependencies

5. **Dompet Siaga Bencana** - Tanggap darurat bencana└── composer.json      # Composer configuration

6. **Wakaf Tabung Oksigen** - Fasilitas kesehatan```

7. **Berseri (Sedekah Harian)** - Program sedekah rutin

8. **Bela Palestina & Dunia Islam** - Dukungan kemanusiaan## Development Notes

9. **Jumat Berbagi** - Program mingguan

10. **Wakaf PADU** - Pembangunan pusat dakwah- Semua file PHP menggunakan namespace `App\`

- Routing didefinisikan di `App\Config\App::route()`

## 🛠️ Teknologi- Views menggunakan PHP templating sederhana

- Forms menggunakan AJAX untuk user experience yang lebih baik

- **Backend**: PHP 8.1+ dengan MVC Architecture- Responsive design dengan breakpoints mobile-first

- **Frontend**: HTML5, CSS3, JavaScript ES6+

- **Framework**: Bootstrap 5.3.0## TODO

- **Icons**: Font Awesome 6.0.0

- **Server**: PHP Built-in Server / Apache- [ ] Implementasi database connection

- **Version Control**: Git- [ ] Sistem authentication

- [ ] Payment gateway integration

## 📦 Instalasi- [ ] Email notification system

- [ ] Admin panel

### Prerequisites- [ ] Multi-language support
- PHP 8.1 atau lebih tinggi
- Composer
- Git

### Langkah Instalasi

1. **Clone Repository**
   ```bash
   git clone https://github.com/sutiyonodoang/ic.git
   cd ic
   ```

2. **Install Dependencies**
   ```bash
   composer install
   ```

3. **Start Development Server**
   ```bash
   php -S localhost:8000 -t public
   ```

4. **Akses Website**
   ```
   http://localhost:8000
   ```

## 🌐 Struktur Project

```
ic/
├── app/
│   ├── Config/
│   │   └── App.php
│   ├── Controllers/
│   │   ├── BaseController.php
│   │   ├── HomeController.php
│   │   ├── ProgramController.php
│   │   ├── ContactController.php
│   │   └── DonationController.php
│   ├── Models/
│   │   ├── Program.php
│   │   └── Impact.php
│   └── Views/
│       ├── layouts/
│       │   ├── header.php
│       │   └── footer.php
│       ├── home.php
│       ├── about.php
│       ├── programs.php
│       ├── contact.php
│       └── donate.php
├── public/
│   ├── assets/
│   │   ├── css/
│   │   ├── js/
│   │   └── images/
│   ├── index.php
│   └── manifest.json
├── vendor/
├── composer.json
└── README.md
```

## 🎨 Customization

### Mengubah Warna Theme
Edit file `public/assets/css/style.css`:

```css
:root {
    --primary-color: #7fb883;     /* Hijau utama */
    --primary-dark: #5a8a5d;      /* Hijau gelap */
    --primary-light: #9bc59e;     /* Hijau terang */
    --accent-color: #a6d4a9;      /* Hijau aksen */
    --info-color: #4db8cc;        /* Biru info */
    --text-muted: #6c757d;        /* Text abu-abu */
}
```

### Menambah Program Baru
Edit file `app/Models/Program.php` dan tambahkan data program:

```php
[
    'id' => 11,
    'title' => 'Program Baru',
    'description' => 'Deskripsi program baru',
    'category' => 'Kategori',
    'beneficiaries' => 100,
    'status' => 'aktif'
]
```

## 📞 Kontak

- **Alamat**: Jl. Patrol 4 RT10 RW08, Baleendah, Kec. Baleendah, Bandung, Jawa Barat 40375
- **WhatsApp**: +62 812-2334-455
- **Email**: info@insancharity.id
- **Website**: [insancharity.org](https://insancharity.org)

## 📄 License

Projek ini dibuat untuk Yayasan Insan Charity. Semua hak cipta dilindungi.

## 🙏 Kontribusi

Jika Anda ingin berkontribusi untuk pengembangan website ini, silakan:

1. Fork repository ini
2. Buat branch baru (`git checkout -b feature/AmazingFeature`)
3. Commit perubahan (`git commit -m 'Add some AmazingFeature'`)
4. Push ke branch (`git push origin feature/AmazingFeature`)
5. Buat Pull Request

---

**Dibuat dengan ❤️ untuk Yayasan Insan Charity**

*"Dan barangsiapa yang menghidupkannya, maka seolah-olah dia telah menghidupkan manusia seluruhnya." (QS. Al-Maidah: 32)*
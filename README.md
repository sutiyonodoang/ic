# Hope Foundation Website

Website organisasi nirlaba yang dibangun dengan PHP menggunakan arsitektur MVC sederhana.

## Features

- **Responsive Design**: Bootstrap 5 dengan desain modern
- **MVC Architecture**: Struktur kode yang terorganisir
- **Clean URLs**: Sistem routing yang bersih
- **Contact Forms**: Form kontak dan newsletter dengan AJAX
- **Donation System**: Interface donasi yang user-friendly
- **Multi-page**: Home, About, Programs, Contact, Donate

## Installation

1. Clone atau copy project ke direktori web server
2. Install dependencies:
   ```bash
   composer install
   ```

3. Jalankan development server:
   ```bash
   composer run serve
   ```

4. Akses website di: http://localhost:8000

## Structure

```
ic/
├── app/
│   ├── Config/         # Konfigurasi aplikasi
│   ├── Controllers/    # Controllers MVC
│   ├── Models/         # Models untuk data
│   └── Views/          # View templates
│       └── layouts/    # Layout templates
├── public/             # Public assets
│   ├── assets/
│   │   ├── css/       # Stylesheets
│   │   ├── js/        # JavaScript files
│   │   └── images/    # Images
│   └── index.php      # Entry point
├── vendor/            # Composer dependencies
└── composer.json      # Composer configuration
```

## Development Notes

- Semua file PHP menggunakan namespace `App\`
- Routing didefinisikan di `App\Config\App::route()`
- Views menggunakan PHP templating sederhana
- Forms menggunakan AJAX untuk user experience yang lebih baik
- Responsive design dengan breakpoints mobile-first

## TODO

- [ ] Implementasi database connection
- [ ] Sistem authentication
- [ ] Payment gateway integration
- [ ] Email notification system
- [ ] Admin panel
- [ ] Multi-language support
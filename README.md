# DADATA Digital Agency Website - Laravel Version

Website modern untuk Digital Agency DADATA yang dibangun dengan Laravel 10.

## 🚀 Fitur

- **Responsive Design**: Tampilan yang optimal di semua perangkat
- **Modern UI/UX**: Glass morphism design dengan animasi smooth
- **Contact Form**: Form kontak dengan validasi Laravel dan email notification
- **SEO Friendly**: Meta tags dan struktur HTML yang optimal
- **Performance**: Optimized CSS dan JavaScript

## 📋 Persyaratan Sistem

- PHP >= 8.1
- Composer
- MySQL/MariaDB
- Web Server (Apache/Nginx)

## 🛠️ Instalasi

### 1. Clone Repository
```bash
git clone [repository-url]
cd dadata-laravel
```

### 2. Install Dependencies
```bash
composer install
```

### 3. Setup Environment
```bash
cp env.example .env
```

Edit file `.env` dan sesuaikan konfigurasi database:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=dadata_website
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 4. Generate Application Key
```bash
php artisan key:generate
```

### 5. Setup Database
```bash
php artisan migrate
```

### 6. Setup Storage Link
```bash
php artisan storage:link
```

### 7. Copy Assets
Salin file logo dari folder asli ke `public/images/logo.png`

### 8. Run Development Server
```bash
php artisan serve
```

Website akan berjalan di `http://localhost:8000`

## 📁 Struktur Project

```
laravel/
├── app/
│   ├── Http/Controllers/
│   │   └── HomeController.php
│   └── Mail/
│       └── ContactMail.php
├── config/
│   └── app.php
├── public/
│   ├── css/
│   │   └── style.css
│   ├── js/
│   │   └── app.js
│   └── images/
├── resources/
│   └── views/
│       ├── home.blade.php
│       └── emails/
│           └── contact.blade.php
├── routes/
│   └── web.php
├── composer.json
└── README.md
```

## 🎨 Customization

### Mengubah Konten
Edit file `resources/views/home.blade.php` untuk mengubah konten website.

### Mengubah Styling
Edit file `public/css/style.css` untuk mengubah tampilan dan warna.

### Mengubah Email Template
Edit file `resources/views/emails/contact.blade.php` untuk mengubah template email.

## 📧 Konfigurasi Email

Untuk mengirim email, konfigurasi SMTP di file `.env`:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="hello@dadata.com"
MAIL_FROM_NAME="DADATA"
```

## 🚀 Deployment

### Production Setup

1. **Environment Configuration**
```bash
APP_ENV=production
APP_DEBUG=false
```

2. **Optimize Application**
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

3. **Setup Web Server**
Konfigurasi web server untuk mengarahkan ke folder `public/`

## 🔧 Troubleshooting

### Permission Issues
```bash
chmod -R 755 storage bootstrap/cache
```

### Clear Cache
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

## 📞 Support

Untuk pertanyaan atau dukungan, hubungi:
- Email: hello@dadata.com
- Website: [DADATA Website]

## 📄 License

This project is licensed under the MIT License.

---

**DADATA Digital Agency** - Creating Amazing Digital Experiences
